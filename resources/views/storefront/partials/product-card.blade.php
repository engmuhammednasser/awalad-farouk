@php
    $image = $product->images->first();
    $hasSale = $product->sale_price && $product->regular_price && $product->sale_price < $product->regular_price;
    $discount = $hasSale ? round((1 - $product->sale_price / $product->regular_price) * 100) : 0;
    
    // Mock rating for UI presentation as requested in Phase 5
    $mockRating = rand(40, 50) / 10;
    $mockReviewsCount = rand(5, 120);
@endphp

<article class="product-card">
    <!-- Image Area -->
    <a href="{{ url('/product/' . $product->slug) }}" class="card-image-wrap">
        @if ($image)
            <img src="{{ asset($image->thumbnail_path ?: $image->path) }}" alt="{{ $image->alt ?: $product->name }}" loading="lazy">
        @else
            <span class="no-image">لا توجد صورة</span>
        @endif
        
        <!-- Badges -->
        <div class="card-badges">
            @if ($hasSale && $discount > 0)
                <span class="badge badge-sale">خصم {{ $discount }}%</span>
            @elseif ($product->availableForSale())
                <span class="badge badge-stock">متوفر</span>
            @endif
        </div>
        
        <!-- Quick View Icon (Optional Mock) -->
        <div class="quick-view-icon" title="نظرة سريعة">👁️</div>
    </a>

    <!-- Card Content -->
    <div class="card-body">
        <!-- Category & SKU -->
        <div class="card-meta">
            @if($product->categories->isNotEmpty())
                <span class="card-category">{{ $product->categories->first()->name }}</span>
            @endif
            @if($product->sku)
                <span class="card-sku">كود: {{ $product->sku }}</span>
            @endif
        </div>

        <!-- Title -->
        <h3 class="card-title">
            <a href="{{ url('/product/' . $product->slug) }}" title="{{ $product->name }}">{{ $product->name }}</a>
        </h3>

        <!-- Rating (Mock) -->
        <div class="card-rating">
            <div class="stars">
                @for($i=1; $i<=5; $i++)
                    <span style="color: {{ $i <= $mockRating ? 'var(--stars)' : 'var(--border)' }}">★</span>
                @endfor
            </div>
            <span class="reviews-count">({{ $mockReviewsCount }})</span>
        </div>

        <!-- Price -->
        <div class="card-price-wrap">
            @if ($product->price)
                <span class="current-price">{{ number_format((float) $product->price, 2) }} ج.م</span>
                @if ($hasSale)
                    <span class="old-price">{{ number_format((float) $product->regular_price, 2) }}</span>
                @endif
            @else
                <span class="no-price">السعر غير متوفر</span>
            @endif
        </div>

        <!-- Actions -->
        <div class="card-actions">
            @if ($product->availableForSale())
                <button type="button" class="btn btn-primary btn-sm btn-block" onclick="addToCart({{ $product->id }}, this)">
                    🛒 أضف للسلة
                </button>
            @else
                <button type="button" class="btn btn-sm btn-block" style="background: var(--bg-warm); color: var(--ink-muted); cursor: not-allowed;" disabled>
                    نفد من المخزون
                </button>
            @endif
            
            <a href="https://wa.me/?text={{ urlencode('استفسار عن منتج: ' . $product->name . ' - ' . url('/product/' . $product->slug)) }}" target="_blank" class="btn btn-outline btn-sm btn-whatsapp-action">
                💬 اسأل واتساب
            </a>
        </div>
    </div>
</article>

<style>
    /* Scoped Styles for Product Card */
    .product-card {
        background: var(--bg-card);
        border: 1px solid var(--border);
        border-radius: var(--radius);
        overflow: hidden;
        transition: all var(--transition);
        display: flex;
        flex-direction: column;
        height: 100%;
        box-shadow: var(--shadow-sm);
    }
    .product-card:hover {
        transform: translateY(-4px);
        box-shadow: var(--shadow-lg);
        border-color: var(--border-hover);
    }

    .card-image-wrap {
        position: relative;
        aspect-ratio: 1 / 1;
        background: var(--bg-warm);
        overflow: hidden;
        display: block;
        border-bottom: 1px solid var(--border);
    }
    .card-image-wrap img {
        width: 100%;
        height: 100%;
        object-fit: contain;
        padding: 24px;
        transition: transform var(--transition);
    }
    .product-card:hover .card-image-wrap img {
        transform: scale(1.03);
    }

    .card-badges {
        position: absolute;
        top: 12px;
        right: 12px;
        display: flex;
        flex-direction: column;
        gap: 6px;
        z-index: 2;
    }
    .badge {
        padding: 4px 10px;
        border-radius: var(--radius-sm);
        font-size: 12px;
        font-weight: 800;
        color: #fff;
    }
    .badge-sale { background: var(--brand); box-shadow: 0 2px 8px rgba(178, 10, 27, 0.3); }
    .badge-stock { background: var(--success); box-shadow: 0 2px 8px rgba(22, 163, 74, 0.3); }

    .quick-view-icon {
        position: absolute;
        top: 12px;
        left: 12px;
        width: 32px;
        height: 32px;
        background: rgba(255,255,255,0.9);
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        color: var(--ink);
        opacity: 0;
        transform: translateY(-10px);
        transition: all var(--transition);
        box-shadow: var(--shadow-md);
        z-index: 2;
    }
    .product-card:hover .quick-view-icon { opacity: 1; transform: translateY(0); }

    .no-image {
        display: grid;
        place-items: center;
        height: 100%;
        color: var(--ink-muted);
        font-size: 13px;
    }

    .card-body {
        padding: 16px;
        display: flex;
        flex-direction: column;
        flex: 1;
    }

    .card-meta {
        display: flex;
        justify-content: space-between;
        align-items: center;
        font-size: 12px;
        margin-bottom: 8px;
    }
    .card-category { color: var(--ink-muted); font-weight: 600; }
    .card-sku { color: var(--ink-muted); font-family: monospace; }

    .card-title {
        font-weight: 800;
        font-size: 14px;
        line-height: 1.5;
        min-height: 42px;
        display: -webkit-box;
        -webkit-line-clamp: 2;
        -webkit-box-orient: vertical;
        overflow: hidden;
        margin-bottom: 8px;
    }
    .card-title a { color: var(--ink); }
    .card-title a:hover { color: var(--brand); }

    .card-rating {
        display: flex;
        align-items: center;
        gap: 6px;
        margin-bottom: 12px;
        font-size: 14px;
    }
    .stars { letter-spacing: 2px; }
    .reviews-count { color: var(--ink-muted); font-size: 12px; font-weight: 600; }

    .card-price-wrap {
        display: flex;
        align-items: center;
        gap: 8px;
        margin-bottom: 16px;
        margin-top: auto; /* Push price and actions to bottom */
    }
    .current-price {
        font-weight: 900;
        font-size: 18px;
        color: var(--brand);
    }
    .old-price {
        font-size: 13px;
        color: var(--ink-muted);
        text-decoration: line-through;
    }

    .card-actions {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 8px;
    }
    .btn-block { width: 100%; }
    .btn-whatsapp-action {
        color: #25d366;
        border-color: #25d366;
        padding: 8px 4px;
        font-size: 12px;
    }
    .btn-whatsapp-action:hover {
        background: rgba(37, 211, 102, 0.1);
    }
    
    @media (max-width: 480px) {
        .card-actions { grid-template-columns: 1fr; }
        .card-body { padding: 12px; }
        .card-meta { flex-direction: column; align-items: flex-start; gap: 4px; }
    }
</style>
