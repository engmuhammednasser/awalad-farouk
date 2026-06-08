@extends('storefront.layout')

@section('title', 'من نحن')

@section('content')
    <!-- ABOUT HERO -->
    <section class="about-hero">
        <div class="wrap hero-layout">
            <div class="hero-text">
                <h1 class="page-title">أولاد فاروق — خبرة في كماليات السيارات منذ أكثر من 30 عام</h1>
                <p class="page-subtitle">نوفر مجموعة واسعة من كماليات السيارات والموتوسيكلات، مع دعم يساعدك تختار المنتج المناسب بسهولة وموثوقية عالية.</p>
                
                <div class="hero-actions">
                    <a href="{{ url('/categories') }}" class="btn btn-primary btn-lg">تسوق المنتجات</a>
                    <a href="{{ url('/contact') }}" class="btn btn-outline btn-lg">تواصل معنا</a>
                </div>
            </div>
            <div class="hero-image">
                <!-- Placeholder for branch/storefront image -->
                <div class="image-placeholder">
                    <div style="font-size: 64px; margin-bottom: 16px;">🏪</div>
                    صورة فرع أولاد فاروق<br>أو معرض المنتجات
                </div>
            </div>
        </div>
    </section>

    <!-- STATS SECTION -->
    <section class="section" style="background: var(--bg-card); border-top: 1px solid var(--border); border-bottom: 1px solid var(--border);">
        <div class="wrap">
            <div class="stats-grid">
                <div class="stat-card">
                    <div class="stat-number">+30</div>
                    <div class="stat-label">سنة خبرة</div>
                </div>
                <div class="stat-card">
                    <div class="stat-number">+2000</div>
                    <div class="stat-label">منتج متنوع</div>
                </div>
                <div class="stat-card">
                    <div class="stat-number">فروع</div>
                    <div class="stat-label">في قلب القاهرة</div>
                </div>
                <div class="stat-card">
                    <div class="stat-number">دعم فني</div>
                    <div class="stat-label">قبل وبعد الشراء</div>
                </div>
            </div>
        </div>
    </section>

    <!-- OUR STORY -->
    <section class="section" style="background: var(--bg-warm);">
        <div class="wrap story-layout">
            <div class="story-content">
                <h2 class="section-title">قصتنا</h2>
                <p class="story-text">بدأت رحلة "أولاد فاروق" منذ أكثر من ثلاثين عاماً بشغف وحب لكل ما يخص عالم السيارات. كنا وما زلنا نؤمن بأن السيارة ليست مجرد وسيلة نقل، بل هي جزء من هوية صاحبها.</p>
                <p class="story-text">على مدار السنوات، كبرنا لنصبح من أبرز الأسماء في سوق كماليات السيارات في القاهرة، مع فروعنا في العباسية والتوفيقية. نحرص دائماً على توفير أحدث وأفضل المنتجات من إضاءة، صوتيات، إنذار، وحتى إكسسوارات الموتوسيكلات.</p>
                <p class="story-text" style="font-weight: 700; color: var(--brand);">هدفنا الأول هو كسب ثقة العميل من خلال جودة المنتجات والمصداقية في التعامل.</p>
            </div>
            
            <!-- VALUES -->
            <div class="values-grid">
                <div class="value-card">
                    <div class="v-icon">⭐</div>
                    <h3>جودة المنتجات</h3>
                    <p>نختار المنتجات بدقة لضمان أعلى جودة لعملائنا.</p>
                </div>
                <div class="value-card">
                    <div class="v-icon">📦</div>
                    <h3>تنوع الاختيارات</h3>
                    <p>أكثر من 2000 صنف تحت سقف واحد.</p>
                </div>
                <div class="value-card">
                    <div class="v-icon">🤝</div>
                    <h3>خدمة موثوقة</h3>
                    <p>صدق وأمانة في البيع وخدمة ما بعد البيع.</p>
                </div>
                <div class="value-card">
                    <div class="v-icon">💰</div>
                    <h3>سعر مناسب</h3>
                    <p>نقدم أفضل قيمة مقابل السعر في السوق.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- BRANCHES SECTION -->
    <section class="section" style="background: var(--bg-card);">
        <div class="wrap">
            <div class="section-header" style="text-align: center; margin-bottom: 48px;">
                <h2 class="section-title">فروعنا</h2>
                <p class="section-subtitle">نسعد بزيارتكم في فروعنا لتجربة تسوق مميزة.</p>
            </div>
            
            <div class="branches-grid">
                <div class="branch-card">
                    <h3>فرع العباسية</h3>
                    <div class="b-info"><span class="icon">📍</span> شارع العباسية الرئيسي، بجوار ميدان عبده باشا</div>
                    <div class="b-info"><span class="icon">📞</span> 01001234567</div>
                    <div class="b-info"><span class="icon">🕒</span> 10 صباحاً - 10 مساءً</div>
                    <div class="b-actions">
                        <a href="#" class="btn btn-outline btn-sm">الاتجاهات (Map)</a>
                        <a href="tel:01001234567" class="btn btn-primary btn-sm">اتصل الآن</a>
                    </div>
                </div>

                <div class="branch-card">
                    <h3>فرع التوفيقية</h3>
                    <div class="b-info"><span class="icon">📍</span> سوق التوفيقية لكماليات السيارات، وسط البلد</div>
                    <div class="b-info"><span class="icon">📞</span> 01112345678</div>
                    <div class="b-info"><span class="icon">🕒</span> 9 صباحاً - 9 مساءً</div>
                    <div class="b-actions">
                        <a href="#" class="btn btn-outline btn-sm">الاتجاهات (Map)</a>
                        <a href="tel:01112345678" class="btn btn-primary btn-sm">اتصل الآن</a>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <style>
        .about-hero { padding: 80px 0; background: var(--bg-warm); }
        .hero-layout { display: grid; grid-template-columns: 1fr 1fr; gap: 48px; align-items: center; }
        .page-title { font-size: 40px; font-weight: 900; color: var(--ink); line-height: 1.3; margin-bottom: 24px; }
        .page-subtitle { font-size: 18px; color: var(--ink-muted); line-height: 1.6; margin-bottom: 32px; font-weight: 500; }
        .hero-actions { display: flex; gap: 16px; flex-wrap: wrap; }
        
        .image-placeholder { width: 100%; height: 400px; background: #fff; border: 2px dashed var(--border); border-radius: var(--radius); display: flex; flex-direction: column; align-items: center; justify-content: center; color: var(--ink-muted); text-align: center; font-weight: 700; box-shadow: var(--shadow-sm); }

        .stats-grid { display: grid; grid-template-columns: repeat(4, 1fr); gap: 24px; text-align: center; }
        .stat-card { padding: 32px; }
        .stat-number { font-size: 48px; font-weight: 900; color: var(--brand); line-height: 1; margin-bottom: 8px; }
        .stat-label { font-size: 16px; font-weight: 700; color: var(--ink-secondary); }

        .story-layout { display: grid; grid-template-columns: 1fr 1fr; gap: 64px; align-items: start; }
        .story-text { font-size: 16px; color: var(--ink-secondary); line-height: 1.8; margin-bottom: 16px; }
        
        .values-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 24px; }
        .value-card { background: #fff; padding: 24px; border-radius: var(--radius); border: 1px solid var(--border); box-shadow: var(--shadow-sm); }
        .v-icon { width: 48px; height: 48px; background: var(--brand-glow); color: var(--brand); border-radius: 12px; display: grid; place-items: center; font-size: 24px; margin-bottom: 16px; }
        .value-card h3 { font-size: 16px; font-weight: 800; color: var(--ink); margin-bottom: 8px; }
        .value-card p { font-size: 13px; color: var(--ink-muted); line-height: 1.6; }

        .branches-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 32px; max-width: 900px; margin: 0 auto; }
        .branch-card { background: #fff; border: 1px solid var(--border); border-radius: var(--radius); padding: 32px; box-shadow: var(--shadow-sm); }
        .branch-card h3 { font-size: 20px; font-weight: 800; color: var(--brand); margin-bottom: 24px; padding-bottom: 16px; border-bottom: 1px solid var(--border); }
        .b-info { display: flex; align-items: flex-start; gap: 12px; margin-bottom: 16px; font-size: 15px; color: var(--ink); font-weight: 600; }
        .b-info .icon { color: var(--ink-muted); font-size: 18px; }
        .b-actions { display: grid; grid-template-columns: 1fr 1fr; gap: 16px; margin-top: 32px; }

        @media (max-width: 1024px) {
            .hero-layout, .story-layout, .branches-grid { grid-template-columns: 1fr; gap: 40px; }
            .hero-text { text-align: center; }
            .hero-actions { justify-content: center; }
        }
        @media (max-width: 768px) {
            .stats-grid, .values-grid { grid-template-columns: 1fr 1fr; gap: 16px; }
            .page-title { font-size: 32px; }
            .stat-card { padding: 16px; }
            .stat-number { font-size: 36px; }
        }
        @media (max-width: 480px) {
            .stats-grid, .values-grid { grid-template-columns: 1fr; }
            .b-actions { grid-template-columns: 1fr; }
        }
    </style>
@endsection
