@extends('admin.layout')

@section('title', 'الرئيسية')

@section('content')
    <section class="stats">
        <div class="stat"><span>كل المنتجات</span><strong>{{ number_format($stats['products']) }}</strong></div>
        <div class="stat"><span>منتجات منشورة</span><strong>{{ number_format($stats['published_products']) }}</strong></div>
        <div class="stat"><span>غير متوفرة</span><strong>{{ number_format($stats['unavailable_products']) }}</strong></div>
        <div class="stat"><span>صور المنتجات</span><strong>{{ number_format($stats['images']) }}</strong></div>
        <div class="stat"><span>العملاء</span><strong>{{ number_format($stats['customers']) }}</strong></div>
        <div class="stat"><span>طلبات جديدة</span><strong>{{ number_format($stats['orders']) }}</strong></div>
        <div class="stat"><span>طلبات قديمة</span><strong>{{ number_format($stats['historical_orders']) }}</strong></div>
        <div class="stat"><span>تحذيرات الاستيراد</span><strong>{{ number_format($stats['import_warnings']) }}</strong></div>
    </section>

    <section class="panel">
        <div class="panel-head">
            <h2>آخر المنتجات</h2>
            <a class="btn secondary" href="{{ route('admin.products.index') }}">عرض المنتجات</a>
        </div>
        <div class="panel-body">
            <table>
                <thead>
                    <tr>
                        <th>الصورة</th>
                        <th>المنتج</th>
                        <th>SKU</th>
                        <th>السعر</th>
                        <th>الحالة</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($latestProducts as $product)
                        @php($image = $product->images->first())
                        <tr>
                            <td>
                                @if ($image)
                                    <img class="thumb" src="{{ asset($image->thumbnail_path ?: $image->path) }}" alt="{{ $product->name }}">
                                @else
                                    <span class="pill">بدون صورة</span>
                                @endif
                            </td>
                            <td><a href="{{ route('admin.products.edit', $product) }}">{{ $product->name }}</a></td>
                            <td class="muted">{{ $product->sku ?: '-' }}</td>
                            <td class="money">{{ $product->price ? number_format((float) $product->price, 2).' EGP' : '-' }}</td>
                            <td><span class="pill">{{ $product->status }}</span></td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </section>

    <section class="panel">
        <div class="panel-head">
            <h2>آخر الطلبات الجديدة</h2>
            <a class="btn secondary" href="{{ route('admin.orders.index') }}">عرض الطلبات</a>
        </div>
        <div class="panel-body">
            @if ($latestOrders->isEmpty())
                <p class="muted">لا توجد طلبات Laravel جديدة حتى الآن. الطلبات القديمة موجودة في قسم الطلبات القديمة.</p>
            @else
                <table>
                    <thead>
                        <tr>
                            <th>رقم الطلب</th>
                            <th>الحالة</th>
                            <th>الإجمالي</th>
                            <th>التاريخ</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($latestOrders as $order)
                            <tr>
                                <td><a href="{{ route('admin.orders.show', $order) }}">{{ $order->order_number }}</a></td>
                                <td><span class="pill">{{ $order->status }}</span></td>
                                <td class="money">{{ number_format((float) $order->grand_total, 2) }} {{ $order->currency }}</td>
                                <td class="muted">{{ $order->placed_at?->format('Y-m-d H:i') ?: '-' }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            @endif
        </div>
    </section>
@endsection
