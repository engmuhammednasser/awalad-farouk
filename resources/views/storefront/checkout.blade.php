@extends('storefront.layout')

@section('title', 'إتمام الطلب')

@section('content')
    <section class="checkout-section">
        <div class="wrap">
            <div class="checkout-header" style="text-align: center; margin-bottom: 40px;">
                <h1 style="font-size: 32px; font-weight: 900; color: var(--ink); margin-bottom: 8px;">إتمام الطلب الدفع</h1>
                <p style="color: var(--ink-muted);">يرجى إدخال بياناتك بشكل صحيح لضمان سرعة التوصيل.</p>
            </div>

            <form action="{{ url('/checkout') }}" method="POST" id="checkoutForm">
                @csrf
                <div class="checkout-layout">
                    
                    <!-- Right Column: Customer Details -->
                    <div class="checkout-details">
                        <div class="checkout-card">
                            <h2 class="card-heading">بيانات الشحن والتوصيل</h2>
                            
                            @if ($errors->any())
                                <div style="background: rgba(178, 10, 27, 0.1); border: 1px solid var(--brand); color: var(--brand); padding: 16px; border-radius: var(--radius-sm); margin-bottom: 24px;">
                                    <ul style="list-style: none; padding: 0;">
                                        @foreach ($errors->all() as $error)
                                            <li>- {{ $error }}</li>
                                        @endforeach
                                    </ul>
                                </div>
                            @endif

                            <div class="form-grid">
                                <div class="form-group full-width">
                                    <label class="form-label">الاسم بالكامل <span style="color: var(--brand);">*</span></label>
                                    <input type="text" name="customer_name" class="form-input" value="{{ old('customer_name') }}" required placeholder="اكتب اسمك الثلاثي">
                                </div>

                                <div class="form-group full-width">
                                    <label class="form-label">رقم الهاتف <span style="color: var(--brand);">*</span></label>
                                    <input type="tel" name="customer_phone" class="form-input" value="{{ old('customer_phone') }}" required dir="ltr" placeholder="01xxxxxxxxx">
                                    <small style="color: var(--ink-muted); font-size: 12px; margin-top: 4px;">يرجى إدخال رقم هاتف متاح للتواصل عليه عند التسليم.</small>
                                </div>

                                <div class="form-group half-width">
                                    <label class="form-label">المحافظة <span style="color: var(--brand);">*</span></label>
                                    <select name="shipping_city" class="form-input" required id="citySelect" onchange="updateShipping()">
                                        <option value="">اختر المحافظة...</option>
                                        <option value="Cairo" @selected(old('shipping_city') == 'Cairo')>القاهرة</option>
                                        <option value="Giza" @selected(old('shipping_city') == 'Giza')>الجيزة</option>
                                        <option value="Alexandria" @selected(old('shipping_city') == 'Alexandria')>الإسكندرية</option>
                                        <option value="Other" @selected(old('shipping_city') == 'Other')>محافظات أخرى</option>
                                    </select>
                                </div>

                                <div class="form-group half-width">
                                    <label class="form-label">المدينة / المنطقة <span style="color: var(--brand);">*</span></label>
                                    <input type="text" name="area" class="form-input" required placeholder="مثال: مدينة نصر، المعادي...">
                                </div>

                                <div class="form-group full-width">
                                    <label class="form-label">العنوان التفصيلي <span style="color: var(--brand);">*</span></label>
                                    <input type="text" name="shipping_address" class="form-input" value="{{ old('shipping_address') }}" required placeholder="اسم الشارع، رقم العمارة، رقم الشقة...">
                                </div>

                                <div class="form-group full-width">
                                    <label class="form-label">ملاحظات الطلب (اختياري)</label>
                                    <textarea name="notes" class="form-input" rows="3" placeholder="أي ملاحظات خاصة بالتوصيل (مثال: يرجى التوصيل بعد الساعة 5 مساءً)">{{ old('notes') }}</textarea>
                                </div>
                            </div>
                        </div>

                        <div class="checkout-card" style="margin-top: 32px;">
                            <h2 class="card-heading">طريقة الدفع</h2>
                            <div class="payment-methods">
                                <label class="payment-method-card active">
                                    <input type="radio" name="payment_method" value="cod" checked style="display: none;">
                                    <div class="pm-content">
                                        <div class="pm-icon">💵</div>
                                        <div>
                                            <div style="font-weight: 700; color: var(--ink);">الدفع عند الاستلام</div>
                                            <div style="font-size: 13px; color: var(--ink-muted);">ادفع نقداً عند استلام طلبك.</div>
                                        </div>
                                    </div>
                                    <div class="pm-check">✓</div>
                                </label>
                                <!-- Electronic payment placeholders -->
                                <label class="payment-method-card disabled">
                                    <input type="radio" name="payment_method" value="card" disabled style="display: none;">
                                    <div class="pm-content">
                                        <div class="pm-icon" style="filter: grayscale(1);">💳</div>
                                        <div>
                                            <div style="font-weight: 700; color: var(--ink-muted);">بطاقة ائتمان (قريباً)</div>
                                            <div style="font-size: 13px; color: var(--ink-muted);">الدفع بالفيزا أو الماستركارد.</div>
                                        </div>
                                    </div>
                                </label>
                            </div>
                        </div>
                    </div>

                    <!-- Left Column: Order Summary -->
                    <div class="checkout-summary">
                        <div class="checkout-card summary-card" style="position: sticky; top: 100px;">
                            <h2 class="card-heading">ملخص الطلب</h2>
                            
                            <div class="summary-items">
                                @foreach ($cartItems as $item)
                                    <div class="s-item">
                                        <div class="s-img">
                                            @if ($item['image'])
                                                <img src="{{ asset($item['image']) }}" alt="{{ $item['name'] }}">
                                            @else
                                                <span>صورة</span>
                                            @endif
                                            <span class="s-qty">{{ $item['quantity'] }}</span>
                                        </div>
                                        <div class="s-info">
                                            <div class="s-name">{{ $item['name'] }}</div>
                                            <div class="s-price">{{ number_format($item['price'], 2) }} ج.م</div>
                                        </div>
                                    </div>
                                @endforeach
                            </div>

                            <div class="summary-totals">
                                <div class="t-row">
                                    <span>المجموع الفرعي</span>
                                    <span>{{ number_format($subtotal, 2) }} ج.م</span>
                                </div>
                                <div class="t-row">
                                    <span>الشحن (<span id="shippingLabel">قيد الحساب...</span>)</span>
                                    <span id="shippingCost">0.00 ج.م</span>
                                </div>
                                <div class="t-row total">
                                    <span>الإجمالي</span>
                                    <span id="totalAmount">{{ number_format($subtotal, 2) }} ج.م</span>
                                </div>
                            </div>

                            <!-- Trust Messages -->
                            <div class="checkout-trust">
                                <div><span style="color: var(--success);">🔒</span> بياناتك محمية ومشفرة تماماً.</div>
                                <div><span style="color: var(--brand);">🎧</span> دعم فني متاح لخدمتك دائماً.</div>
                                <div><span style="color: var(--ink);">🔄</span> استبدال واسترجاع وفق السياسة.</div>
                            </div>

                            <button type="submit" class="btn btn-primary btn-lg btn-confirm-order" style="width: 100%;">
                                تأكيد الطلب
                            </button>
                        </div>
                    </div>
                </div>
            </form>
        </div>
    </section>

    <style>
        .checkout-section { padding: 40px 0 80px; }
        .checkout-layout {
            display: grid;
            grid-template-columns: 1.5fr 1fr;
            gap: 40px;
            align-items: start;
        }

        .checkout-card {
            background: #fff;
            border: 1px solid var(--border);
            border-radius: var(--radius);
            padding: 32px;
            box-shadow: var(--shadow-sm);
        }
        .card-heading { font-size: 20px; font-weight: 800; color: var(--ink); margin-bottom: 24px; padding-bottom: 16px; border-bottom: 1px solid var(--border); }

        .form-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 20px; }
        .full-width { grid-column: 1 / -1; }
        
        .form-group { display: flex; flex-direction: column; }
        .form-label { font-size: 14px; font-weight: 700; color: var(--ink); margin-bottom: 8px; }
        .form-input {
            padding: 14px 16px;
            border: 1.5px solid var(--border);
            border-radius: var(--radius-sm);
            background: var(--bg-warm);
            font-size: 15px;
            color: var(--ink);
            transition: all var(--transition);
        }
        .form-input:focus { border-color: var(--brand); background: #fff; box-shadow: 0 0 0 3px var(--brand-glow); }

        .payment-methods { display: grid; gap: 16px; }
        .payment-method-card {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 20px;
            border: 2px solid var(--border);
            border-radius: var(--radius-sm);
            cursor: pointer;
            transition: all var(--transition);
        }
        .payment-method-card.active { border-color: var(--brand); background: var(--brand-glow); }
        .payment-method-card.disabled { cursor: not-allowed; opacity: 0.6; }
        .pm-content { display: flex; align-items: center; gap: 16px; }
        .pm-icon { font-size: 32px; line-height: 1; }
        .pm-check { display: none; width: 24px; height: 24px; background: var(--brand); color: #fff; border-radius: 50%; font-size: 12px; font-weight: bold; align-items: center; justify-content: center; }
        .payment-method-card.active .pm-check { display: flex; }

        .summary-items { max-height: 300px; overflow-y: auto; margin-bottom: 24px; padding-right: 8px; scrollbar-width: thin; }
        .s-item { display: flex; align-items: center; gap: 16px; margin-bottom: 16px; }
        .s-img { position: relative; width: 64px; height: 64px; border: 1px solid var(--border); border-radius: var(--radius-sm); background: var(--bg-warm); display: grid; place-items: center; font-size: 10px; color: var(--ink-muted); }
        .s-img img { width: 100%; height: 100%; object-fit: contain; border-radius: var(--radius-sm); }
        .s-qty { position: absolute; top: -8px; right: -8px; width: 20px; height: 20px; background: var(--ink); color: #fff; font-size: 11px; font-weight: 700; border-radius: 50%; display: flex; align-items: center; justify-content: center; }
        .s-info { flex: 1; }
        .s-name { font-weight: 700; font-size: 14px; color: var(--ink); line-height: 1.4; margin-bottom: 4px; }
        .s-price { font-weight: 700; color: var(--brand); font-size: 14px; }

        .summary-totals { border-top: 1px solid var(--border); padding-top: 24px; margin-bottom: 24px; }
        .t-row { display: flex; justify-content: space-between; margin-bottom: 12px; font-size: 15px; color: var(--ink-secondary); }
        .t-row.total { font-size: 24px; font-weight: 900; color: var(--ink); margin-top: 16px; padding-top: 16px; border-top: 1px dashed var(--border); }
        .t-row.total span:last-child { color: var(--brand); }

        .checkout-trust { background: var(--bg-warm); border-radius: var(--radius-sm); padding: 16px; font-size: 13px; font-weight: 600; color: var(--ink-secondary); margin-bottom: 24px; }
        .checkout-trust div { margin-bottom: 8px; display: flex; align-items: center; gap: 8px; }
        .checkout-trust div:last-child { margin-bottom: 0; }

        @media (max-width: 1024px) {
            .checkout-layout { grid-template-columns: 1fr; }
            .checkout-summary { order: -1; } /* Summary on top for mobile */
            .btn-confirm-order {
                position: fixed;
                bottom: 0;
                left: 0;
                right: 0;
                border-radius: 0;
                padding: 20px;
                font-size: 18px;
                z-index: 900;
                box-shadow: 0 -4px 16px rgba(178, 10, 27, 0.2);
            }
        }
        @media (max-width: 768px) {
            .form-grid { grid-template-columns: 1fr; }
            .checkout-card { padding: 20px; }
        }
    </style>

    <script>
        const subtotal = {{ $subtotal }};
        const shippingRates = {
            'Cairo': 50,
            'Giza': 50,
            'Alexandria': 80,
            'Other': 100
        };

        function updateShipping() {
            const city = document.getElementById('citySelect').value;
            const cost = shippingRates[city] || 0;
            const label = city ? 'محدد' : 'اختر المحافظة';
            
            document.getElementById('shippingCost').textContent = cost.toFixed(2) + ' ج.م';
            document.getElementById('shippingLabel').textContent = label;
            document.getElementById('totalAmount').textContent = (subtotal + cost).toFixed(2) + ' ج.م';
        }
    </script>
@endsection
