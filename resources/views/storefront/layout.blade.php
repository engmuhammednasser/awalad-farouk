<!doctype html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'أولاد فاروق لكماليات السيارات')</title>
    <meta name="description" content="@yield('meta_description', 'أولاد فاروق - تسوق أفضل كماليات السيارات والموتوسيكلات بأسعار تنافسية وشحن سريع لجميع المحافظات')">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;500;600;700;800;900&display=swap" rel="stylesheet">
    <style>
        :root {
            /* Brand Identity Colors */
            --brand: #b20a1b; /* Primary Red */
            --brand-hover: #910815;
            --brand-glow: rgba(178, 10, 27, 0.1);
            
            --bg-warm: #fbf7f1; /* Warm Background */
            --bg-card: #ffffff; /* White Cards */
            --bg-dark: #0f1115; /* Deep Black Background for Footer */
            
            --ink: #0f172a; /* Main Text */
            --ink-muted: #6b7280; /* Muted Text */
            
            --border: #eee4d8; /* Border */
            --border-hover: #d6ccbe;
            
            --success: #16a34a; /* Success Green */
            --stars: #fbbc04; /* Gold Stars */

            --radius: 16px;
            --radius-md: 12px;
            --radius-sm: 8px;
            
            --shadow-sm: 0 2px 4px rgba(15, 17, 21, 0.03);
            --shadow-md: 0 4px 12px rgba(15, 17, 21, 0.06);
            --shadow-lg: 0 10px 24px rgba(15, 17, 21, 0.08);
            
            --transition: 0.25s cubic-bezier(0.4, 0, 0.2, 1);
        }

        * { box-sizing: border-box; margin: 0; padding: 0; }
        html { scroll-behavior: smooth; }

        body {
            background: var(--bg-warm);
            color: var(--ink);
            font-family: 'Cairo', Tahoma, Arial, sans-serif;
            line-height: 1.6;
            -webkit-font-smoothing: antialiased;
        }

        a { color: inherit; text-decoration: none; transition: color var(--transition); }
        button, input, select, textarea { font: inherit; outline: none; }
        img { max-width: 100%; display: block; }
        ul { list-style: none; }

        .wrap {
            width: min(1280px, calc(100% - 32px));
            margin: 0 auto;
        }

        /* ========== HEADER ========== */
        .site-header {
            background: var(--bg-card);
            border-bottom: 1px solid var(--border);
            position: sticky;
            top: 0;
            z-index: 100;
            box-shadow: var(--shadow-sm);
        }

        /* Top Bar */
        .top-bar {
            background: var(--bg-warm);
            border-bottom: 1px solid var(--border);
            padding: 6px 0;
            font-size: 13px;
            font-weight: 600;
            color: var(--ink-muted);
            display: none;
        }
        @media (min-width: 768px) {
            .top-bar { display: block; }
        }
        .top-bar-inner {
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        .top-bar-left, .top-bar-right {
            display: flex;
            align-items: center;
            gap: 20px;
        }
        .top-bar a:hover { color: var(--brand); }
        .top-bar-item { display: flex; align-items: center; gap: 6px; }

        /* Main Header */
        .header-main {
            padding: 16px 0;
            display: flex;
            align-items: center;
            gap: 32px;
        }

        .logo img {
            height: 44px;
            width: auto;
            object-fit: contain;
        }

        .header-search {
            flex: 1;
            display: flex;
            position: relative;
        }
        .header-search input {
            width: 100%;
            height: 48px;
            padding: 0 20px 0 120px;
            border: 1.5px solid var(--border);
            border-radius: var(--radius-sm);
            background: var(--bg-warm);
            color: var(--ink);
            font-size: 15px;
            transition: all var(--transition);
        }
        .header-search input:focus {
            border-color: var(--brand);
            background: var(--bg-card);
            box-shadow: 0 0 0 3px var(--brand-glow);
        }
        .header-search button {
            position: absolute;
            left: 4px;
            top: 4px;
            bottom: 4px;
            background: var(--brand);
            color: white;
            border: none;
            padding: 0 24px;
            border-radius: 6px;
            font-weight: 700;
            font-size: 15px;
            cursor: pointer;
            transition: background var(--transition);
        }
        .header-search button:hover { background: var(--brand-hover); }

        .header-actions {
            display: flex;
            align-items: center;
            gap: 16px;
            flex-shrink: 0;
        }
        .action-btn {
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 4px;
            color: var(--ink-muted);
            font-size: 12px;
            font-weight: 600;
            cursor: pointer;
            position: relative;
        }
        .action-btn:hover { color: var(--brand); }
        .action-icon {
            font-size: 20px;
            line-height: 1;
        }
        .cart-badge {
            position: absolute;
            top: -4px;
            right: 4px;
            min-width: 18px;
            height: 18px;
            background: var(--brand);
            color: white;
            font-size: 11px;
            font-weight: 800;
            border-radius: 9px;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 0 4px;
            border: 2px solid var(--bg-card);
        }

        /* Navigation Menu */
        .header-nav-wrap {
            border-top: 1px solid var(--border);
            display: none;
        }
        @media (min-width: 1024px) {
            .header-nav-wrap { display: block; }
        }
        .header-nav {
            display: flex;
            align-items: center;
            gap: 32px;
            height: 54px;
        }
        .header-nav > a {
            font-size: 15px;
            font-weight: 700;
            color: var(--ink);
            display: flex;
            align-items: center;
            height: 100%;
            position: relative;
        }
        .header-nav > a:hover, .header-nav > a.active {
            color: var(--brand);
        }
        .header-nav > a.active::after {
            content: '';
            position: absolute;
            bottom: -1px;
            left: 0;
            right: 0;
            height: 3px;
            background: var(--brand);
            border-radius: 3px 3px 0 0;
        }

        /* Buttons */
        .btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            padding: 12px 24px;
            border-radius: var(--radius-sm);
            font-weight: 700;
            font-size: 15px;
            cursor: pointer;
            border: 1px solid transparent;
            transition: all var(--transition);
            text-align: center;
        }
        .btn-primary {
            background: var(--brand);
            color: white;
            box-shadow: 0 4px 12px rgba(178, 10, 27, 0.2);
        }
        .btn-primary:hover {
            background: var(--brand-hover);
            transform: translateY(-1px);
            box-shadow: 0 6px 16px rgba(178, 10, 27, 0.3);
        }
        .btn-outline {
            background: transparent;
            color: var(--brand);
            border-color: var(--brand);
        }
        .btn-outline:hover {
            background: var(--brand-glow);
        }
        .btn-lg { padding: 16px 32px; font-size: 16px; border-radius: var(--radius-md); }
        .btn-sm { padding: 8px 16px; font-size: 13px; }

        /* Mobile Bottom Nav */
        .mobile-bottom-nav {
            position: fixed;
            bottom: 0;
            left: 0;
            right: 0;
            background: var(--bg-card);
            border-top: 1px solid var(--border);
            display: flex;
            justify-content: space-around;
            padding: 10px 0 calc(10px + env(safe-area-inset-bottom));
            z-index: 900;
            box-shadow: 0 -4px 16px rgba(0,0,0,0.05);
        }
        @media (min-width: 768px) {
            .mobile-bottom-nav { display: none; }
        }
        .mobile-nav-item {
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 4px;
            color: var(--ink-muted);
            font-size: 11px;
            font-weight: 700;
        }
        .mobile-nav-item.active, .mobile-nav-item:hover { color: var(--brand); }
        .mobile-nav-icon { font-size: 22px; position: relative; }

        /* General Layout */
        main { min-height: 60vh; padding-bottom: 80px; }
        @media (min-width: 768px) { main { padding-bottom: 0; } }

        /* FOOTER */
        .site-footer {
            background: var(--bg-dark);
            color: #d1d5db;
            padding: 64px 0 24px;
            margin-top: 64px;
        }
        .footer-grid {
            display: grid;
            grid-template-columns: 2fr 1fr 1fr 1fr 1.5fr;
            gap: 40px;
            margin-bottom: 48px;
        }
        @media (max-width: 1024px) {
            .footer-grid { grid-template-columns: 1fr 1fr 1fr; }
        }
        @media (max-width: 768px) {
            .footer-grid { grid-template-columns: 1fr; gap: 32px; }
        }
        .footer-logo {
            background: #fff;
            padding: 12px;
            border-radius: var(--radius-sm);
            display: inline-block;
            margin-bottom: 16px;
        }
        .footer-heading {
            font-weight: 800;
            font-size: 16px;
            color: #fff;
            margin-bottom: 20px;
        }
        .footer-links li { margin-bottom: 12px; }
        .footer-links a {
            color: #9ca3af;
            font-size: 14px;
        }
        .footer-links a:hover { color: var(--brand); }
        
        .newsletter-input {
            width: 100%;
            padding: 12px 16px;
            background: rgba(255,255,255,0.05);
            border: 1px solid rgba(255,255,255,0.1);
            border-radius: var(--radius-sm);
            color: #fff;
            margin-bottom: 12px;
        }
        .newsletter-input:focus {
            border-color: var(--brand);
            background: rgba(255,255,255,0.1);
        }

        .footer-bottom {
            border-top: 1px solid rgba(255,255,255,0.1);
            padding-top: 24px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            font-size: 13px;
            color: #9ca3af;
        }
        @media (max-width: 768px) {
            .footer-bottom { flex-direction: column; gap: 16px; text-align: center; }
        }

        /* Utilities */
        .section { padding: 64px 0; }
        .section-title { font-size: 28px; font-weight: 900; color: var(--ink); margin-bottom: 8px; }
        .section-subtitle { font-size: 15px; color: var(--ink-muted); margin-bottom: 32px; }
    </style>
    @yield('head')
</head>
<body>
    <!-- Top Bar -->
    <div class="top-bar">
        <div class="wrap top-bar-inner">
            <div class="top-bar-right">
                <span class="top-bar-item">🚚 شحن سريع لجميع المحافظات</span>
                <span class="top-bar-item">🎧 دعم فني قبل الشراء</span>
            </div>
            <div class="top-bar-left">
                @php($phone = \App\Models\StoreSetting::value('store_phone'))
                @if($phone) <a href="tel:{{ $phone }}" class="top-bar-item" dir="ltr">📞 {{ $phone }}</a> @endif
                @php($whatsapp = \App\Models\StoreSetting::value('whatsapp_number'))
                @if($whatsapp) <a href="https://wa.me/{{ preg_replace('/[^0-9]/', '', $whatsapp) }}" target="_blank" class="top-bar-item" style="color: #25d366;">💬 واتساب</a> @endif
            </div>
        </div>
    </div>

    <!-- Header -->
    <header class="site-header">
        <div class="wrap header-main">
            <!-- Mobile Menu Toggle -->
            <button style="display: none; background: none; border: none; font-size: 24px; cursor: pointer; color: var(--ink);" id="mobileMenuBtn">☰</button>
            <style>@media(max-width:768px){ #mobileMenuBtn{display:block !important;} .header-search{display:none !important;} }</style>

            <a href="{{ url('/') }}" class="logo">
                <img src="{{ asset('images/logo.png') }}" alt="أولاد فاروق">
            </a>

            <form class="header-search" action="{{ url('/search') }}" method="GET">
                <input type="text" name="q" placeholder="ابحث باسم المنتج، نوع العربية، أو الكود..." value="{{ request('q') }}">
                <button type="submit">بحث</button>
            </form>

            <div class="header-actions">
                <a href="#" class="action-btn" style="display: none;">
                    <span class="action-icon">👤</span>
                    حسابي
                </a>
                <a href="{{ url('/cart') }}" class="action-btn">
                    <span class="action-icon">
                        🛒
                        @php($cartCount = app(\App\Services\CartService::class)->count())
                        <span class="cart-badge" id="cartBadge" style="{{ $cartCount ? '' : 'display:none;' }}">{{ $cartCount }}</span>
                    </span>
                    السلة
                </a>
            </div>
        </div>
        
        <div class="header-nav-wrap">
            <div class="wrap">
                <nav class="header-nav">
                    <a href="{{ url('/') }}" @class(['active' => request()->is('/')])>الرئيسية</a>
                    <a href="{{ url('/categories') }}" @class(['active' => request()->is('categories*')])>المتجر</a>
                    <a href="{{ url('/category/car-audio') }}">صوتيات وشاشات</a>
                    <a href="{{ url('/category/lighting') }}">إضاءة ولمبات</a>
                    <a href="{{ url('/category/alarms') }}">إنذار وسنتر</a>
                    <a href="{{ url('/category/motorcycles') }}">موتوسيكلات</a>
                    <a href="{{ url('/search') }}" style="color: var(--brand);">٪ العروض</a>
                    <a href="{{ url('/contact') }}">اتصل بنا</a>
                </nav>
            </div>
        </div>
    </header>

    @if (session('status'))
        <div class="wrap" style="padding-top: 24px;">
            <div style="padding: 16px 20px; border-radius: var(--radius-sm); font-size: 15px; font-weight: 700; background: var(--brand-glow); color: var(--brand); border: 1px solid rgba(178, 10, 27, 0.2); display: flex; align-items: center; gap: 12px;">
                <span>✓</span> {{ session('status') }}
            </div>
        </div>
    @endif

    <main>
        @yield('content')
    </main>

    <!-- Footer -->
    <footer class="site-footer">
        <div class="wrap">
            <div class="footer-grid">
                <!-- Brand -->
                <div>
                    <div class="footer-logo">
                        <img src="{{ asset('images/logo.png') }}" alt="أولاد فاروق" style="height: 36px; filter: grayscale(100%); opacity: 0.8;">
                    </div>
                    <p style="font-size: 14px; line-height: 1.8; margin-bottom: 20px;">
                        أولاد فاروق لكماليات السيارات — منتجات متنوعة، خبرة طويلة، ودعم يساعدك تختار الأفضل لسيارتك.
                    </p>
                </div>

                <!-- Links -->
                <div>
                    <h4 class="footer-heading">روابط مهمة</h4>
                    <ul class="footer-links">
                        <li><a href="{{ url('/') }}">الرئيسية</a></li>
                        <li><a href="{{ url('/categories') }}">المتجر</a></li>
                        <li><a href="{{ url('/about') }}">من نحن</a></li>
                        <li><a href="{{ url('/contact') }}">اتصل بنا</a></li>
                        <li><a href="{{ url('/search') }}">العروض</a></li>
                    </ul>
                </div>

                <!-- Customer Service -->
                <div>
                    <h4 class="footer-heading">خدمة العملاء</h4>
                    <ul class="footer-links">
                        <li><a href="#">سياسة الشحن</a></li>
                        <li><a href="#">الاستبدال والاسترجاع</a></li>
                        <li><a href="#">سياسة الخصوصية</a></li>
                        <li><a href="#">الشروط والأحكام</a></li>
                        <li><a href="#">الأسئلة الشائعة</a></li>
                    </ul>
                </div>

                <!-- Categories -->
                <div>
                    <h4 class="footer-heading">الأقسام</h4>
                    <ul class="footer-links">
                        <li><a href="{{ url('/category/car-audio') }}">صوتيات وشاشات</a></li>
                        <li><a href="{{ url('/category/lighting') }}">إضاءة ولمبات</a></li>
                        <li><a href="{{ url('/category/alarms') }}">إنذار وسنتر</a></li>
                        <li><a href="{{ url('/category/motorcycles') }}">موتوسيكلات</a></li>
                        <li><a href="{{ url('/category/interior-accessories') }}">إكسسوارات داخلية</a></li>
                    </ul>
                </div>

                <!-- Contact & Newsletter -->
                <div>
                    <h4 class="footer-heading">تواصل معنا</h4>
                    <ul class="footer-links" style="margin-bottom: 24px;">
                        @if($phone) <li><span style="color: #fff;">📞</span> <span dir="ltr">{{ $phone }}</span></li> @endif
                        @if($whatsapp) <li><span style="color: #fff;">💬</span> واتساب متاح</li> @endif
                        <li><span style="color: #fff;">📍</span> فروع العباسية والتوفيقية</li>
                    </ul>

                    <h4 class="footer-heading" style="margin-bottom: 12px;">اشترك لمعرفة أحدث العروض</h4>
                    <form onsubmit="event.preventDefault(); alert('تم الاشتراك بنجاح!');">
                        <input type="email" placeholder="اكتب بريدك الإلكتروني" class="newsletter-input" required>
                        <button type="submit" class="btn btn-primary" style="width: 100%;">اشتراك</button>
                    </form>
                </div>
            </div>

            <div class="footer-bottom">
                <div>© {{ date('Y') }} Awlad Farouk. جميع الحقوق محفوظة.</div>
                <div style="display: flex; gap: 12px; opacity: 0.5; font-size: 24px;">
                    💳 🏦 💵
                </div>
            </div>
        </div>
    </footer>

    <!-- Mobile Bottom Nav -->
    <nav class="mobile-bottom-nav">
        <a href="{{ url('/') }}" class="mobile-nav-item @if(request()->is('/')) active @endif">
            <span class="mobile-nav-icon">🏠</span>
            الرئيسية
        </a>
        <a href="{{ url('/categories') }}" class="mobile-nav-item @if(request()->is('categories*')) active @endif">
            <span class="mobile-nav-icon">📂</span>
            الأقسام
        </a>
        <a href="{{ url('/search') }}" class="mobile-nav-item @if(request()->is('search*')) active @endif">
            <span class="mobile-nav-icon">🔍</span>
            البحث
        </a>
        <a href="{{ url('/cart') }}" class="mobile-nav-item @if(request()->is('cart*')) active @endif" style="position: relative;">
            <span class="mobile-nav-icon">
                🛒
                @if($cartCount) <span style="position: absolute; top: -5px; right: -8px; background: var(--brand); color: white; width: 16px; height: 16px; border-radius: 50%; display: grid; place-items: center; font-size: 10px; font-weight: bold;">{{ $cartCount }}</span> @endif
            </span>
            السلة
        </a>
        @if($whatsapp)
            <a href="https://wa.me/{{ preg_replace('/[^0-9]/', '', $whatsapp) }}" target="_blank" class="mobile-nav-item">
                <span class="mobile-nav-icon" style="color: #25d366;">💬</span>
                واتساب
            </a>
        @endif
    </nav>

    <script>
        function addToCart(productId, btn) {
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
                body: JSON.stringify({ product_id: productId, quantity: 1 }),
            })
            .then(r => r.json())
            .then(data => {
                if (data.success) {
                    btn.innerHTML = '✓ تمت الإضافة';
                    btn.style.background = 'var(--success)';
                    btn.style.borderColor = 'var(--success)';
                    
                    // Update badges
                    document.querySelectorAll('.cart-badge, .mobile-bottom-nav span[style*="top: -5px"]').forEach(el => {
                        el.textContent = data.cart_count;
                        el.style.display = 'flex';
                    });

                    setTimeout(() => {
                        btn.innerHTML = originalHtml;
                        btn.style.background = '';
                        btn.style.borderColor = '';
                        btn.disabled = false;
                    }, 2000);
                } else {
                    btn.innerHTML = data.message || 'غير متاح';
                    setTimeout(() => { btn.innerHTML = originalHtml; btn.disabled = false; }, 2000);
                }
            })
            .catch(() => {
                btn.innerHTML = originalHtml;
                btn.disabled = false;
            });
        }
    </script>
    @yield('scripts')
</body>
</html>
