@extends('storefront.layout')

@section('title', 'تم استلام الطلب')

@section('content')
    <section class="section" style="padding-top: 48px; padding-bottom: 64px;">
        <div class="wrap" style="max-width: 800px; text-align: center;">

            <div style="font-size: 72px; margin-bottom: 24px; animation: scaleIn 0.5s cubic-bezier(0.175, 0.885, 0.32, 1.275);">
                ✅
            </div>

            <h1 style="font-size: 32px; font-weight: 900; margin-bottom: 16px;">تم استلام طلبك بنجاح!</h1>

            <p style="font-size: 18px; color: var(--ink-secondary); margin-bottom: 32px;">
                شكراً لتسوقك من أولاد فاروق. رقم طلبك هو: <strong style="color: var(--brand-light); font-family: monospace; font-size: 20px;">{{ $order->order_number }}</strong>
            </p>

            <div style="background: var(--bg-card); border: 1px solid var(--brand-glow); border-radius: var(--radius); padding: 32px; text-align: right; margin-bottom: 32px;">
                <h2 style="font-size: 20px; font-weight: 800; margin-bottom: 24px; border-bottom: 1px solid var(--line); padding-bottom: 16px;">ملخص الطلب</h2>

                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 24px; margin-bottom: 24px;">
                    <div>
                        <strong style="display: block; color: var(--ink-muted); font-size: 12px; margin-bottom: 4px;">العميل</strong>
                        <div>{{ $order->billing_first_name }} {{ $order->billing_last_name }}</div>
                        <div style="direction: ltr; text-align: right;">{{ $order->billing_phone }}</div>
                    </div>
                    <div>
                        <strong style="display: block; color: var(--ink-muted); font-size: 12px; margin-bottom: 4px;">التوصيل</strong>
                        <div>{{ $order->area->name ?? '' }} - {{ $order->governorate->name ?? '' }}</div>
                        <div style="font-size: 13px; color: var(--ink-secondary);">{{ $order->billing_address }}</div>
                    </div>
                </div>

                <div style="background: var(--surface); border-radius: var(--radius-sm); padding: 16px; margin-bottom: 24px;">
                    @foreach ($order->items as $item)
                        <div style="display: flex; justify-content: space-between; font-size: 14px; margin-bottom: 8px;">
                            <span>{{ $item->product_name }} <strong style="color: var(--ink-muted);">× {{ $item->quantity }}</strong></span>
                            <strong>{{ number_format((float) $item->line_total, 2) }}</strong>
                        </div>
                    @endforeach
                    <div style="border-top: 1px dashed var(--line-strong); padding-top: 12px; margin-top: 12px; display: flex; justify-content: space-between; font-size: 14px;">
                        <span>رسوم الشحن</span>
                        <strong>{{ number_format((float) $order->shipping_fee, 2) }}</strong>
                    </div>
                </div>

                <div style="display: flex; justify-content: space-between; font-size: 22px; font-weight: 900;">
                    <span>الإجمالي</span>
                    <span style="color: var(--brand-light);">{{ number_format((float) $order->grand_total, 2) }} {{ $order->currency }}</span>
                </div>
            </div>

            @if ($whatsappNumber)
                <div style="background: rgba(37, 211, 102, 0.1); border: 1px solid rgba(37, 211, 102, 0.2); border-radius: var(--radius); padding: 32px;">
                    <h3 style="font-size: 18px; font-weight: 800; margin-bottom: 12px; color: #25d366;">الخطوة الأخيرة</h3>
                    <p style="color: var(--ink-secondary); margin-bottom: 24px;">
                        لإتمام الطلب وبدء التجهيز، يرجى إرسال تفاصيل الطلب إلينا عبر واتساب بالضغط على الزر أدناه.
                    </p>
                    <a href="https://wa.me/{{ preg_replace('/[^0-9]/', '', $whatsappNumber) }}?text={{ urlencode($whatsappMessage) }}" target="_blank" class="btn btn-lg btn-whatsapp" style="width: 100%; max-width: 400px; margin: 0 auto; display: flex;">
                        <span style="font-size: 24px; margin-left: 12px;">💬</span>
                        إرسال الطلب عبر واتساب
                    </a>
                </div>
            @endif

            <div style="margin-top: 48px;">
                <a href="{{ url('/') }}" class="btn btn-outline">العودة للرئيسية</a>
            </div>

        </div>
    </section>

    <style>
        @keyframes scaleIn {
            0% { transform: scale(0); }
            100% { transform: scale(1); }
        }
    </style>
@endsection
