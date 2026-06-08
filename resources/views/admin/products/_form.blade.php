@csrf

<section class="panel">
    <div class="panel-head">
        <h2>بيانات المنتج</h2>
    </div>
    <div class="panel-body">
        <div class="grid-2">
            <div class="field">
                <label for="name">اسم المنتج</label>
                <input id="name" name="name" value="{{ old('name', $product->name) }}" required>
            </div>
            <div class="field">
                <label for="slug">Slug</label>
                <input id="slug" name="slug" value="{{ old('slug', $product->slug) }}" placeholder="يتم توليده تلقائياً عند تركه فارغاً">
            </div>
            <div class="field">
                <label for="sku">SKU</label>
                <input id="sku" name="sku" value="{{ old('sku', $product->sku) }}">
            </div>
            <div class="field">
                <label for="status">حالة المنتج</label>
                <select id="status" name="status" required>
                    @foreach (['published' => 'منشور', 'hidden' => 'مخفي', 'unavailable' => 'غير متوفر'] as $value => $label)
                        <option value="{{ $value }}" @selected(old('status', $product->status) === $value)>{{ $label }}</option>
                    @endforeach
                </select>
            </div>
        </div>
    </div>
</section>

<section class="panel">
    <div class="panel-head">
        <h2>السعر والمخزون</h2>
    </div>
    <div class="panel-body">
        <div class="grid-3">
            <div class="field">
                <label for="regular_price">السعر الأساسي</label>
                <input id="regular_price" name="regular_price" type="number" step="0.01" min="0" value="{{ old('regular_price', $product->regular_price) }}">
            </div>
            <div class="field">
                <label for="sale_price">سعر العرض</label>
                <input id="sale_price" name="sale_price" type="number" step="0.01" min="0" value="{{ old('sale_price', $product->sale_price) }}">
            </div>
            <div class="field">
                <label for="price">السعر الفعلي</label>
                <input id="price" name="price" type="number" step="0.01" min="0" value="{{ old('price', $product->price) }}">
            </div>
            <div class="field">
                <label for="stock_status">حالة المخزون</label>
                <select id="stock_status" name="stock_status" required>
                    @foreach (['instock' => 'متوفر', 'outofstock' => 'غير متوفر', 'onbackorder' => 'حجز مسبق'] as $value => $label)
                        <option value="{{ $value }}" @selected(old('stock_status', $product->stock_status) === $value)>{{ $label }}</option>
                    @endforeach
                </select>
            </div>
            <div class="field">
                <label for="stock_quantity">كمية المخزون</label>
                <input id="stock_quantity" name="stock_quantity" type="number" step="1" value="{{ old('stock_quantity', $product->stock_quantity) }}">
            </div>
            <div class="field">
                <label for="manage_stock">إدارة المخزون</label>
                <select id="manage_stock" name="manage_stock">
                    <option value="0" @selected(! old('manage_stock', $product->manage_stock))>لا</option>
                    <option value="1" @selected((bool) old('manage_stock', $product->manage_stock))>نعم</option>
                </select>
            </div>
        </div>
    </div>
</section>

<section class="panel">
    <div class="panel-head">
        <h2>التصنيفات والمحتوى</h2>
    </div>
    <div class="panel-body">
        <div class="grid-2">
            <div class="field">
                <label for="category_ids">التصنيفات</label>
                <select id="category_ids" name="category_ids[]" multiple>
                    @foreach ($categories as $category)
                        <option value="{{ $category->id }}" @selected(in_array($category->id, old('category_ids', $selectedCategories), true))>{{ $category->name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="field">
                <label for="short_description">وصف مختصر</label>
                <textarea id="short_description" name="short_description">{{ old('short_description', $product->short_description) }}</textarea>
            </div>
        </div>
        <div class="field" style="margin-top:14px">
            <label for="description">وصف المنتج</label>
            <textarea id="description" name="description" style="min-height:190px">{{ old('description', $product->description) }}</textarea>
        </div>
    </div>
</section>

<section class="panel">
    <div class="panel-head">
        <h2>SEO</h2>
    </div>
    <div class="panel-body">
        <div class="grid-2">
            <div class="field">
                <label for="meta_title">Meta title</label>
                <input id="meta_title" name="meta_title" value="{{ old('meta_title', $product->meta_title) }}">
            </div>
            <div class="field">
                <label for="meta_description">Meta description</label>
                <textarea id="meta_description" name="meta_description">{{ old('meta_description', $product->meta_description) }}</textarea>
            </div>
        </div>
    </div>
</section>

<section class="panel">
    <div class="panel-head">
        <h2>رفع صور</h2>
    </div>
    <div class="panel-body">
        <div class="field">
            <label for="images">صور جديدة</label>
            <input id="images" name="images[]" type="file" accept="image/*" multiple>
        </div>
    </div>
</section>

<div class="actions">
    <button class="btn" type="submit">حفظ</button>
    <a class="btn secondary" href="{{ route('admin.products.index') }}">رجوع</a>
</div>
