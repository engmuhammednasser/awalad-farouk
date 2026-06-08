<!doctype html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Awlad Farouk - المنتجات المستوردة</title>
    <style>
        :root {
            color-scheme: light;
            --ink: #202124;
            --muted: #6a6f78;
            --line: #dde1e6;
            --panel: #ffffff;
            --bg: #f5f6f8;
            --brand: #0f766e;
            --brand-dark: #115e59;
            --warning: #b45309;
        }

        * { box-sizing: border-box; }

        body {
            margin: 0;
            background: var(--bg);
            color: var(--ink);
            font-family: Tahoma, Arial, sans-serif;
        }

        a { color: inherit; text-decoration: none; }

        .topbar {
            background: var(--panel);
            border-bottom: 1px solid var(--line);
            position: sticky;
            top: 0;
            z-index: 10;
        }

        .wrap {
            width: min(1180px, calc(100% - 32px));
            margin: 0 auto;
        }

        .topbar .wrap {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 20px;
            min-height: 72px;
        }

        .brand {
            display: grid;
            gap: 4px;
        }

        .brand strong {
            font-size: 22px;
        }

        .brand span {
            color: var(--muted);
            font-size: 13px;
        }

        .badge {
            color: var(--brand-dark);
            background: #dff7f3;
            border: 1px solid #b8e8df;
            border-radius: 999px;
            padding: 8px 12px;
            font-size: 13px;
            white-space: nowrap;
        }

        main {
            padding: 28px 0 48px;
        }

        .stats {
            display: grid;
            grid-template-columns: repeat(5, minmax(0, 1fr));
            gap: 12px;
            margin-bottom: 24px;
        }

        .stat, .product {
            background: var(--panel);
            border: 1px solid var(--line);
            border-radius: 8px;
        }

        .stat {
            padding: 16px;
        }

        .stat span {
            display: block;
            color: var(--muted);
            font-size: 13px;
            margin-bottom: 8px;
        }

        .stat strong {
            font-size: 24px;
        }

        .section-head {
            display: flex;
            align-items: end;
            justify-content: space-between;
            gap: 16px;
            margin: 10px 0 16px;
        }

        h1 {
            margin: 0;
            font-size: 26px;
        }

        .section-head p {
            margin: 6px 0 0;
            color: var(--muted);
            font-size: 14px;
        }

        .grid {
            display: grid;
            grid-template-columns: repeat(4, minmax(0, 1fr));
            gap: 16px;
        }

        .product {
            overflow: hidden;
            min-width: 0;
        }

        .image {
            display: block;
            aspect-ratio: 1 / 1;
            background: #eceff3;
            border-bottom: 1px solid var(--line);
        }

        .image img {
            width: 100%;
            height: 100%;
            object-fit: contain;
            display: block;
            padding: 10px;
        }

        .placeholder {
            display: grid;
            place-items: center;
            height: 100%;
            color: var(--muted);
            font-size: 13px;
        }

        .body {
            padding: 14px;
        }

        .name {
            display: block;
            min-height: 44px;
            font-weight: 700;
            line-height: 1.45;
        }

        .meta {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            justify-content: space-between;
            gap: 8px;
            margin-top: 12px;
            color: var(--muted);
            font-size: 13px;
        }

        .price {
            color: var(--brand-dark);
            font-weight: 700;
            font-size: 16px;
        }

        .stock {
            color: var(--warning);
        }

        .pager {
            display: flex;
            justify-content: center;
            margin-top: 26px;
        }

        .pager nav {
            direction: ltr;
        }

        @media (max-width: 900px) {
            .stats { grid-template-columns: repeat(2, minmax(0, 1fr)); }
            .grid { grid-template-columns: repeat(2, minmax(0, 1fr)); }
        }

        @media (max-width: 560px) {
            .topbar .wrap { align-items: start; flex-direction: column; padding: 14px 0; }
            .stats, .grid { grid-template-columns: 1fr; }
            .section-head { align-items: start; flex-direction: column; }
        }
    </style>
</head>
<body>
    <header class="topbar">
        <div class="wrap">
            <div class="brand">
                <strong>Awlad Farouk</strong>
                <span>معاينة بيانات WooCommerce المستوردة داخل Laravel</span>
            </div>
            <span class="badge">Phase 2 ETL مكتملة</span>
        </div>
    </header>

    <main class="wrap">
        <section class="stats" aria-label="Import counts">
            <div class="stat"><span>المنتجات</span><strong>{{ number_format($counts['products']) }}</strong></div>
            <div class="stat"><span>التصنيفات</span><strong>{{ number_format($counts['categories']) }}</strong></div>
            <div class="stat"><span>الصور</span><strong>{{ number_format($counts['images']) }}</strong></div>
            <div class="stat"><span>العملاء</span><strong>{{ number_format($counts['customers']) }}</strong></div>
            <div class="stat"><span>الطلبات القديمة</span><strong>{{ number_format($counts['orders']) }}</strong></div>
        </section>

        <section>
            <div class="section-head">
                <div>
                    <h1>المنتجات المستوردة</h1>
                    <p>هذه الصفحة تقرأ مباشرة من قاعدة Laravel بعد استيراد WooCommerce.</p>
                </div>
                <span class="badge">{{ $products->total() }} منتج</span>
            </div>

            <div class="grid">
                @foreach ($products as $product)
                    @php($image = $product->images->first())
                    <article class="product">
                        <a class="image" href="{{ route('products.show', $product) }}">
                            @if ($image)
                                <img src="{{ asset($image->thumbnail_path ?: $image->path) }}" alt="{{ $image->alt ?: $product->name }}">
                            @else
                                <span class="placeholder">لا توجد صورة</span>
                            @endif
                        </a>
                        <div class="body">
                            <a class="name" href="{{ route('products.show', $product) }}">{{ $product->name }}</a>
                            <div class="meta">
                                <span class="price">
                                    @if ($product->price)
                                        {{ number_format((float) $product->price, 2) }} EGP
                                    @else
                                        بدون سعر
                                    @endif
                                </span>
                                <span class="stock">{{ $product->stock_status }}</span>
                            </div>
                        </div>
                    </article>
                @endforeach
            </div>

            <div class="pager">
                {{ $products->links() }}
            </div>
        </section>
    </main>
</body>
</html>
