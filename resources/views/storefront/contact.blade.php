@extends('storefront.layout')

@section('title', 'تواصل معنا')

@section('content')
    <section class="contact-header">
        <div class="wrap">
            <div class="breadcrumbs" style="font-size: 13px; color: var(--ink-muted); margin-bottom: 24px; display: flex; gap: 8px;">
                <a href="{{ url('/') }}" style="color: var(--ink-muted);">الرئيسية</a>
                <span style="color: var(--border);">›</span>
                <span style="font-weight: 700; color: var(--ink);">اتصل بنا</span>
            </div>
            
            <h1 class="page-title">تواصل معنا</h1>
            <p class="page-subtitle">فريقنا جاهز لمساعدتك في اختيار المنتج المناسب لسيارتك والإجابة على كافة استفساراتك.</p>
        </div>
    </section>

    <section class="section" style="padding-top: 0; background: var(--bg-warm);">
        <div class="wrap contact-layout">
            
            <!-- Left Column: Form & Map -->
            <div class="contact-main">
                <div class="contact-card">
                    <h2 class="card-heading">أرسل لنا رسالة</h2>
                    <form action="#" method="POST" onsubmit="event.preventDefault(); alert('تم إرسال رسالتك بنجاح. سنتواصل معك قريباً.');">
                        <div class="form-grid">
                            <div class="form-group">
                                <label class="form-label">الاسم بالكامل</label>
                                <input type="text" class="form-input" required placeholder="اكتب اسمك">
                            </div>
                            <div class="form-group">
                                <label class="form-label">رقم الهاتف</label>
                                <input type="tel" class="form-input" required dir="ltr" placeholder="01xxxxxxxxx">
                            </div>
                            <div class="form-group full-width">
                                <label class="form-label">البريد الإلكتروني (اختياري)</label>
                                <input type="email" class="form-input" placeholder="email@example.com">
                            </div>
                            <div class="form-group full-width">
                                <label class="form-label">رسالتك</label>
                                <textarea class="form-input" rows="5" required placeholder="كيف يمكننا مساعدتك؟"></textarea>
                            </div>
                            <div class="form-group full-width">
                                <button type="submit" class="btn btn-primary btn-lg" style="width: 100%;">إرسال الرسالة</button>
                            </div>
                        </div>
                    </form>
                </div>

                <div class="map-placeholder">
                    <div style="font-size: 48px; margin-bottom: 16px;">🗺️</div>
                    <div style="font-size: 18px; font-weight: 800; color: var(--ink);">خريطة الفروع (Google Maps)</div>
                    <div style="font-size: 14px; margin-top: 8px;">العباسية - التوفيقية</div>
                </div>
            </div>

            <!-- Right Column: Contact Cards -->
            <div class="contact-sidebar">
                
                <div class="contact-info-card">
                    <div class="c-icon">👨‍💻</div>
                    <h3>خدمة العملاء</h3>
                    <div class="c-details">
                        @php($phone = \App\Models\StoreSetting::value('store_phone'))
                        @php($whatsapp = \App\Models\StoreSetting::value('whatsapp_number'))
                        
                        @if($phone) <div class="c-line"><span class="i">📞</span> <a href="tel:{{ $phone }}" dir="ltr">{{ $phone }}</a></div> @endif
                        @if($whatsapp) <div class="c-line"><span class="i" style="color: #25d366;">💬</span> <a href="https://wa.me/{{ preg_replace('/[^0-9]/', '', $whatsapp) }}" target="_blank">واتساب متاح</a></div> @endif
                        <div class="c-line"><span class="i">🕒</span> 9 صباحاً - 10 مساءً</div>
                    </div>
                </div>

                <div class="contact-info-card">
                    <div class="c-icon">🏪</div>
                    <h3>فرع العباسية</h3>
                    <div class="c-details">
                        <div class="c-line"><span class="i">📍</span> شارع العباسية الرئيسي</div>
                        <div class="c-line"><span class="i">📞</span> <a href="tel:01001234567" dir="ltr">0100 123 4567</a></div>
                    </div>
                    <div class="c-actions">
                        <a href="https://wa.me/201001234567" target="_blank" class="btn btn-outline btn-sm" style="border-color: #25d366; color: #25d366;">واتساب الفرع</a>
                        <a href="#" class="btn btn-outline btn-sm">الاتجاهات</a>
                    </div>
                </div>

                <div class="contact-info-card">
                    <div class="c-icon">🏪</div>
                    <h3>فرع التوفيقية</h3>
                    <div class="c-details">
                        <div class="c-line"><span class="i">📍</span> سوق التوفيقية لكماليات السيارات</div>
                        <div class="c-line"><span class="i">📞</span> <a href="tel:01112345678" dir="ltr">0111 234 5678</a></div>
                    </div>
                    <div class="c-actions">
                        <a href="https://wa.me/201112345678" target="_blank" class="btn btn-outline btn-sm" style="border-color: #25d366; color: #25d366;">واتساب الفرع</a>
                        <a href="#" class="btn btn-outline btn-sm">الاتجاهات</a>
                    </div>
                </div>

            </div>

        </div>
    </section>

    <!-- Mobile Sticky WhatsApp -->
    @if($whatsapp)
        <div class="mobile-sticky-contact">
            <a href="https://wa.me/{{ preg_replace('/[^0-9]/', '', $whatsapp) }}" target="_blank" class="btn btn-whatsapp-full">
                💬 تواصل معنا عبر واتساب الآن
            </a>
        </div>
    @endif

    <style>
        .contact-header { padding: 40px 0; background: var(--bg-warm); }
        .page-title { font-size: 36px; font-weight: 900; color: var(--ink); margin-bottom: 16px; line-height: 1.3; }
        .page-subtitle { font-size: 16px; color: var(--ink-muted); max-width: 600px; line-height: 1.6; }

        .contact-layout { display: grid; grid-template-columns: 1fr 380px; gap: 40px; align-items: start; }
        
        .contact-card { background: #fff; border: 1px solid var(--border); border-radius: var(--radius); padding: 40px; box-shadow: var(--shadow-sm); margin-bottom: 40px; }
        .card-heading { font-size: 24px; font-weight: 800; color: var(--ink); margin-bottom: 32px; padding-bottom: 16px; border-bottom: 1px solid var(--border); }
        
        .form-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 24px; }
        .full-width { grid-column: 1 / -1; }
        .form-group { display: flex; flex-direction: column; }
        .form-label { font-size: 14px; font-weight: 700; color: var(--ink); margin-bottom: 8px; }
        .form-input { padding: 14px 16px; border: 1.5px solid var(--border); border-radius: var(--radius-sm); background: var(--bg-warm); font-size: 15px; color: var(--ink); transition: all var(--transition); }
        .form-input:focus { border-color: var(--brand); background: #fff; box-shadow: 0 0 0 3px var(--brand-glow); }
        textarea.form-input { resize: vertical; }

        .map-placeholder { width: 100%; height: 300px; background: #e5e7eb; border-radius: var(--radius); border: 1px solid var(--border); display: flex; flex-direction: column; align-items: center; justify-content: center; color: var(--ink-muted); box-shadow: var(--shadow-sm); }

        .contact-sidebar { display: grid; gap: 24px; }
        .contact-info-card { background: #fff; border: 1px solid var(--border); border-radius: var(--radius); padding: 32px; box-shadow: var(--shadow-sm); text-align: center; }
        .c-icon { width: 64px; height: 64px; background: var(--brand-glow); color: var(--brand); border-radius: 16px; display: grid; place-items: center; font-size: 32px; margin: 0 auto 20px; }
        .contact-info-card h3 { font-size: 18px; font-weight: 800; color: var(--ink); margin-bottom: 24px; }
        
        .c-details { text-align: right; display: grid; gap: 16px; }
        .c-line { display: flex; align-items: center; gap: 12px; font-size: 15px; font-weight: 600; color: var(--ink-secondary); }
        .c-line .i { font-size: 18px; color: var(--ink-muted); width: 24px; text-align: center; }
        .c-line a:hover { color: var(--brand); }

        .c-actions { display: grid; grid-template-columns: 1fr 1fr; gap: 12px; margin-top: 24px; padding-top: 24px; border-top: 1px dashed var(--border); }

        .mobile-sticky-contact { display: none; position: fixed; bottom: 60px; left: 0; right: 0; background: #fff; border-top: 1px solid var(--border); padding: 12px 16px; z-index: 800; box-shadow: 0 -4px 16px rgba(0,0,0,0.05); }
        .btn-whatsapp-full { display: flex; align-items: center; justify-content: center; width: 100%; padding: 14px; background: #25d366; color: #fff; font-weight: 700; border-radius: var(--radius-sm); font-size: 16px; box-shadow: 0 4px 12px rgba(37, 211, 102, 0.3); }

        @media (max-width: 1024px) {
            .contact-layout { grid-template-columns: 1fr; }
            .contact-main { order: 1; }
            .contact-sidebar { order: 0; grid-template-columns: repeat(3, 1fr); }
        }
        @media (max-width: 768px) {
            .contact-sidebar { grid-template-columns: 1fr; }
            .form-grid { grid-template-columns: 1fr; }
            .contact-card { padding: 24px; }
            .mobile-sticky-contact { display: block; }
        }
    </style>
@endsection
