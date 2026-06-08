<!doctype html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $product->name }} - Awlad Farouk</title>
    <style>
        :root {
            --ink: #202124;
            --muted: #6a6f78;
            --line: #dde1e6;
            --panel: #ffffff;
            --bg: #f5f6f8;
            --brand: #0f766e;
            --brand-dark: #115e59;
        }

        * { box-sizing: border-box; }

        body {
            margin: 0;
            background: var(--bg);
            color: var(--ink);
            font-family: Tahoma, Arial, sans-serif;
            line-height: 1.7;
        }

        a { color: inherit; text-decoration: none; }

        .wrap {
            width: min(1120px, calc(100% - 32px));
            margin: 0 auto;
        }

        header {
            background: var(--panel);
            border-bottom: 1px solid var(--line);
        }

        header .wrap {
            display: flex;
            align-items: center;
            justify-content: space-between;
            min-height: 68px;
            gap: 16px;
        }

        .back {
            color: var(--brand-dark);
            font-weight: 700;
        }

        main {
            padding: 30px 0 50px;
        }

        .product {
            display: grid;
            grid-template-columns: minmax(0, 1fr) minmax(0, 1.1fr);
            gap: 24px;
            align-items: start;
        }

        .gallery, .details {
            background: var(--panel);
            border: 1px solid var(--line);
            border-radius: 8px;
            overflow: hidden;
        }

        .main-image {
            aspect-ratio: 1 / 1;
            background: #eceff3;
            display: grid;
            place-items: center;
        }

        .main-image img {
            width: 100%;
            height: 100%;
            object-fit: contain;
            padding: 18px;
            display: block;
        }

        .thumbs {
            display: grid;
            grid-template-columns: repeat(5, 1fr);
            gap: 8px;
            padding: 12px;
            border-top: 1px solid var(--line);
        }

        .thumbs img {
            width: 100%;
            aspect-ratio: 1 / 1;
            object-fit: contain;
            border: 1px solid var(--line);
            border-radius: 6px;
            background: #f7f8fa;
            padding: 4px;
        }

        .details {
            padding: 24px;
        }

        h1 {
            margin: 0 0 14px;
            font-size: 30px;
            line-height: 1.3;
        }

        .price {
            color: var(--brand-dark);
            font-size: 24px;
            font-weight: 700;
            margin-bottom: 14px;
        }

        .facts {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 10px;
            margin: 18px 0;
        }

        .fact {
            border: 1px solid var(--line);
            border-radius: 8px;
            padding: 10px 12px;
        }

        .fact span {
            display: block;
            color: var(--muted);
            font-size: 12px;
            margin-bottom: 4px;
        }

        .description {
            color: #34373d;
            border-top: 1px solid var(--line);
            padding-top: 18px;
        }

        @media (max-width: 820px) {
            .product { grid-template-columns: 1fr; }
            .facts { grid-template-columns: 1fr; }
        }
    </style>
</head>
<body>
    <header>
        <div class="wrap">
            <strong>Awlad Farouk</strong>
            <a class="back" href="{{ url('/') }}">رجوع للمنتجات</a>
        </div>
    </header>

    <main class="wrap">
        <article class="product">
            <section class="gallery">
                @php($primary = $product->images->first())
                <div class="main-image">
                    @if ($primary)
                        <img src="{{ asset($primary->webp_path ?: $primary->path) }}" alt="{{ $primary->alt ?: $product->name }}">
                    @else
                        <span>لا توجد صورة</span>
                    @endif
                </div>
                @if ($product->images->count() > 1)
                    <div class="thumbs">
                        @foreach ($product->images->take(10) as $image)
                            <img src="{{ asset($image->thumbnail_path ?: $image->path) }}" alt="{{ $image->alt ?: $product->name }}">
                        @endforeach
                    </div>
                @endif
            </section>

            <section class="details">
                <h1>{{ $product->name }}</h1>
                <div class="price">
                    @if ($product->price)
                        {{ number_format((float) $product->price, 2) }} EGP
                    @else
                        بدون سعر
                    @endif
                </div>

                <div class="facts">
                    <div class="fact"><span>SKU</span>{{ $product->sku ?: 'غير متوفر' }}</div>
                    <div class="fact"><span>حالة المخزون</span>{{ $product->stock_status }}</div>
                    <div class="fact"><span>الحالة</span>{{ $product->status }}</div>
                    <div class="fact"><span>التصنيف</span>{{ $product->categories->pluck('name')->join('، ') ?: 'بدون تصنيف' }}</div>
                </div>

                <div class="description">
                    {!! $product->description ?: $product->short_description ?: 'لا يوجد وصف لهذا المنتج في بيانات WooCommerce.' !!}
                </div>
            </section>
        </article>
    </main>
</body>
</html>
