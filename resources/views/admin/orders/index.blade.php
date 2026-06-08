@extends('admin.layout')

@section('title', 'الطلبات الجديدة')

@section('content')
    <section class="panel">
        <div class="panel-head"><h2>بحث وتصفية</h2></div>
        <div class="panel-body">
            <form class="toolbar" method="get" action="{{ route('admin.orders.index') }}">
                <div class="field">
                    <label for="q">بحث</label>
                    <input id="q" name="q" value="{{ request('q') }}" placeholder="رقم الطلب، الهاتف، البريد">
                </div>
                <div class="field">
                    <label for="status">الحالة</label>
                    <select id="status" name="status">
                        <option value="">كل الحالات</option>
                        @foreach ($statuses as $value => $label)
                            <option value="{{ $value }}" @selected(request('status') === $value)>{{ $label }}</option>
                        @endforeach
                    </select>
                </div>
                <button class="btn" type="submit">تطبيق</button>
                <a class="btn secondary" href="{{ route('admin.orders.index') }}">إلغاء</a>
            </form>
        </div>
    </section>

    <section class="panel">
        <div class="panel-head">
            <h2>طلبات Laravel الجديدة</h2>
            <span class="pill">{{ number_format($orders->total()) }} طلب</span>
        </div>
        <div class="panel-body">
            @if ($orders->isEmpty())
                <p class="muted">لا توجد طلبات جديدة بعد. هذا القسم جاهز لطلبات Checkout في Phase 4.</p>
            @else
                <table>
                    <thead>
                        <tr>
                            <th>رقم الطلب</th>
                            <th>العميل</th>
                            <th>الهاتف</th>
                            <th>الشحن</th>
                            <th>الحالة</th>
                            <th>الإجمالي</th>
                            <th>إجراءات</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($orders as $order)
                            <tr>
                                <td>{{ $order->order_number }}</td>
                                <td>{{ trim($order->billing_first_name.' '.$order->billing_last_name) ?: '-' }}</td>
                                <td class="muted">{{ $order->billing_phone ?: '-' }}</td>
                                <td class="muted">{{ $order->governorate?->name }} {{ $order->area?->name }}</td>
                                <td><span class="pill">{{ $statuses[$order->status] ?? $order->status }}</span></td>
                                <td class="money">{{ number_format((float) $order->grand_total, 2) }} {{ $order->currency }}</td>
                                <td><a class="btn secondary" href="{{ route('admin.orders.show', $order) }}">تفاصيل</a></td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
                <div class="pagination">{{ $orders->links() }}</div>
            @endif
        </div>
    </section>
@endsection
