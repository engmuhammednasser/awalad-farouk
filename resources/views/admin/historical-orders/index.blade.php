@extends('admin.layout')

@section('title', 'الطلبات القديمة')

@section('content')
    <section class="panel">
        <div class="panel-head"><h2>بحث وتصفية</h2><span class="pill warn">Read-only</span></div>
        <div class="panel-body">
            <form class="toolbar" method="get" action="{{ route('admin.historical-orders.index') }}">
                <div class="field">
                    <label for="q">بحث</label>
                    <input id="q" name="q" value="{{ request('q') }}" placeholder="رقم الطلب، الهاتف، البريد">
                </div>
                <div class="field">
                    <label for="status">الحالة</label>
                    <select id="status" name="status">
                        <option value="">كل الحالات</option>
                        @foreach ($statuses as $status)
                            <option value="{{ $status }}" @selected(request('status') === $status)>{{ $status }}</option>
                        @endforeach
                    </select>
                </div>
                <button class="btn" type="submit">تطبيق</button>
                <a class="btn secondary" href="{{ route('admin.historical-orders.index') }}">إلغاء</a>
            </form>
        </div>
    </section>

    <section class="panel">
        <div class="panel-head">
            <h2>طلبات WooCommerce المستوردة</h2>
            <span class="pill">{{ number_format($orders->total()) }} طلب</span>
        </div>
        <div class="panel-body">
            <table>
                <thead>
                    <tr>
                        <th>رقم الطلب</th>
                        <th>العميل</th>
                        <th>الهاتف</th>
                        <th>الحالة</th>
                        <th>الإجمالي</th>
                        <th>التاريخ</th>
                        <th>إجراءات</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($orders as $order)
                        <tr>
                            <td>{{ $order->order_number }}</td>
                            <td>{{ trim($order->billing_first_name.' '.$order->billing_last_name) ?: '-' }}</td>
                            <td class="muted">{{ $order->billing_phone ?: '-' }}</td>
                            <td><span class="pill">{{ $order->status }}</span></td>
                            <td class="money">{{ number_format((float) $order->grand_total, 2) }} {{ $order->currency }}</td>
                            <td class="muted">{{ $order->ordered_at?->format('Y-m-d') ?: '-' }}</td>
                            <td><a class="btn secondary" href="{{ route('admin.historical-orders.show', $order) }}">تفاصيل</a></td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
            <div class="pagination">{{ $orders->links() }}</div>
        </div>
    </section>
@endsection
