@extends('admin.layout')

@section('title', 'الإعدادات')

@section('content')
    <form method="post" action="{{ route('admin.settings.update') }}">
        @csrf
        <section class="panel">
            <div class="panel-head"><h2>إعدادات المتجر</h2></div>
            <div class="panel-body grid-2">
                <div class="field">
                    <label for="store_name">اسم المتجر</label>
                    <input id="store_name" name="store_name" value="{{ old('store_name', $settings['store_name']?->value ?? '') }}">
                </div>
                <div class="field">
                    <label for="store_phone">هاتف المتجر</label>
                    <input id="store_phone" name="store_phone" value="{{ old('store_phone', $settings['store_phone']?->value ?? '') }}">
                </div>
            </div>
        </section>

        <section class="panel">
            <div class="panel-head"><h2>WhatsApp</h2></div>
            <div class="panel-body">
                <div class="grid-2">
                    <div class="field">
                        <label for="whatsapp_number">رقم WhatsApp الرسمي</label>
                        <input id="whatsapp_number" name="whatsapp_number" value="{{ old('whatsapp_number', $settings['whatsapp_number']?->value ?? '') }}" placeholder="مثال: 201001234567">
                    </div>
                    <div class="field">
                        <label for="whatsapp_order_template">قالب رسالة الطلب</label>
                        <textarea id="whatsapp_order_template" name="whatsapp_order_template">{{ old('whatsapp_order_template', $settings['whatsapp_order_template']?->value ?? '') }}</textarea>
                    </div>
                </div>
            </div>
        </section>

        <section class="panel">
            <div class="panel-head"><h2>SEO</h2></div>
            <div class="panel-body grid-2">
                <div class="field">
                    <label for="seo_title">SEO title</label>
                    <input id="seo_title" name="seo_title" value="{{ old('seo_title', $settings['seo_title']?->value ?? '') }}">
                </div>
                <div class="field">
                    <label for="seo_description">SEO description</label>
                    <textarea id="seo_description" name="seo_description">{{ old('seo_description', $settings['seo_description']?->value ?? '') }}</textarea>
                </div>
            </div>
        </section>

        <div class="actions">
            <button class="btn" type="submit">حفظ الإعدادات</button>
        </div>
    </form>
@endsection
