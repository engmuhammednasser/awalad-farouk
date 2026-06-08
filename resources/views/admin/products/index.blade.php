@extends('admin.layout')

@section('title', 'المنتجات')

@section('top-actions')
    <a class="btn" href="{{ route('admin.products.create') }}">إضافة منتج</a>
@endsection

@section('content')
    <section class="panel">
        <div class="panel-head">
            <h2>بحث وتصفية</h2>
        </div>
        <div class="panel-body">
            <form class="toolbar" method="get" action="{{ route('admin.products.index') }}">
                <div class="field">
                    <label for="q">بحث</label>
                    <input id="q" name="q" value="{{ $filters['q'] ?? '' }}" placeholder="اسم، SKU، أو slug">
                </div>
                <div class="field">
                    <label for="status">حالة المنتج</label>
                    <select id="status" name="status">
                        <option value="">كل الحالات</option>
                        @foreach (['published' => 'منشور', 'hidden' => 'مخفي', 'unavailable' => 'غير متوفر'] as $value => $label)
                            <option value="{{ $value }}" @selected(($filters['status'] ?? '') === $value)>{{ $label }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="field">
                    <label for="stock_status">المخزون</label>
                    <select id="stock_status" name="stock_status">
                        <option value="">كل حالات المخزون</option>
                        @foreach (['instock' => 'متوفر', 'outofstock' => 'غير متوفر', 'onbackorder' => 'حجز مسبق'] as $value => $label)
                            <option value="{{ $value }}" @selected(($filters['stock_status'] ?? '') === $value)>{{ $label }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="field">
                    <label for="category_id">التصنيف</label>
                    <select id="category_id" name="category_id">
                        <option value="">كل التصنيفات</option>
                        @foreach ($categories as $category)
                            <option value="{{ $category->id }}" @selected((string) ($filters['category_id'] ?? '') === (string) $category->id)>{{ $category->name }}</option>
                        @endforeach
                    </select>
                </div>
                <button class="btn" type="submit">تطبيق</button>
                <a class="btn secondary" href="{{ route('admin.products.index') }}">إلغاء</a>
            </form>
        </div>
    </section>

    <section class="panel">
        <div class="panel-head">
            <h2>قائمة المنتجات</h2>
            <span class="pill">{{ number_format($products->total()) }} منتج</span>
        </div>
        <div class="panel-body">
            <table>
                <thead>
                    <tr>
                        <th>الصورة</th>
                        <th>المنتج</th>
                        <th>SKU</th>
                        <th>السعر</th>
                        <th>المخزون</th>
                        <th>التصنيف</th>
                        <th>الحالة</th>
                        <th>إجراءات</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($products as $product)
                        @php($image = $product->images->first())
                        <tr>
                            <td>
                                @if ($image)
                                    <img class="thumb" src="{{ asset($image->thumbnail_path ?: $image->path) }}" alt="{{ $product->name }}">
                                @else
                                    <span class="pill">بدون</span>
                                @endif
                            </td>
                            <td>
                                <strong>{{ $product->name }}</strong>
                                <div class="muted">{{ $product->slug }}</div>
                            </td>
                            <td class="muted">{{ $product->sku ?: '-' }}</td>
                            <td class="money">{{ $product->price ? number_format((float) $product->price, 2).' EGP' : '-' }}</td>
                            <td>{{ $product->stock_status }} @if($product->stock_quantity !== null)<span class="muted">({{ $product->stock_quantity }})</span>@endif</td>
                            <td class="muted">{{ $product->categories->pluck('name')->take(2)->join('، ') ?: '-' }}</td>
                            <td><span class="pill @if($product->status === 'published') ok @elseif($product->status === 'unavailable') warn @endif">{{ $product->status }}</span></td>
                            <td>
                                <div class="actions">
                                    <a class="btn secondary" href="{{ route('admin.products.edit', $product) }}">تعديل</a>
                                    <form method="post" action="{{ route('admin.products.destroy', $product) }}">
                                        @csrf
                                        @method('delete')
                                        <button class="btn warning" type="submit">تعطيل</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
            <div class="pagination">{{ $products->links() }}</div>
        </div>
    </section>
@endsection
