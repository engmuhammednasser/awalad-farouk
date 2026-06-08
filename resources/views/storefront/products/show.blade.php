@extends('storefront.layout')

@section('title', $product->meta_title ?: $product->name)
@section('meta_description', $product->meta_description ?: strip_tags($product->description))

@php
    $hasSale = $product->sale_price && $product->regular_price && $product->sale_price < $product->regular_price;
    $images = $product->images;
    $mainImage = $images->first();
    $mockRating = rand(40, 50) / 10;
    $mockReviewsCount = rand(5, 120);
@endphp

@section('content')
    <div class="wrap" style="padding-top: 24px;">
        <!-- Breadcrumbs -->
        <div class="breadcrumbs" style="margin-bottom: 24px; font-size: 13px; color: var(--ink-muted); display: flex; gap: 8px;">
            <a href="{{ url('/') }}" style="color: var(--ink-muted);">الرئيسية</a>
            <span style="color: var(--border);">›</span>
            @if($product->categories->isNotEmpty())
                <a href="{{ url('/category/' . $product->categories->first()->slug) }}" style="color: var(--ink-muted);">{{ $product->categories->first()->name }}</a>
                <span style="color: var(--border);">›</span>
            @endif
            <span style="font-weight: 700; color: var(--ink);">{{ $product->name }}</span>
        </div>

        <div class="product-layout">
            <!-- Right Column: Product Info -->
            <div class="product-info-col">
                <h1 class="product-title">{{ $product->name }}</h1>
                
                <div class="product-rating">
                    <div style="letter-spacing: 2px;">
                        @for($i=1; $i<=5; $i++)
                            <span style="color: {{ $i <= $mockRating ? 'var(--stars)' : 'var(--border)' }}">★</span>
                        @endfor
                    </div>
                    <span style="color: var(--ink-muted); font-size: 13px; font-weight: 600;">(بناءً على {{ $mockReviewsCount }} تقييم)</span>
                    <span style="color: var(--border);">|</span>
                    <span style="color: var(--ink-muted); font-size: 13px; font-family: monospace;">كود: {{ $product->sku ?: 'N/A' }}</span>
                </div>

                <div class="product-price-box">
                    @if ($product->price)
                        <div class="current-price">{{ number_format((float) $product->price, 2) }} <span style="font-size: 18px; font-weight: 700;">ج.م</span></div>
                        @if ($hasSale)
                            <div class="old-price">{{ number_format((float) $product->regular_price, 2) }} ج.م</div>
                        @endif
                    @endif
                </div>

                <div class="stock-status">
                    @if ($product->availableForSale())
                        <span class="status-dot available"></span> متوفر الآن
                    @else
                        <span class="status-dot out-of-stock"></span> نفد من المخزون
                    @endif
                </div>

                <ul class="benefits-list">
                    <li><span class="icon">🏎️</span> مناسب لمعظم السيارات</li>
                    <li><span class="icon">⭐</span> جودة عالية مضمونة</li>
                    <li><span class="icon">🚚</span> شحن سريع لجميع المحافظات</li>
                    <li><span class="icon">🎧</span> دعم فني قبل الشراء</li>
                </ul>

                @if ($product->availableForSale())
                    <div class="buy-actions">
                        <div class="quantity-selector">
                            <button type="button" onclick="updateQty(-1)">-</button>
                            <input type="number" id="qtyInput" value="1" min="1" max="{{ $product->stock_quantity ?: 10 }}">
                            <button type="button" onclick="updateQty(1)">+</button>
                        </div>
                        <button type="button" class="btn btn-primary btn-lg" style="flex: 1;" onclick="addToCartQty({{ $product->id }}, this)">
                            🛒 أضف للسلة
                        </button>
                    </div>
                @endif
                
                @php($whatsapp = \App\Models\StoreSetting::value('whatsapp_number'))
                @if($whatsapp)
                    <a href="https://wa.me/{{ preg_replace('/[^0-9]/', '', $whatsapp) }}?text={{ urlencode('استفسار عن منتج: ' . $product->name . ' - ' . url('/product/' . $product->slug)) }}" target="_blank" class="btn btn-outline btn-lg" style="width: 100%; border-color: #25d366; color: #25d366;">
                        💬 اطلب عبر واتساب
                    </a>
                @endif

                <div class="trust-box">
                    <div class="trust-item">
                        <div class="t-icon">🔒</div>
                        <div class="t-text">دفع آمن</div>
                    </div>
                    <div class="trust-item">
                        <div class="t-icon">🔄</div>
                        <div class="t-text">استبدال واسترجاع</div>
                    </div>
                    <div class="trust-item">
                        <div class="t-icon">🚚</div>
                        <div class="t-text">شحن للمحافظات</div>
                    </div>
                </div>
            </div>

            <!-- Left Column: Gallery -->
            <div class="product-gallery-col">
                <div class="main-image-wrap">
                    @if ($mainImage)
                        <img src="{{ asset($mainImage->path) }}" alt="{{ $mainImage->alt ?: $product->name }}" id="mainProductImg">
                    @else
                        <div style="height: 100%; display: grid; place-items: center; background: var(--bg-warm); color: var(--ink-muted);">لا توجد صورة</div>
                    @endif
                </div>
                
                @if ($images->count() > 1)
                    <div class="thumbnails-wrap">
                        @foreach ($images as $img)
                            <div class="thumb {{ $loop->first ? 'active' : '' }}" onclick="changeImage('{{ asset($img->path) }}', this)">
                                <img src="{{ asset($img->thumbnail_path ?: $img->path) }}" alt="{{ $img->alt }}">
                            </div>
                        @endforeach
                    </div>
                @endif
            </div>
        </div>

        <!-- TABS SECTION -->
        <div class="product-tabs-section">
            <div class="tabs-nav">
                <button class="tab-btn active" onclick="switchTab('desc')">الوصف</button>
                <button class="tab-btn" onclick="switchTab('specs')">المواصفات</button>
                <button class="tab-btn" onclick="switchTab('shipping')">الشحن والاسترجاع</button>
                <button class="tab-btn" onclick="switchTab('reviews')">التقييمات</button>
            </div>
            
            <div class="tab-content active" id="tab-desc">
                <div class="prose" style="font-size: 16px; line-height: 1.8; color: var(--ink-secondary);">
                    {!! $product->description ?: 'لا يوجد وصف متاح لهذا المنتج حالياً.' !!}
                </div>
            </div>

            <div class="tab-content" id="tab-specs">
                <table class="specs-table">
                    <tr>
                        <th>النوع</th>
                        <td>{{ $product->categories->first()?->name ?: 'عام' }}</td>
                    </tr>
                    <tr>
                        <th>الكود (SKU)</th>
                        <td>{{ $product->sku ?: 'غير محدد' }}</td>
                    </tr>
                    <tr>
                        <th>حالة التوفر</th>
                        <td>{{ $product->availableForSale() ? 'متوفر' : 'غير متوفر' }}</td>
                    </tr>
                    <tr>
                        <th>بلد المنشأ</th>
                        <td>غير محدد (يفضل الاستفسار)</td>
                    </tr>
                </table>
            </div>

            <div class="tab-content" id="tab-shipping">
                <div style="color: var(--ink-secondary); line-height: 1.8;">
                    <p style="margin-bottom: 16px;"><strong>سياسة الشحن:</strong> يتم شحن الطلبات داخل القاهرة خلال 24-48 ساعة. باقي المحافظات تستغرق من 3 إلى 5 أيام عمل.</p>
                    <p><strong>سياسة الاسترجاع:</strong> يمكنك استرجاع أو استبدال المنتج خلال 14 يوماً من تاريخ الاستلام بشرط أن يكون في حالته الأصلية وبغلافه الأصلي.</p>
                </div>
            </div>

            <div class="tab-content" id="tab-reviews">
                <p style="color: var(--ink-muted); text-align: center; padding: 40px 0;">لا توجد تقييمات مكتوبة حالياً. كن أول من يقيم هذا المنتج!</p>
            </div>
        </div>

        <!-- RECOMMENDED PRODUCTS -->
        <div style="margin-top: 64px;">
            <h2 class="section-title" style="margin-bottom: 24px;">منتجات قد تعجبك</h2>
            <div class="products-grid">
                @foreach (\App\Models\Product::inRandomOrder()->limit(4)->get() as $recProduct)
                    @include('storefront.partials.product-card', ['product' => $recProduct])
                @endforeach
            </div>
        </div>
    </div>

    <!-- Mobile Sticky Buy Bar -->
    <div class="mobile-buy-bar">
        <div class="m-price">
            <span style="font-weight: 900; color: var(--brand); font-size: 18px;">{{ number_format((float) $product->price, 2) }} ج.م</span>
        </div>
        <button class="btn btn-primary" style="padding: 12px 24px;" onclick="addToCartQty({{ $product->id }}, this)">أضف للسلة</button>
    </div>

    <style>
        .product-layout {
            display: grid;
            grid-template-columns: 1.2fr 1fr;
            gap: 48px;
            margin-bottom: 64px;
            background: #fff;
            border: 1px solid var(--border);
            border-radius: var(--radius);
            padding: 32px;
            box-shadow: var(--shadow-sm);
        }
        
        .product-info-col { display: flex; flex-direction: column; }
        .product-title { font-size: 28px; font-weight: 900; color: var(--ink); line-height: 1.4; margin-bottom: 16px; }
        
        .product-rating { display: flex; align-items: center; gap: 8px; margin-bottom: 24px; }
        
        .product-price-box { margin-bottom: 24px; padding: 16px; background: var(--bg-warm); border-radius: var(--radius-sm); border: 1px solid var(--border); }
        .current-price { font-size: 32px; font-weight: 900; color: var(--brand); line-height: 1; }
        .old-price { font-size: 16px; color: var(--ink-muted); text-decoration: line-through; margin-top: 4px; }
        
        .stock-status { margin-bottom: 24px; font-weight: 700; font-size: 15px; display: flex; align-items: center; gap: 8px; }
        .status-dot { width: 10px; height: 10px; border-radius: 50%; display: inline-block; }
        .status-dot.available { background: var(--success); box-shadow: 0 0 8px rgba(22, 163, 74, 0.4); }
        .status-dot.out-of-stock { background: var(--ink-muted); }
        
        .benefits-list { margin-bottom: 32px; display: grid; gap: 12px; }
        .benefits-list li { display: flex; align-items: center; gap: 12px; font-size: 15px; font-weight: 600; color: var(--ink-secondary); }
        .benefits-list .icon { font-size: 20px; background: var(--bg-warm); width: 32px; height: 32px; display: grid; place-items: center; border-radius: 8px; }
        
        .buy-actions { display: flex; gap: 16px; margin-bottom: 16px; }
        .quantity-selector { display: flex; align-items: center; background: #fff; border: 2px solid var(--border); border-radius: var(--radius-sm); overflow: hidden; height: 56px; }
        .quantity-selector button { width: 48px; height: 100%; background: var(--bg-warm); border: none; font-size: 20px; font-weight: 700; cursor: pointer; color: var(--ink); }
        .quantity-selector button:hover { background: var(--border); }
        .quantity-selector input { width: 60px; height: 100%; border: none; text-align: center; font-size: 18px; font-weight: 700; color: var(--ink); -moz-appearance: textfield; }
        .quantity-selector input::-webkit-outer-spin-button, .quantity-selector input::-webkit-inner-spin-button { -webkit-appearance: none; margin: 0; }
        
        .trust-box { margin-top: 32px; border-top: 1px solid var(--border); padding-top: 24px; display: grid; grid-template-columns: repeat(3, 1fr); gap: 16px; text-align: center; }
        .trust-item { display: flex; flex-direction: column; align-items: center; gap: 8px; }
        .t-icon { font-size: 24px; }
        .t-text { font-size: 13px; font-weight: 700; color: var(--ink-secondary); }

        .product-gallery-col { order: -1; } /* Left side on desktop for RTL */
        .main-image-wrap { background: var(--bg-warm); border-radius: var(--radius); overflow: hidden; aspect-ratio: 1/1; border: 1px solid var(--border); margin-bottom: 16px; }
        .main-image-wrap img { width: 100%; height: 100%; object-fit: contain; padding: 24px; transition: transform 0.3s; cursor: zoom-in; }
        .main-image-wrap img:hover { transform: scale(1.1); }
        
        .thumbnails-wrap { display: flex; gap: 12px; overflow-x: auto; padding-bottom: 8px; scrollbar-width: thin; }
        .thumb { width: 80px; height: 80px; flex-shrink: 0; border: 2px solid transparent; border-radius: var(--radius-sm); overflow: hidden; cursor: pointer; background: var(--bg-warm); }
        .thumb img { width: 100%; height: 100%; object-fit: cover; }
        .thumb.active { border-color: var(--brand); box-shadow: 0 0 0 2px var(--brand-glow); }

        .product-tabs-section { background: #fff; border: 1px solid var(--border); border-radius: var(--radius); padding: 32px; box-shadow: var(--shadow-sm); }
        .tabs-nav { display: flex; gap: 8px; border-bottom: 2px solid var(--bg-warm); margin-bottom: 32px; overflow-x: auto; white-space: nowrap; scrollbar-width: none; }
        .tab-btn { background: none; border: none; padding: 12px 24px; font-size: 16px; font-weight: 700; color: var(--ink-muted); cursor: pointer; position: relative; }
        .tab-btn.active { color: var(--brand); }
        .tab-btn.active::after { content: ''; position: absolute; bottom: -2px; left: 0; right: 0; height: 3px; background: var(--brand); border-radius: 3px 3px 0 0; }
        .tab-content { display: none; }
        .tab-content.active { display: block; animation: fadeIn 0.3s ease; }
        
        .specs-table { width: 100%; border-collapse: collapse; }
        .specs-table th, .specs-table td { padding: 16px; border-bottom: 1px solid var(--border); text-align: right; }
        .specs-table th { width: 30%; background: var(--bg-warm); font-weight: 700; color: var(--ink); border-left: 1px solid var(--border); }
        .specs-table td { color: var(--ink-secondary); font-weight: 500; }

        .mobile-buy-bar { display: none; position: fixed; bottom: 60px; left: 0; right: 0; background: #fff; border-top: 1px solid var(--border); padding: 12px 16px; z-index: 800; box-shadow: 0 -4px 16px rgba(0,0,0,0.05); align-items: center; justify-content: space-between; }

        @media (max-width: 1024px) {
            .product-layout { grid-template-columns: 1fr; gap: 32px; }
            .product-gallery-col { order: 0; }
        }
        @media (max-width: 768px) {
            .product-layout { padding: 16px; border: none; box-shadow: none; background: transparent; }
            .product-gallery-col, .product-tabs-section { background: #fff; border: 1px solid var(--border); border-radius: var(--radius); padding: 16px; }
            .mobile-buy-bar { display: flex; }
        }
    </style>

    <script>
        function changeImage(src, el) {
            document.getElementById('mainProductImg').src = src;
            document.querySelectorAll('.thumb').forEach(t => t.classList.remove('active'));
            el.classList.add('active');
        }

        function updateQty(change) {
            const input = document.getElementById('qtyInput');
            let val = parseInt(input.value) + change;
            if (val < 1) val = 1;
            const max = parseInt(input.max) || 10;
            if (val > max) val = max;
            input.value = val;
        }

        function switchTab(tabId) {
            document.querySelectorAll('.tab-btn').forEach(btn => btn.classList.remove('active'));
            document.querySelectorAll('.tab-content').forEach(content => content.classList.remove('active'));
            
            event.target.classList.add('active');
            document.getElementById('tab-' + tabId).classList.add('active');
        }

        function addToCartQty(productId, btn) {
            const qty = document.getElementById('qtyInput') ? parseInt(document.getElementById('qtyInput').value) : 1;
            const csrfToken = document.querySelector('meta[name="csrf-token"]').content;
            const originalHtml = btn.innerHTML;
            btn.disabled = true;
            btn.innerHTML = '⏳ جاري الإضافة...';

            fetch('{{ url("/cart/add") }}', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': csrfToken,
                },
                body: JSON.stringify({ product_id: productId, quantity: qty }),
            })
            .then(r => r.json())
            .then(data => {
                if (data.success) {
                    btn.innerHTML = '✓ تمت الإضافة';
                    btn.style.background = 'var(--success)';
                    
                    document.querySelectorAll('.cart-badge, .mobile-bottom-nav span[style*="top: -5px"]').forEach(el => {
                        el.textContent = data.cart_count;
                        el.style.display = 'flex';
                    });

                    setTimeout(() => {
                        btn.innerHTML = originalHtml;
                        btn.style.background = '';
                        btn.disabled = false;
                    }, 2000);
                } else {
                    btn.innerHTML = data.message || 'خطأ';
                    setTimeout(() => { btn.innerHTML = originalHtml; btn.disabled = false; }, 2000);
                }
            })
            .catch(() => {
                btn.innerHTML = originalHtml;
                btn.disabled = false;
            });
        }
    </script>
@endsection
