@extends('admin.layout')

@section('title', 'تفاصيل طلب جديد')

@section('content')
    <section class="panel">
        <div class="panel-head">
            <h2>{{ $order->order_number }}</h2>
            <span class="pill">{{ $statuses[$order->status] ?? $order->status }}</span>
        </div>
        <div class="panel-body">
            <form class="toolbar" method="post" action="{{ route('admin.orders.status', $order) }}">
                @csrf
                @method('patch')
                <div class="field">
                    <label for="status">تغيير الحالة</label>
                    <select id="status" name="status">
                        @foreach ($statuses as $value => $label)
                            <option value="{{ $value }}" @selected($order->status === $value)>{{ $label }}</option>
                        @endforeach
                    </select>
                </div>
                <button class="btn" type="submit">حفظ الحالة</button>
            </form>
        </div>
    </section>

    <section class="panel">
        <div class="panel-head"><h2>بيانات العميل والشحن</h2></div>
        <div class="panel-body grid-2">
            <div>
                <p><strong>الاسم:</strong> {{ trim($order->billing_first_name.' '.$order->billing_last_name) ?: '-' }}</p>
                <p><strong>الهاتف:</strong> {{ $order->billing_phone ?: '-' }}</p>
                <p><strong>البريد:</strong> {{ $order->billing_email ?: '-' }}</p>
                <p><strong>العنوان:</strong><br>{{ $order->billing_address ?: '-' }}</p>
            </div>
            <div>
                <p><strong>المحافظة:</strong> {{ $order->governorate?->name ?: '-' }}</p>
                <p><strong>المنطقة:</strong> {{ $order->area?->name ?: '-' }}</p>
                <p><strong>الشحن:</strong> {{ number_format((float) $order->shipping_fee, 2) }} {{ $order->currency }}</p>
                <p><strong>ملاحظات:</strong><br>{{ $order->customer_note ?: '-' }}</p>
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
