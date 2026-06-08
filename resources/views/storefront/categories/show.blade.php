@extends('storefront.layout')

@section('title', $category->meta_title ?: $category->name)
@section('meta_description', $category->meta_description ?: strip_tags($category->description))

@section('content')
    <!-- PAGE HEADER -->
    <section class="shop-header">
        <div class="wrap">
            <div class="breadcrumbs">
                <a href="{{ url('/') }}">الرئيسية</a>
                <span class="sep">›</span>
                <a href="{{ url('/categories') }}">المتجر</a>
                @foreach ($breadcrumbs as $crumb)
                    <span class="sep">›</span>
                    @if ($loop->last)
                        <span class="current">{{ $crumb->name }}</span>
                    @else
                        <a href="{{ url('/category/' . $crumb->slug) }}">{{ $crumb->name }}</a>
                    @endif
                @endforeach
            </div>

            <div class="header-content">
                <h1 class="page-title">{{ $category->name }}</h1>
                <p class="page-subtitle">{{ strip_tags($category->description) ?: 'تصفح أفضل المنتجات في قسم ' . $category->name . ' بأفضل الأسعار.' }}</p>
                
                <div class="trust-chips">
                    <span class="chip">🚚 شحن سريع</span>
                    <span class="chip">🛡️ دفع آمن</span>
                    <span class="chip">🎧 دعم فني</span>
                    <span class="chip">📦 منتجات متنوعة</span>
                </div>
            </div>
        </div>
    </section>

    <!-- MAIN SHOP AREA -->
    <section class="section" style="padding-top: 32px; background: var(--bg-warm);">
        <div class="wrap shop-layout">
            
            <!-- SIDEBAR FILTERS (Desktop) -->
            <aside class="shop-sidebar">
                <div class="sidebar-inner">
                    <div class="filter-widget">
                        <h3 class="widget-title">التصنيفات</h3>
                        <ul class="widget-list">
                            @if ($subcategories->isNotEmpty())
                                @foreach ($subcategories as $sub)
                                    <li><a href="{{ url('/category/' . $sub->slug) }}">{{ $sub->name }}</a></li>
                                @endforeach
                            @else
                                <li><a href="{{ url('/categories') }}">كل التصنيفات</a></li>
                                <li><a href="{{ url('/category/car-audio') }}">صوتيات وشاشات</a></li>
                                <li><a href="{{ url('/category/lighting') }}">إضاءة ولمبات</a></li>
                                <li><a href="{{ url('/category/alarms') }}">إنذار وسنتر</a></li>
                            @endif
                        </ul>
                    </div>

                    <div class="filter-widget">
                        <h3 class="widget-title">السعر</h3>
                        <div class="price-inputs">
                            <input type="number" placeholder="من" class="form-input" style="padding: 8px;">
                            <span>-</span>
                            <input type="number" placeholder="إلى" class="form-input" style="padding: 8px;">
                        </div>
                        <button class="btn btn-outline btn-sm" style="width: 100%; margin-top: 8px;">تطبيق</button>
                    </div>

                    <div class="filter-widget">
                        <h3 class="widget-title">حالة التوفر</h3>
                        <label style="display: flex; align-items: center; gap: 8px; font-size: 14px; cursor: pointer;">
                            <input type="checkbox" checked style="accent-color: var(--brand);"> إخفاء المنتجات غير المتوفرة
                        </label>
                    </div>
                </div>
            </aside>

            <!-- PRODUCT GRID AREA -->
            <div class="shop-content">
                <!-- Search & Sort Bar -->
                <div class="shop-toolbar">
                    <form class="shop-search" action="{{ url('/search') }}" method="GET">
                        <input type="text" name="q" placeholder="ابحث باسم المنتج، نوع العربية، أو الكود...">
                        <button type="submit">بحث</button>
                    </form>

                    <div class="shop-sort">
                        <span style="font-size: 13px; color: var(--ink-muted); white-space: nowrap;">{{ $products->total() }} منتج</span>
                        <form action="{{ url()->current() }}" method="GET">
                            <select name="sort" class="form-select" onchange="this.form.submit()">
                                <option value="newest" @selected($currentSort === 'newest')>الأحدث</option>
                                <option value="price_asc" @selected($currentSort === 'price_asc')>السعر: الأقل</option>
                                <option value="price_desc" @selected($currentSort === 'price_desc')>السعر: الأعلى</option>
                                <option value="name" @selected($currentSort === 'name')>الاسم</option>
                            </select>
                        </form>
                    </div>
                </div>

                <!-- Products -->
                @if ($products->isEmpty())
                    <div style="background: #fff; border: 1px solid var(--border); border-radius: var(--radius); padding: 48px; text-align: center; color: var(--ink-muted);">
                        <div style="font-size: 48px; margin-bottom: 16px;">🔍</div>
                        <h3>لا توجد منتجات مطابقة</h3>
                        <p>لم نتمكن من العثور على منتجات في هذا القسم.</p>
                    </div>
                @else
                    <div class="products-grid shop-grid">
                        @foreach ($products as $product)
                            @include('storefront.partials.product-card', ['product' => $product])
                        @endforeach
                    </div>

                    <div style="display: flex; justify-content: center; margin-top: 48px;">
                        {{ $products->links() }}
                    </div>
                @endif
            </div>

        </div>
    </section>

    <!-- Mobile Sticky Filter Bar -->
    <div class="mobile-filter-bar">
        <button class="btn btn-outline" style="flex: 1; border-color: var(--border); color: var(--ink);">
            ⚙️ فلاتر
        </button>
        <button class="btn btn-outline" style="flex: 1; border-color: var(--border); color: var(--ink);">
            ⇅ ترتيب
        </button>
    </div>

    <style>
        .shop-header {
            background: #fff;
            border-bottom: 1px solid var(--border);
            padding: 24px 0 32px;
        }
        .breadcrumbs {
            font-size: 13px;
            color: var(--ink-muted);
            margin-bottom: 24px;
            display: flex;
            align-items: center;
            gap: 8px;
            flex-wrap: wrap;
        }
        .breadcrumbs a:hover { color: var(--brand); }
        .breadcrumbs .sep { color: var(--border); }
        .breadcrumbs .current { color: var(--ink); font-weight: 700; }

        .header-content { text-align: center; max-width: 800px; margin: 0 auto; }
        .page-title { font-size: 32px; font-weight: 900; color: var(--ink); margin-bottom: 12px; }
        .page-subtitle { font-size: 15px; color: var(--ink-muted); margin-bottom: 24px; }
        
        .trust-chips { display: flex; justify-content: center; gap: 12px; flex-wrap: wrap; }
        .chip { background: var(--bg-warm); padding: 6px 16px; border-radius: 20px; font-size: 12px; font-weight: 700; border: 1px solid var(--border); color: var(--ink-secondary); }

        .shop-layout {
            display: grid;
            grid-template-columns: 260px 1fr;
            gap: 32px;
            align-items: start;
        }

        .shop-sidebar {
            position: sticky;
            top: 100px;
        }
        .sidebar-inner {
            background: #fff;
            border: 1px solid var(--border);
            border-radius: var(--radius);
            padding: 24px;
        }
        .filter-widget { margin-bottom: 24px; padding-bottom: 24px; border-bottom: 1px solid var(--border); }
        .filter-widget:last-child { margin-bottom: 0; padding-bottom: 0; border-bottom: none; }
        .widget-title { font-size: 15px; font-weight: 800; margin-bottom: 16px; color: var(--ink); }
        .widget-list li { margin-bottom: 12px; }
        .widget-list a { font-size: 14px; color: var(--ink-secondary); }
        .widget-list a:hover { color: var(--brand); }
        .price-inputs { display: flex; align-items: center; gap: 8px; }

        .shop-toolbar {
            background: #fff;
            border: 1px solid var(--border);
            border-radius: var(--radius);
            padding: 16px;
            margin-bottom: 24px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 24px;
        }
        .shop-search { flex: 1; display: flex; position: relative; }
        .shop-search input { width: 100%; height: 44px; padding: 0 100px 0 16px; border: 1px solid var(--border); border-radius: var(--radius-sm); font-size: 14px; }
        .shop-search input:focus { border-color: var(--brand); }
        .shop-search button { position: absolute; right: 4px; top: 4px; bottom: 4px; padding: 0 20px; background: var(--brand); color: white; border: none; border-radius: 4px; font-weight: 700; cursor: pointer; }
        
        .shop-sort { display: flex; align-items: center; gap: 16px; }
        .shop-sort select { padding: 8px 16px; border-radius: var(--radius-sm); border: 1px solid var(--border); background: var(--bg-warm); font-size: 14px; font-weight: 600; }

        .mobile-filter-bar {
            display: none;
            position: fixed;
            bottom: 60px; /* Above mobile nav */
            left: 0; right: 0;
            background: #fff;
            border-top: 1px solid var(--border);
            padding: 8px 16px;
            gap: 8px;
            z-index: 800;
        }

        @media (max-width: 1024px) {
            .shop-layout { grid-template-columns: 1fr; }
            .shop-sidebar { display: none; }
            .mobile-filter-bar { display: flex; }
            .shop-grid { grid-template-columns: repeat(3, 1fr); }
        }
        @media (max-width: 768px) {
            .shop-grid { grid-template-columns: repeat(2, 1fr); gap: 12px; }
            .shop-toolbar { flex-direction: column; }
            .shop-sort { width: 100%; justify-content: space-between; }
        }
    </style>
@endsection
