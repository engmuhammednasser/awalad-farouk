@extends('admin.layout')

@section('title', 'تفاصيل طلب قديم')

@section('content')
    <section class="panel">
        <div class="panel-head">
            <h2>{{ $order->order_number }}</h2>
            <span class="pill warn">Historical read-only</span>
        </div>
        <div class="panel-body grid-2">
            <div>
                <p><strong>الحالة:</strong> {{ $order->status }}</p>
                <p><strong>الاسم:</strong> {{ trim($order->billing_first_name.' '.$order->billing_last_name) ?: '-' }}</p>
                <p><strong>الهاتف:</strong> {{ $order->billing_phone ?: '-' }}</p>
                <p><strong>البريد:</strong> {{ $order->billing_email ?: '-' }}</p>
                <p><strong>العنوان:</strong><br>{{ $order->billing_address ?: '-' }}</p>
            </div>
            <div>
                <p><strong>الشحن:</strong> {{ number_format((float) $order->shipping_fee, 2) }} {{ $order->currency }}</p>
                <p><strong>الإجمالي:</strong> {{ number_format((float) $order->grand_total, 2) }} {{ $order->currency }}</p>
                <p><strong>تاريخ الطلب:</strong> {{ $order->ordered_at?->format('Y-m-d H:i') ?: '-' }}</p>
                <p><strong>Partial:</strong> {{ $order->is_partially_imported ? 'نعم' : 'لا' }}</p>
            </div>
        </div>
    </section>

    <section class="panel">
        <div class="panel-head"><h2>عناصر الطلب</h2></div>
        <div class="panel-body">
            <table>
                <thead>
                    <tr>
                        <th>المنتج</th>
                        <th>SKU</th>
                        <th>الكمية</th>
                        <th>سعر الوحدة</th>
                        <th>الإجمالي</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($order->items as $item)
                        <tr>
                            <td>{{ $item->product_name }}</td>
                            <td class="muted">{{ $item->sku ?: '-' }}</td>
                            <td>{{ $item->quantity }}</td>
                            <td class="money">{{ number_format((float) $item->unit_price, 2) }}</td>
                            <td class="money">{{ number_format((float) $item->line_total, 2) }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </section>
@endsection
