<?php

namespace App\Http\Controllers\Storefront;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\ShippingArea;
use App\Models\ShippingGovernorate;
use App\Models\StoreSetting;
use App\Services\CartService;
use Illuminate\Contracts\View\View;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class CheckoutController extends Controller
{
    public function __construct(
        private readonly CartService $cart,
    ) {}

    public function show(): View|RedirectResponse
    {
        $items = $this->cart->items();

        if ($items->isEmpty()) {
            return redirect()->route('storefront.cart')->with('status', 'السلة فارغة.');
        }

        return view('storefront.checkout', [
            'items' => $items,
            'subtotal' => $this->cart->subtotal(),
            'governorates' => ShippingGovernorate::where('is_active', true)
                ->orderBy('sort_order')
                ->orderBy('name')
                ->get(),
        ]);
    }

    public function place(Request $request): RedirectResponse
    {
        $items = $this->cart->items();

        if ($items->isEmpty()) {
            return redirect()->route('storefront.cart')->with('status', 'السلة فارغة.');
        }

        $data = $request->validate([
            'billing_first_name' => ['required', 'string', 'max:255'],
            'billing_last_name' => ['required', 'string', 'max:255'],
            'billing_phone' => ['required', 'string', 'max:30'],
            'billing_email' => ['nullable', 'email', 'max:255'],
            'billing_address' => ['required', 'string', 'max:1000'],
            'billing_city' => ['nullable', 'string', 'max:255'],
            'shipping_governorate_id' => ['nullable', 'integer', 'exists:shipping_governorates,id'],
            'shipping_area_id' => ['nullable', 'integer', 'exists:shipping_areas,id'],
            'customer_note' => ['nullable', 'string', 'max:2000'],
        ]);

        $shippingFee = 0;
        $area = null;

        if (! empty($data['shipping_area_id'])) {
            $area = ShippingArea::find($data['shipping_area_id']);
            $shippingFee = $area?->shipping_cost ?? 0;
        }

        $subtotal = $this->cart->subtotal();
        $grandTotal = round($subtotal + $shippingFee, 2);

        $order = Order::create([
            'order_number' => 'ORD-' . strtoupper(Str::random(8)),
            'customer_id' => null,
            'shipping_governorate_id' => $data['shipping_governorate_id'] ?? null,
            'shipping_area_id' => $data['shipping_area_id'] ?? null,
            'source' => 'laravel_storefront',
            'status' => 'pending',
            'billing_first_name' => $data['billing_first_name'],
            'billing_last_name' => $data['billing_last_name'],
            'billing_email' => $data['billing_email'] ?? null,
            'billing_phone' => $data['billing_phone'],
            'billing_address' => $data['billing_address'],
            'billing_city' => $data['billing_city'] ?? null,
            'billing_country' => 'EG',
            'shipping_first_name' => $data['billing_first_name'],
            'shipping_last_name' => $data['billing_last_name'],
            'shipping_address' => $data['billing_address'],
            'shipping_city' => $data['billing_city'] ?? null,
            'shipping_country' => 'EG',
            'shipping_fee' => $shippingFee,
            'subtotal' => $subtotal,
            'discount_total' => 0,
            'grand_total' => $grandTotal,
            'currency' => 'EGP',
            'payment_method' => 'cod',
            'customer_note' => $data['customer_note'] ?? null,
            'customer_snapshot' => [
                'name' => $data['billing_first_name'] . ' ' . $data['billing_last_name'],
                'phone' => $data['billing_phone'],
                'email' => $data['billing_email'] ?? null,
            ],
            'shipping_snapshot' => $area ? [
                'governorate' => $area->governorate->name ?? null,
                'area' => $area->name,
                'cost' => $shippingFee,
            ] : null,
            'placed_at' => now(),
        ]);

        foreach ($items as $item) {
            OrderItem::create([
                'order_id' => $order->id,
                'product_id' => $item['product']->id,
                'product_name' => $item['product']->name,
                'sku' => $item['product']->sku,
                'quantity' => $item['quantity'],
                'unit_price' => $item['product']->price,
                'line_total' => $item['line_total'],
                'product_snapshot' => [
                    'name' => $item['product']->name,
                    'sku' => $item['product']->sku,
                    'price' => $item['product']->price,
                ],
            ]);
        }

        $this->cart->clear();

        return redirect()->route('storefront.order.confirmation', $order);
    }

    public function confirmation(Order $order): View
    {
        $order->load('items');

        $whatsappNumber = StoreSetting::value('whatsapp_number');
        $whatsappMessage = $this->buildWhatsAppMessage($order);

        return view('storefront.order-confirmation', [
            'order' => $order,
            'whatsappNumber' => $whatsappNumber,
            'whatsappMessage' => $whatsappMessage,
        ]);
    }

    public function areas(Request $request): JsonResponse
    {
        $areas = ShippingArea::query()
            ->where('shipping_governorate_id', $request->integer('governorate_id'))
            ->where('is_active', true)
            ->orderBy('sort_order')
            ->orderBy('name')
            ->get(['id', 'name', 'shipping_cost', 'delivery_days_min', 'delivery_days_max']);

        return response()->json($areas);
    }

    private function buildWhatsAppMessage(Order $order): string
    {
        $template = StoreSetting::value('whatsapp_order_template');

        if (! $template) {
            $template = "طلب جديد رقم {order_number}\nالعميل: {customer_name}\nالإجمالي: {grand_total} {currency}";
        }

        $itemsList = $order->items->map(fn ($item) => "• {$item->product_name} × {$item->quantity} = {$item->line_total} EGP")->implode("\n");

        $message = str_replace([
            '{order_number}',
            '{customer_name}',
            '{grand_total}',
            '{currency}',
        ], [
            $order->order_number,
            $order->billing_first_name . ' ' . $order->billing_last_name,
            number_format((float) $order->grand_total, 2),
            $order->currency,
        ], $template);

        $message .= "\n\n📦 المنتجات:\n" . $itemsList;

        if ($order->billing_phone) {
            $message .= "\n📞 الهاتف: " . $order->billing_phone;
        }

        if ($order->billing_address) {
            $message .= "\n📍 العنوان: " . $order->billing_address;
        }

        if ($order->shipping_fee > 0) {
            $message .= "\n🚚 الشحن: " . number_format((float) $order->shipping_fee, 2) . ' EGP';
        }

        return $message;
    }
}
