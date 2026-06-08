<?php

namespace App\Services;

use App\Models\Product;
use Illuminate\Session\SessionManager;
use Illuminate\Support\Collection;

class CartService
{
    private const SESSION_KEY = 'cart_items';

    public function __construct(
        private readonly SessionManager $session,
    ) {}

    /**
     * Add a product to the cart or increment its quantity.
     */
    public function add(int $productId, int $quantity = 1): bool
    {
        $product = Product::find($productId);

        if (! $product || ! $product->availableForSale()) {
            return false;
        }

        $items = $this->rawItems();
        $key = (string) $productId;

        if (isset($items[$key])) {
            $items[$key]['quantity'] += $quantity;
        } else {
            $items[$key] = [
                'product_id' => $productId,
                'quantity' => $quantity,
            ];
        }

        $this->session->put(self::SESSION_KEY, $items);

        return true;
    }

    /**
     * Update the quantity of a cart item.
     */
    public function update(int $productId, int $quantity): void
    {
        $items = $this->rawItems();
        $key = (string) $productId;

        if ($quantity <= 0) {
            unset($items[$key]);
        } elseif (isset($items[$key])) {
            $items[$key]['quantity'] = $quantity;
        }

        $this->session->put(self::SESSION_KEY, $items);
    }

    /**
     * Remove an item from the cart.
     */
    public function remove(int $productId): void
    {
        $items = $this->rawItems();
        unset($items[(string) $productId]);

        $this->session->put(self::SESSION_KEY, $items);
    }

    /**
     * Clear the entire cart.
     */
    public function clear(): void
    {
        $this->session->forget(self::SESSION_KEY);
    }

    /**
     * Get all cart items with loaded product data.
     *
     * @return Collection<int, array{product: Product, quantity: int, line_total: float}>
     */
    public function items(): Collection
    {
        $raw = $this->rawItems();

        if (empty($raw)) {
            return collect();
        }

        $productIds = array_column($raw, 'product_id');
        $products = Product::with(['images' => fn ($query) => $query->orderByDesc('is_primary')->orderBy('sort_order')])
            ->whereIn('id', $productIds)
            ->get()
            ->keyBy('id');

        return collect($raw)
            ->filter(fn ($item) => $products->has($item['product_id']))
            ->map(function ($item) use ($products) {
                $product = $products->get($item['product_id']);

                return [
                    'product' => $product,
                    'quantity' => $item['quantity'],
                    'line_total' => round((float) $product->price * $item['quantity'], 2),
                ];
            })
            ->values();
    }

    /**
     * Get the total number of items in the cart.
     */
    public function count(): int
    {
        return array_sum(array_column($this->rawItems(), 'quantity'));
    }

    /**
     * Get the cart subtotal.
     */
    public function subtotal(): float
    {
        return round($this->items()->sum('line_total'), 2);
    }

    /**
     * Get the raw session data.
     */
    private function rawItems(): array
    {
        return $this->session->get(self::SESSION_KEY, []);
    }
}
