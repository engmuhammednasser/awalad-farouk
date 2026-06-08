@extends('admin.layout')

@section('title', 'الشحن')

@section('content')
    <section class="panel">
        <div class="panel-head"><h2>إضافة محافظة</h2></div>
        <div class="panel-body">
            <form class="grid-3" method="post" action="{{ route('admin.shipping.governorates.store') }}">
                @csrf
                <div class="field">
                    <label for="gov_name">اسم المحافظة</label>
                    <input id="gov_name" name="name" required>
                </div>
                <div class="field">
                    <label for="gov_sort">الترتيب</label>
                    <input id="gov_sort" name="sort_order" type="number" min="0" value="0">
                </div>
                <div class="field">
                    <label for="gov_active">نشطة</label>
                    <select id="gov_active" name="is_active">
                        <option value="1">نعم</option>
                        <option value="0">لا</option>
                    </select>
                </div>
                <div class="field" style="grid-column:1/-1">
                    <label for="gov_notes">ملاحظات التوصيل</label>
                    <textarea id="gov_notes" name="delivery_notes"></textarea>
                </div>
                <div class="actions"><button class="btn" type="submit">إضافة محافظة</button></div>
            </form>
        </div>
    </section>

    <section class="panel">
        <div class="panel-head"><h2>إضافة منطقة</h2></div>
        <div class="panel-body">
            <form class="grid-3" method="post" action="{{ route('admin.shipping.areas.store') }}">
                @csrf
                <div class="field">
                    <label for="area_gov">المحافظة</label>
                    <select id="area_gov" name="shipping_governorate_id" required>
                        @foreach ($governorates as $governorate)
                            <option value="{{ $governorate->id }}">{{ $governorate->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="field">
                    <label for="area_name">اسم المنطقة</label>
                    <input id="area_name" name="name" required>
                </div>
                <div class="field">
                    <label for="area_cost">تكلفة الشحن</label>
                    <input id="area_cost" name="shipping_cost" type="number" step="0.01" min="0" value="0" required>
                </div>
                <div class="field">
                    <label for="days_min">أقل مدة</label>
                    <input id="days_min" name="delivery_days_min" type="number" min="0" value="1" required>
                </div>
                <div class="field">
                    <label for="days_max">أقصى مدة</label>
                    <input id="days_max" name="delivery_days_max" type="number" min="0" value="3" required>
                </div>
                <div class="field">
                    <label for="area_active">نشطة</label>
                    <select id="area_active" name="is_active"><option value="1">نعم</option><option value="0">لا</option></select>
                </div>
                <div class="actions"><button class="btn" type="submit">إضافة منطقة</button></div>
            </form>
        </div>
    </section>

    @foreach ($governorates as $governorate)
        <section class="panel">
            <div class="panel-head">
                <h2>{{ $governorate->name }}</h2>
                <span class="pill">{{ $governorate->areas->count() }} منطقة</span>
            </div>
            <div class="panel-body">
                <form class="grid-3" method="post" action="{{ route('admin.shipping.governorates.update', $governorate) }}">
                    @csrf
                    @method('patch')
                    <div class="field"><label>الاسم</label><input name="name" value="{{ $governorate->name }}" required></div>
                    <div class="field"><label>الترتيب</label><input name="sort_order" type="number" min="0" value="{{ $governorate->sort_order }}"></div>
                    <div class="field"><label>نشطة</label><select name="is_active"><option value="1" @selected($governorate->is_active)>نعم</option><option value="0" @selected(! $governorate->is_active)>لا</option></select></div>
                    <div class="field" style="grid-column:1/-1"><label>ملاحظات</label><textarea name="delivery_notes">{{ $governorate->delivery_notes }}</textarea></div>
                    <div class="actions"><button class="btn secondary" type="submit">حفظ المحافظة</button></div>
                </form>

                @if ($governorate->areas->isNotEmpty())
                    <table style="margin-top:16px">
                        <thead><tr><th>المنطقة</th><th>التكلفة</th><th>مدة التوصيل</th><th>نشطة</th><th>إجراءات</th></tr></thead>
                        <tbody>
                            @foreach ($governorate->areas as $area)
                                <tr>
                                    <form method="post" action="{{ route('admin.shipping.areas.update', $area) }}">
                                        @csrf
                                        @method('patch')
                                        <input type="hidden" name="shipping_governorate_id" value="{{ $governorate->id }}">
                                        <td><input name="name" value="{{ $area->name }}" required></td>
                                        <td><input name="shipping_cost" type="number" step="0.01" min="0" value="{{ $area->shipping_cost }}" required></td>
                                        <td>
                                            <div class="grid-2">
                                                <input name="delivery_days_min" type="number" min="0" value="{{ $area->delivery_days_min }}" required>
                                                <input name="delivery_days_max" type="number" min="0" value="{{ $area->delivery_days_max }}" required>
                                            </div>
                                        </td>
                                        <td><select name="is_active"><option value="1" @selected($area->is_active)>نعم</option><option value="0" @selected(! $area->is_active)>لا</option></select></td>
                                        <td>
                                            <div class="actions">
                                                <button class="btn secondary" type="submit">حفظ</button>
                                    </form>
                                    <form method="post" action="{{ route('admin.shipping.areas.destroy', $area) }}">
                                        @csrf
                                        @method('delete')
                                        <button class="btn danger" type="submit">حذف</button>
                                    </form>
                                            </div>
                                        </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                @endif
            </div>
        </section>
    @endforeach
@endsection
