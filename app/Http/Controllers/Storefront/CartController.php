<?php

namespace App\Http\Controllers\Storefront;

use App\Http\Controllers\Controller;
use App\Services\CartService;
use Illuminate\Contracts\View\View;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class CartController extends Controller
{
    public function __construct(
        private readonly CartService $cart,
    ) {}

    public function index(): View
    {
        return view('storefront.cart', [
            'items' => $this->cart->items(),
            'subtotal' => $this->cart->subtotal(),
        ]);
    }

    public function add(Request $request): JsonResponse|RedirectResponse
    {
        $data = $request->validate([
            'product_id' => ['required', 'integer', 'exists:products,id'],
            'quantity' => ['nullable', 'integer', 'min:1', 'max:99'],
        ]);

        $added = $this->cart->add($data['product_id'], $data['quantity'] ?? 1);

        if ($request->expectsJson()) {
            return response()->json([
                'success' => $added,
                'cart_count' => $this->cart->count(),
                'message' => $added ? 'تمت الإضافة إلى السلة' : 'المنتج غير متاح حاليًا',
            ]);
        }

        return back()->with('status', $added ? 'تمت الإضافة إلى السلة' : 'المنتج غير متاح حاليًا');
    }

    public function update(Request $request): JsonResponse|RedirectResponse
    {
        $data = $request->validate([
            'product_id' => ['required', 'integer'],
            'quantity' => ['required', 'integer', 'min:0', 'max:99'],
        ]);

        $this->cart->update($data['product_id'], $data['quantity']);

        if ($request->expectsJson()) {
            return response()->json([
                'success' => true,
                'cart_count' => $this->cart->count(),
                'subtotal' => $this->cart->subtotal(),
            ]);
        }

        return back()->with('status', 'تم تحديث السلة.');
    }

    public function remove(Request $request): JsonResponse|RedirectResponse
    {
        $data = $request->validate([
            'product_id' => ['required', 'integer'],
        ]);

        $this->cart->remove($data['product_id']);

        if ($request->expectsJson()) {
            return response()->json([
                'success' => true,
                'cart_count' => $this->cart->count(),
                'subtotal' => $this->cart->subtotal(),
            ]);
        }

        return back()->with('status', 'تم إزالة المنتج من السلة.');
    }
}
