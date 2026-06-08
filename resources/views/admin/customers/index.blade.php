@extends('admin.layout')

@section('title', 'العملاء')

@section('content')
    <section class="panel">
        <div class="panel-head"><h2>بحث</h2></div>
        <div class="panel-body">
            <form class="toolbar" method="get" action="{{ route('admin.customers.index') }}">
                <div class="field">
                    <label for="q">بحث</label>
                    <input id="q" name="q" value="{{ request('q') }}" placeholder="اسم، بريد، أو هاتف">
                </div>
                <button class="btn" type="submit">بحث</button>
                <a class="btn secondary" href="{{ route('admin.customers.index') }}">إلغاء</a>
            </form>
        </div>
    </section>

    <section class="panel">
        <div class="panel-head">
            <h2>قائمة العملاء</h2>
            <span class="pill">{{ number_format($customers->total()) }} عميل</span>
        </div>
        <div class="panel-body">
            <table>
                <thead>
                    <tr>
                        <th>الاسم</th>
                        <th>البريد</th>
                        <th>الهاتف</th>
                        <th>المدينة</th>
                        <th>طلبات جديدة</th>
                        <th>طلبات قديمة</th>
                        <th>إجراءات</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($customers as $customer)
                        <tr>
                            <td>{{ trim($customer->first_name.' '.$customer->last_name) ?: $customer->username ?: '-' }}</td>
                            <td class="muted">{{ $customer->email ?: '-' }}</td>
                            <td class="muted">{{ $customer->phone ?: '-' }}</td>
                            <td>{{ $customer->city ?: '-' }}</td>
                            <td>{{ $customer->orders_count }}</td>
                            <td>{{ $customer->historical_orders_count }}</td>
                            <td><a class="btn secondary" href="{{ route('admin.customers.show', $customer) }}">تفاصيل</a></td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
            <div class="pagination">{{ $customers->links() }}</div>
        </div>
    </section>
@endsection
