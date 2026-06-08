@extends('admin.layout')

@section('title', 'تفاصيل عميل')

@section('content')
    <section class="panel">
        <div class="panel-head"><h2>{{ trim($customer->first_name.' '.$customer->last_name) ?: $customer->username ?: 'عميل' }}</h2></div>
        <div class="panel-body grid-2">
            <div>
                <p><strong>البريد:</strong> {{ $customer->email ?: '-' }}</p>
                <p><strong>الهاتف:</strong> {{ $customer->phone ?: '-' }}</p>
                <p><strong>الدولة:</strong> {{ $customer->country ?: '-' }}</p>
            </div>
            <div>
                <p><strong>المدينة:</strong> {{ $customer->city ?: '-' }}</p>
                <p><strong>المنطقة:</strong> {{ $customer->state ?: '-' }}</p>
                <p><strong>تاريخ التسجيل:</strong> {{ $customer->registered_at?->format('Y-m-d') ?: '-' }}</p>
            </div>
        </div>
    </section>

    <section class="panel">
        <div class="panel-head"><h2>الطلبات الجديدة</h2></div>
        <div class="panel-body">
            @if ($customer->orders->isEmpty())
                <p class="muted">لا توجد طلبات Laravel جديدة لهذا العميل.</p>
            @else
                <table>
                    <thead><tr><th>رقم الطلب</th><th>الحالة</th><th>الإجمالي</th><th>التاريخ</th></tr></thead>
                    <tbody>
                        @foreach ($customer->orders as $order)
                            <tr>
                                <td><a href="{{ route('admin.orders.show', $order) }}">{{ $order->order_number }}</a></td>
                                <td>{{ $order->status }}</td>
                                <td class="money">{{ number_format((float) $order->grand_total, 2) }} {{ $order->currency }}</td>
                                <td class="muted">{{ $order->placed_at?->format('Y-m-d') ?: '-' }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            @endif
        </div>
    </section>

    <section class="panel">
        <div class="panel-head"><h2>الطلبات القديمة</h2></div>
        <div class="panel-body">
            @if ($customer->historicalOrders->isEmpty())
                <p class="muted">لا توجد طلبات WooCommerce قديمة لهذا العميل.</p>
            @else
                <table>
                    <thead><tr><th>رقم الطلب</th><th>الحالة</th><th>الإجمالي</th><th>التاريخ</th></tr></thead>
                    <tbody>
                        @foreach ($customer->historicalOrders as $order)
                            <tr>
                                <td><a href="{{ route('admin.historical-orders.show', $order) }}">{{ $order->order_number }}</a></td>
                                <td>{{ $order->status }}</td>
                                <td class="money">{{ number_format((float) $order->grand_total, 2) }} {{ $order->currency }}</td>
                                <td class="muted">{{ $order->ordered_at?->format('Y-m-d') ?: '-' }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            @endif
        </div>
    </section>
@endsection
