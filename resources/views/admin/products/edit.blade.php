@extends('admin.layout')

@section('title', 'تعديل منتج')

@section('top-actions')
    <a class="btn secondary" href="{{ route('products.show', $product) }}">عرض في المتجر</a>
@endsection

@section('content')
    <form method="post" action="{{ route('admin.products.update', $product) }}" enctype="multipart/form-data">
        @method('put')
        @include('admin.products._form')
    </form>

    <section class="panel">
        <div class="panel-head">
            <h2>صور المنتج</h2>
            <span class="pill">{{ $product->images->count() }} صورة</span>
        </div>
        <div class="panel-body">
            @if ($product->images->isEmpty())
                <p class="muted">لا توجد صور مرتبطة بهذا المنتج.</p>
            @else
                <div class="images-grid">
                    @foreach ($product->images as $image)
                        <div class="image-tile">
                            <img src="{{ asset($image->thumbnail_path ?: $image->path) }}" alt="{{ $image->alt ?: $product->name }}">
                            <div class="actions">
                                @if ($image->is_primary)
                                    <span class="pill ok">أساسية</span>
                                @else
                                    <form method="post" action="{{ route('admin.products.images.primary', [$product, $image]) }}">
                                        @csrf
                                        <button class="btn secondary" type="submit">أساسية</button>
                                    </form>
                                @endif
                                <form method="post" action="{{ route('admin.products.images.destroy', [$product, $image]) }}">
                                    @csrf
                                    @method('delete')
                                    <button class="btn danger" type="submit">حذف</button>
                                </form>
                            </div>
                        </div>
                    @endforeach
                </div>
            @endif
        </div>
    </section>
@endsection
