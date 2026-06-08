@extends('storefront.layout')

@section('title', 'الرئيسية')
@section('meta_description', 'أولاد فاروق - تسوق أفضل كماليات السيارات والموتوسيكلات بأسعار تنافسية وشحن سريع لجميع المحافظات')

@section('content')

    <!-- HERO SECTION -->
    <section class="hero-section">
        <div class="hero-bg-shapes">
            <div class="shape shape-1"></div>
            <div class="shape shape-2"></div>
            <div class="shape shape-3"></div>
        </div>
        <div class="wrap hero-wrap">
            <div class="hero-content">
                <h1 class="hero-title">كل كماليات سيارتك في مكان واحد</h1>
                <p class="hero-subtitle">اكتشف أكثر من 2000 منتج للسيارات والموتوسيكلات — شحن سريع، دعم فني، ودفع آمن.</p>
                
                <form class="hero-search" action="{{ url('/search') }}" method="GET">
                    <input type="text" name="q" placeholder="ابحث باسم المنتج أو نوع العربية..." required>
                    <button type="submit">بحث</button>
                </form>

                <div class="hero-ctas">
                    <a href="{{ url('/categories') }}" class="btn btn-primary btn-lg">تسوق الآن</a>
                    @php($whatsapp = \App\Models\StoreSetting::value('whatsapp_number'))
                    @if($whatsapp)
                        <a href="https://wa.me/{{ preg_replace('/[^0-9]/', '', $whatsapp) }}" target="_blank" class="btn btn-outline btn-lg">اطلب عبر واتساب</a>
                    @endif
                </div>

                <div class="hero-trust">
                    <div class="trust-badge"><span>⭐</span> خبرة 30 عام</div>
                    <div class="trust-badge"><span>🚚</span> شحن سريع</div>
                    <div class="trust-badge"><span>🔒</span> دفع آمن</div>
                    <div class="trust-badge"><span>🎧</span> دعم فني</div>
                </div>
            </div>
            
            <div class="hero-visual">
                <div class="collage-container">
                    <!-- Placeholder for Product Collage -->
                    <div style="width: 100%; height: 400px; background: rgba(255,255,255,0.8); border: 2px dashed var(--border); border-radius: var(--radius); display: grid; place-items: center; text-align: center; color: var(--ink-muted);">
                        صورة مجمعة للمنتجات<br>(كماليات سيارات، ليد، سماعات، خوذ، ريموت)
                    </div>
                    
                    <!-- Floating Chips -->
                    <div class="floating-chip chip-1">صوتيات</div>
                    <div class="floating-chip chip-2">إضاءة</div>
                    <div class="floating-chip chip-3">إنذار وسنتر</div>
                    <div class="floating-chip chip-4">موتوسيكلات</div>
                    <div class="floating-chip chip-5">إكسسوارات داخلية</div>
                </div>
            </div>
        </div>
    </section>

    <!-- SHOP BY CATEGORY -->
    <section class="section" style="background: #ffffff; position: relative;">
        <div class="wrap">
            <div class="section-header" style="text-align: center; flex-direction: column; align-items: center; margin-bottom: 48px;">
                <h2 class="section-title">تسوق حسب القسم</h2>
                <p class="section-subtitle">اختار القسم المناسب وابدأ في تصفح المنتجات بسهولة</p>
            </div>
            
            <div class="category-grid">
                <!-- 1. Car Audio -->
                <a href="{{ url('/category/car-audio') }}" class="cat-card">
                    <div class="cat-icon">🔊</div>
                    <div class="cat-info">
                        <h3>صوتيات وشاشات</h3>
                        <p>كاسيت، سماعات، صب، جي إم وشاشات</p>
                    </div>
                    <div class="cat-arrow">←</div>
                </a>
                <!-- 2. Lighting -->
                <a href="{{ url('/category/lighting') }}" class="cat-card">
                    <div class="cat-icon">💡</div>
                    <div class="cat-info">
                        <h3>إضاءة ولمبات</h3>
                        <p>ليد، فوانيس، لمبات داخلية وخارجية</p>
                    </div>
                    <div class="cat-arrow">←</div>
                </a>
                <!-- 3. Security -->
                <a href="{{ url('/category/alarms') }}" class="cat-card">
                    <div class="cat-icon">🔑</div>
                    <div class="cat-info">
                        <h3>إنذار وسنتر</h3>
                        <p>أجهزة أمان، ريموت، وحدة رفع وسنتر</p>
                    </div>
                    <div class="cat-arrow">←</div>
                </a>
                <!-- 4. Interior -->
                <a href="{{ url('/category/interior-accessories') }}" class="cat-card">
                    <div class="cat-icon">🏎️</div>
                    <div class="cat-info">
                        <h3>إكسسوارات داخلية</h3>
                        <p>دواسات، جراب طارة، منظمات ومساند</p>
                    </div>
                    <div class="cat-arrow">←</div>
                </a>
                <!-- 5. Motorcycles -->
                <a href="{{ url('/category/motorcycles') }}" class="cat-card">
                    <div class="cat-icon">🏍️</div>
                    <div class="cat-info">
                        <h3>موتوسيكلات</h3>
                        <p>خوذ، بوكس، إكسسوارات وسماعات</p>
                    </div>
                    <div class="cat-arrow">←</div>
                </a>
                <!-- 6. Car Care -->
                <a href="{{ url('/category/car-care') }}" class="cat-card">
                    <div class="cat-icon">✨</div>
                    <div class="cat-info">
                        <h3>عناية وتنظيف</h3>
                        <p>منظفات، فوط، معطرات ومنتجات حماية</p>
                    </div>
                    <div class="cat-arrow">←</div>
                </a>
                <!-- 7. Exterior -->
                <a href="{{ url('/category/exterior-accessories') }}" class="cat-card">
                    <div class="cat-icon">🚙</div>
                    <div class="cat-info">
                        <h3>كماليات خارجية</h3>
                        <p>أغطية، ملصقات، حمايات وإكسسوارات</p>
                    </div>
                    <div class="cat-arrow">←</div>
                </a>
                <!-- 8. Offers -->
                <a href="{{ url('/search?sale=1') }}" class="cat-card" style="border-color: var(--brand); background: var(--brand-glow);">
                    <div class="cat-icon">🎁</div>
                    <div class="cat-info">
                        <h3>عروض وخصومات</h3>
                        <p>أفضل المنتجات بسعر أقل</p>
                    </div>
                    <div class="cat-arrow" style="color: var(--brand);">←</div>
                </a>
            </div>
        </div>
    </section>

    <!-- WHY CHOOSE US -->
    <section class="section" style="background: var(--bg-warm);">
        <div class="wrap">
            <div class="section-header" style="text-align: center; flex-direction: column; align-items: center; margin-bottom: 48px;">
                <h2 class="section-title">لماذا تختار أولاد فاروق؟</h2>
                <p class="section-subtitle" style="max-width: 600px; margin: 0 auto;">خبرة طويلة في كماليات السيارات، منتجات متنوعة، ودعم يساعدك تختار المنتج المناسب.</p>
            </div>
            
            <div class="features-grid">
                <div class="feature-card">
                    <div class="feature-icon">⭐</div>
                    <h3>خبرة 30 عام</h3>
                    <p>خبرة في بيع كماليات السيارات وخدمة العملاء.</p>
                </div>
                <div class="feature-card">
                    <div class="feature-icon">📦</div>
                    <h3>شحن سريع</h3>
                    <p>توصيل للطلبات داخل القاهرة والمحافظات.</p>
                </div>
                <div class="feature-card">
                    <div class="feature-icon">🎧</div>
                    <h3>دعم قبل الشراء</h3>
                    <p>ساعدنا تعرف المنتج المناسب لسيارتك.</p>
                </div>
                <div class="feature-card">
                    <div class="feature-icon">🛡️</div>
                    <h3>دفع آمن</h3>
                    <p>طرق دفع مرنة وتجربة شراء موثوقة.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- ON SALE PRODUCTS -->
    @if ($onSaleProducts->isNotEmpty())
        <section class="section" style="background: #ffffff; border-top: 1px solid var(--border);">
            <div class="wrap">
                <div class="section-header">
                    <div>
                        <h2 class="section-title" style="color: var(--brand);">عروض وخصومات 🔥</h2>
                        <p class="section-subtitle">أفضل المنتجات بأسعار تنافسية لا تفوتها.</p>
                    </div>
                    <a href="{{ url('/search?sale=1') }}" class="section-link">كل العروض ←</a>
                </div>
                <div class="products-grid">
                    @foreach ($onSaleProducts as $product)
                        @include('storefront.partials.product-card', ['product' => $product])
                    @endforeach
                </div>
            </div>
        </section>
    @endif

    <!-- LATEST PRODUCTS -->
    <section class="section" style="background: var(--bg-warm);">
        <div class="wrap">
            <div class="section-header">
                <div>
                    <h2 class="section-title">وصل حديثاً</h2>
                    <p class="section-subtitle">اكتشف أحدث كماليات السيارات المضافة للمتجر.</p>
                </div>
                <a href="{{ url('/search?sort=newest') }}" class="section-link">تصفح كل المنتجات ←</a>
            </div>
            <div class="products-grid">
                @foreach ($latestProducts as $product)
                    @include('storefront.partials.product-card', ['product' => $product])
                @endforeach
            </div>
        </div>
    </section>

    <!-- GOOGLE REVIEWS (MOCK) -->
    <section class="section" style="background: linear-gradient(180deg, #ffffff 0%, var(--bg-warm) 100%);">
        <div class="wrap">
            <div class="section-header" style="text-align: center; flex-direction: column; align-items: center; margin-bottom: 48px;">
                <h2 class="section-title">آراء عملائنا</h2>
                <p class="section-subtitle">ثقة العملاء هي أكبر دليل على جودة منتجاتنا وخدمتنا.</p>
            </div>
            
            <div class="reviews-layout">
                <div class="reviews-summary">
                    <div class="rating-number">4.8</div>
                    <div class="rating-stars">★★★★★</div>
                    <p style="font-weight: 700; margin-bottom: 4px;">بناءً على تقييمات العملاء</p>
                    <p style="font-size: 13px; color: var(--ink-muted);">تقييمات حقيقية من مشتريات مؤكدة</p>
                    <a href="#" class="btn btn-outline" style="margin-top: 24px;">قيّم تجربتك معنا</a>
                </div>
                
                <div class="reviews-grid">
                    <div class="review-card">
                        <div class="reviewer">
                            <div class="avatar">أ.م</div>
                            <div>
                                <strong>أحمد محمود</strong>
                                <div style="color: var(--stars); font-size: 12px;">★★★★★</div>
                            </div>
                        </div>
                        <p class="review-text">"خدمة ممتازة والمنتج وصل بسرعة. أنصح بالتعامل معاهم."</p>
                        <div class="review-date">منذ أسبوعين</div>
                    </div>
                    <div class="review-card">
                        <div class="reviewer">
                            <div class="avatar">م.ع</div>
                            <div>
                                <strong>محمد علي</strong>
                                <div style="color: var(--stars); font-size: 12px;">★★★★★</div>
                            </div>
                        </div>
                        <p class="review-text">"أسعار كويسة وتعامل محترم جداً، والليدات إضاءتها قوية."</p>
                        <div class="review-date">منذ شهر</div>
                    </div>
                    <div class="review-card">
                        <div class="reviewer">
                            <div class="avatar">س.ح</div>
                            <div>
                                <strong>سيد حسن</strong>
                                <div style="color: var(--stars); font-size: 12px;">★★★★☆</div>
                            </div>
                        </div>
                        <p class="review-text">"لقيت القطعة اللي كنت بدور عليها بسهولة، التغليف كان ممتاز."</p>
                        <div class="review-date">منذ شهرين</div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <style>
        /* Hero Section */
        .hero-section {
            padding: 80px 0;
            position: relative;
            overflow: hidden;
            background: var(--bg-warm);
        }
        .hero-bg-shapes {
            position: absolute;
            inset: 0;
            z-index: 0;
            overflow: hidden;
            pointer-events: none;
        }
        .shape {
            position: absolute;
            background: rgba(178, 10, 27, 0.03); /* Subtle Red */
            transform: rotate(-45deg);
        }
        .shape-1 { width: 400px; height: 100px; top: 10%; right: -50px; }
        .shape-2 { width: 600px; height: 150px; bottom: 20%; left: -100px; }
        .shape-3 { width: 200px; height: 80px; top: 50%; right: 30%; }

        .hero-wrap {
            position: relative;
            z-index: 1;
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 48px;
            align-items: center;
        }
        .hero-content { max-width: 600px; }
        .hero-title {
            font-size: 48px;
            font-weight: 900;
            line-height: 1.2;
            margin-bottom: 16px;
            color: var(--ink);
        }
        .hero-subtitle {
            font-size: 18px;
            color: var(--ink-muted);
            margin-bottom: 32px;
            font-weight: 500;
            line-height: 1.6;
        }

        .hero-search {
            position: relative;
            margin-bottom: 32px;
        }
        .hero-search input {
            width: 100%;
            height: 60px;
            padding: 0 120px 0 20px;
            border-radius: var(--radius-md);
            border: 2px solid var(--border);
            font-size: 16px;
            background: #fff;
            box-shadow: var(--shadow-sm);
            transition: all var(--transition);
        }
        .hero-search input:focus {
            border-color: var(--brand);
            box-shadow: 0 0 0 4px var(--brand-glow);
        }
        .hero-search button {
            position: absolute;
            right: 8px; /* RTL */
            top: 8px;
            bottom: 8px;
            padding: 0 32px;
            background: var(--brand);
            color: white;
            border: none;
            border-radius: var(--radius-sm);
            font-weight: 800;
            font-size: 16px;
            cursor: pointer;
            transition: background var(--transition);
        }
        .hero-search button:hover { background: var(--brand-hover); }

        .hero-ctas {
            display: flex;
            gap: 16px;
            margin-bottom: 40px;
            flex-wrap: wrap;
        }

        .hero-trust {
            display: flex;
            gap: 24px;
            flex-wrap: wrap;
        }
        .trust-badge {
            display: flex;
            align-items: center;
            gap: 8px;
            font-size: 14px;
            font-weight: 700;
            color: var(--ink);
        }
        .trust-badge span { color: var(--brand); font-size: 18px; }

        .hero-visual { position: relative; }
        .collage-container { position: relative; }
        .floating-chip {
            position: absolute;
            background: #fff;
            padding: 8px 16px;
            border-radius: 30px;
            font-size: 13px;
            font-weight: 700;
            box-shadow: var(--shadow-md);
            color: var(--ink);
            border: 1px solid var(--border);
        }
        .chip-1 { top: -20px; right: 20%; }
        .chip-2 { bottom: 40px; right: -20px; }
        .chip-3 { top: 40%; left: -30px; }
        .chip-4 { bottom: -20px; left: 20%; }
        .chip-5 { top: 20px; right: 80%; }

        /* Category Grid */
        .category-grid {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 24px;
        }
        .cat-card {
            background: #fff;
            border: 1px solid var(--border);
            border-radius: var(--radius);
            padding: 24px;
            display: flex;
            flex-direction: column;
            gap: 16px;
            transition: all var(--transition);
            box-shadow: var(--shadow-sm);
            position: relative;
        }
        .cat-card:hover {
            border-color: var(--brand);
            box-shadow: var(--shadow-md);
            transform: translateY(-4px);
        }
        .cat-icon {
            width: 48px;
            height: 48px;
            border-radius: 12px;
            background: var(--brand-glow);
            color: var(--brand);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 24px;
        }
        .cat-info h3 { font-size: 16px; font-weight: 800; margin-bottom: 4px; color: var(--ink); }
        .cat-info p { font-size: 13px; color: var(--ink-muted); line-height: 1.5; }
        .cat-arrow {
            position: absolute;
            bottom: 24px;
            left: 24px; /* RTL */
            color: var(--border);
            font-size: 20px;
            transition: color var(--transition);
        }
        .cat-card:hover .cat-arrow { color: var(--brand); transform: translateX(-4px); }

        /* Features Grid */
        .features-grid {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 24px;
        }
        .feature-card {
            background: #fff;
            border: 1px solid var(--border);
            border-radius: var(--radius);
            padding: 32px 24px;
            text-align: center;
            box-shadow: var(--shadow-sm);
        }
        .feature-icon {
            width: 64px;
            height: 64px;
            background: rgba(178, 10, 27, 0.05); /* Soft Red */
            color: var(--brand);
            border-radius: 16px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 32px;
            margin: 0 auto 20px;
        }
        .feature-card h3 { font-size: 18px; font-weight: 800; margin-bottom: 8px; color: var(--ink); }
        .feature-card p { font-size: 14px; color: var(--ink-muted); line-height: 1.6; }

        /* Reviews Layout */
        .reviews-layout {
            display: grid;
            grid-template-columns: 300px 1fr;
            gap: 48px;
            align-items: start;
        }
        .reviews-summary {
            background: #fff;
            border: 1px solid var(--border);
            border-radius: var(--radius);
            padding: 32px;
            text-align: center;
            box-shadow: var(--shadow-sm);
        }
        .rating-number { font-size: 64px; font-weight: 900; color: var(--ink); line-height: 1; margin-bottom: 8px; }
        .rating-stars { color: var(--stars); font-size: 24px; letter-spacing: 4px; margin-bottom: 16px; }
        
        .reviews-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 24px;
        }
        .review-card {
            background: #fff;
            border: 1px solid var(--border);
            border-radius: var(--radius);
            padding: 24px;
            box-shadow: var(--shadow-sm);
        }
        .reviewer { display: flex; align-items: center; gap: 12px; margin-bottom: 16px; }
        .avatar {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            background: var(--bg-warm);
            color: var(--brand);
            display: grid;
            place-items: center;
            font-weight: 800;
            font-size: 14px;
        }
        .review-text { font-size: 14px; color: var(--ink); line-height: 1.6; font-weight: 500; margin-bottom: 16px; }
        .review-date { font-size: 12px; color: var(--ink-muted); }

        /* Media Queries */
        @media (max-width: 1024px) {
            .category-grid { grid-template-columns: repeat(3, 1fr); }
            .features-grid { grid-template-columns: repeat(2, 1fr); }
            .reviews-layout { grid-template-columns: 1fr; }
            .reviews-summary { max-width: 400px; margin: 0 auto; }
        }
        @media (max-width: 768px) {
            .hero-wrap { grid-template-columns: 1fr; }
            .hero-visual { order: -1; margin-bottom: 32px; }
            .category-grid { grid-template-columns: repeat(2, 1fr); gap: 16px; }
            .reviews-grid { grid-template-columns: 1fr; }
            .hero-title { font-size: 32px; }
            .section { padding: 48px 0; }
        }
        @media (max-width: 480px) {
            .features-grid { grid-template-columns: 1fr; }
            .hero-search input { padding-right: 16px; padding-left: 90px; }
            .hero-search button { padding: 0 16px; }
            .floating-chip { display: none; }
        }
    </style>
@endsection
