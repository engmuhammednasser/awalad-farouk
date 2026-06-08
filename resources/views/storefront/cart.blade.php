@extends('storefront.layout')

@section('title', 'سلة المشتريات')

@section('content')
    <div class="wrap" style="padding: 40px 0 80px;">
        <h1 style="font-size: 32px; font-weight: 900; margin-bottom: 32px; color: var(--ink);">🛒 سلة المشتريات</h1>

        @if (empty($cartItems))
            <div style="background: #fff; border: 1px solid var(--border); border-radius: var(--radius); padding: 64px 20px; text-align: center; box-shadow: var(--shadow-sm);">
                <div style="font-size: 64px; margin-bottom: 24px; opacity: 0.5;">🛒</div>
                <h2 style="font-size: 24px; font-weight: 800; color: var(--ink); margin-bottom: 16px;">سلتك فارغة حالياً</h2>
                <p style="color: var(--ink-muted); margin-bottom: 32px; font-size: 16px;">تصفح أقسام المتجر واكتشف أفضل كماليات السيارات.</p>
                <a href="{{ url('/categories') }}" class="btn btn-primary btn-lg">تصفح المنتجات</a>
            </div>
        @else
            <div class="cart-layout">
                <!-- Cart Items -->
                <div class="cart-items-wrap">
                    <div style="background: #fff; border: 1px solid var(--border); border-radius: var(--radius); overflow: hidden; box-shadow: var(--shadow-sm);">
                        @foreach ($cartItems as $productId => $item)
                            <div class="cart-item">
                                <a href="{{ url('/product/' . ($item['slug'] ?? '')) }}" class="ci-img">
                                    @if ($item['image'])
                                        <img src="{{ asset($item['image']) }}" alt="{{ $item['name'] }}">
                                    @else
                                        <span>صورة</span>
                                    @endif
                                </a>
                                
                                <div class="ci-details">
                                    <h3 class="ci-title"><a href="{{ url('/product/' . ($item['slug'] ?? '')) }}">{{ $item['name'] }}</a></h3>
                                    <div class="ci-price">{{ number_format($item['price'], 2) }} ج.م</div>
                                    <div style="color: var(--success); font-size: 12px; font-weight: 700; margin-top: 8px;">✓ متوفر</div>
                                </div>

                                <div class="ci-actions">
                                    <form action="{{ url('/cart/update') }}" method="POST" class="ci-qty-form">
                                        @csrf
                                        <input type="hidden" name="product_id" value="{{ $productId }}">
                                        <div class="qty-control">
                                            <button type="submit" name="quantity" value="{{ $item['quantity'] - 1 }}">-</button>
                                            <input type="number" value="{{ $item['quantity'] }}" readonly>
                                            <button type="submit" name="quantity" value="{{ $item['quantity'] + 1 }}">+</button>
                                        </div>
                                    </form>

                                    <form action="{{ url('/cart/remove') }}" method="POST">
                                        @csrf
                                        <input type="hidden" name="product_id" value="{{ $productId }}">
                                        <button type="submit" class="btn-remove">🗑️ إزالة</button>
                                    </form>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>

                <!-- Order Summary -->
                <div class="cart-summary-wrap">
                    <div class="summary-card" style="position: sticky; top: 100px;">
                        <h2 style="font-size: 20px; font-weight: 800; margin-bottom: 24px; padding-bottom: 16px; border-bottom: 1px solid var(--border);">ملخص الطلب</h2>
                        
                        <div class="s-row">
                            <span>المجموع الفرعي ({{ count($cartItems) }} منتج)</span>
                            <span>{{ number_format($subtotal, 2) }} ج.م</span>
                        </div>
                        
                        <div class="s-row" style="color: var(--ink-muted); font-size: 13px;">
                            <span>رسوم التوصيل</span>
                            <span>تُحسب في الخطوة القادمة</span>
                        </div>

                        <div class="s-row total">
                            <span>الإجمالي المتوقع</span>
                            <span>{{ number_format($subtotal, 2) }} ج.م</span>
                        </div>

                        <a href="{{ url('/checkout') }}" class="btn btn-primary btn-lg" style="width: 100%; margin-bottom: 16px;">متابعة لإتمام الطلب</a>
                        <a href="{{ url('/categories') }}" class="btn btn-outline" style="width: 100%; border-color: var(--border); color: var(--ink);">مواصلة التسوق</a>
                        
                        <div style="margin-top: 24px; padding-top: 24px; border-top: 1px dashed var(--border); font-size: 13px; color: var(--ink-secondary); display: grid; gap: 8px;">
                            <div style="display: flex; align-items: center; gap: 8px;"><span>🔒</span> دفع آمن عند الاستلام</div>
                            <div style="display: flex; align-items: center; gap: 8px;"><span>🔄</span> استبدال واسترجاع مرن</div>
                        </div>
                    </div>
                </div>
            </div>
        @endif
    </div>

    <style>
        .cart-layout {
            display: grid;
            grid-template-columns: 1fr 380px;
            gap: 32px;
            align-items: start;
        }

        .cart-item {
            display: flex;
            padding: 24px;
            border-bottom: 1px solid var(--border);
            gap: 24px;
        }
        .cart-item:last-child { border-bottom: none; }

        .ci-img {
            width: 100px; height: 100px;
            border: 1px solid var(--border);
            border-radius: var(--radius-sm);
            background: var(--bg-warm);
            display: grid; place-items: center;
            font-size: 12px; color: var(--ink-muted);
            flex-shrink: 0;
        }
        .ci-img img { width: 100%; height: 100%; object-fit: contain; border-radius: var(--radius-sm); }

        .ci-details { flex: 1; }
        .ci-title { font-size: 16px; font-weight: 800; margin-bottom: 8px; line-height: 1.4; }
        .ci-title a { color: var(--ink); }
        .ci-title a:hover { color: var(--brand); }
        .ci-price { font-size: 18px; font-weight: 900; color: var(--brand); }

        .ci-actions { display: flex; flex-direction: column; align-items: flex-end; gap: 16px; justify-content: space-between; }
        
        .qty-control { display: flex; align-items: center; border: 1.5px solid var(--border); border-radius: var(--radius-sm); overflow: hidden; background: #fff; height: 36px; }
        .qty-control button { width: 36px; height: 100%; background: var(--bg-warm); border: none; font-size: 18px; font-weight: 700; cursor: pointer; color: var(--ink); }
        .qty-control button:hover { background: var(--border); }
        .qty-control input { width: 40px; height: 100%; border: none; text-align: center; font-size: 14px; font-weight: 700; color: var(--ink); -moz-appearance: textfield; pointer-events: none; }

        .btn-remove { background: none; border: none; color: var(--ink-muted); font-size: 13px; font-weight: 700; cursor: pointer; display: flex; align-items: center; gap: 4px; transition: color var(--transition); }
        .btn-remove:hover { color: var(--brand); text-decoration: underline; }

        .summary-card { background: #fff; border: 1px solid var(--border); border-radius: var(--radius); padding: 32px; box-shadow: var(--shadow-sm); }
        .s-row { display: flex; justify-content: space-between; margin-bottom: 16px; font-size: 15px; font-weight: 600; color: var(--ink); }
        .s-row.total { font-size: 20px; font-weight: 900; margin-top: 24px; padding-top: 24px; border-top: 1px solid var(--border); }
        .s-row.total span:last-child { color: var(--brand); font-size: 24px; }

        @media (max-width: 1024px) {
            .cart-layout { grid-template-columns: 1fr; }
        }
        @media (max-width: 768px) {
            .cart-item { flex-direction: column; position: relative; padding: 16px; }
            .ci-actions { flex-direction: row; align-items: center; justify-content: space-between; width: 100%; border-top: 1px dashed var(--border); padding-top: 16px; margin-top: 8px; }
            .summary-card { padding: 20px; }
        }
    </style>
@endsection
