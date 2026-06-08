<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\ProductCategory;
use App\Models\ProductImage;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;

class ProductController extends Controller
{
    public function index(Request $request): View
    {
        $products = Product::query()
            ->with(['images' => fn ($query) => $query->orderByDesc('is_primary')->orderBy('sort_order'), 'categories'])
            ->when($request->filled('q'), function ($query) use ($request): void {
                $term = '%'.$request->string('q')->trim().'%';
                $query->where(function ($inner) use ($term): void {
                    $inner->where('name', 'like', $term)
                        ->orWhere('sku', 'like', $term)
                        ->orWhere('slug', 'like', $term);
                });
            })
            ->when($request->filled('status'), fn ($query) => $query->where('status', $request->string('status')))
            ->when($request->filled('stock_status'), fn ($query) => $query->where('stock_status', $request->string('stock_status')))
            ->when($request->filled('category_id'), function ($query) use ($request): void {
                $query->whereHas('categories', fn ($categoryQuery) => $categoryQuery->whereKey($request->integer('category_id')));
            })
            ->latest('id')
            ->paginate(30)
            ->withQueryString();

        return view('admin.products.index', [
            'products' => $products,
            'categories' => ProductCategory::orderBy('name')->get(),
            'filters' => $request->only(['q', 'status', 'stock_status', 'category_id']),
        ]);
    }

    public function create(): View
    {
        return view('admin.products.create', [
            'product' => new Product([
                'status' => 'published',
                'stock_status' => 'instock',
                'manage_stock' => false,
            ]),
            'categories' => ProductCategory::orderBy('name')->get(),
            'selectedCategories' => [],
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validatedProductData($request);
        $oldId = $this->nextLocalOldId();
        $slug = $this->uniqueSlug($data['slug'] ?: $data['name'], $oldId);
        $pricing = $this->pricing($data);

        $product = Product::create([
            'old_id' => $oldId,
            'name' => $data['name'],
            'slug' => $slug,
            'old_slug' => null,
            'sku' => $data['sku'] ?: null,
            'generated_sku' => false,
            'regular_price' => $pricing['regular_price'],
            'sale_price' => $pricing['sale_price'],
            'price' => $pricing['price'],
            'has_price' => $pricing['price'] !== null,
            'stock_quantity' => $data['stock_quantity'],
            'manage_stock' => $request->boolean('manage_stock'),
            'stock_status' => $data['stock_status'],
            'status' => $data['status'],
            'is_visible' => $data['status'] === 'published',
            'is_purchasable' => $data['status'] === 'published' && $pricing['price'] !== null && $data['stock_status'] !== 'outofstock',
            'needs_review' => false,
            'needs_content_review' => empty($data['description']) && empty($data['short_description']),
            'is_variable' => false,
            'description' => $data['description'],
            'short_description' => $data['short_description'],
            'meta_title' => $data['meta_title'],
            'meta_description' => $data['meta_description'],
            'published_at' => now(),
            'source_updated_at' => now(),
        ]);

        $product->categories()->sync($request->input('category_ids', []));
        $this->storeUploadedImages($product, $request);

        return redirect()->route('admin.products.edit', $product)->with('status', 'تم إضافة المنتج بنجاح.');
    }

    public function edit(Product $product): View
    {
        $product->load(['images' => fn ($query) => $query->orderByDesc('is_primary')->orderBy('sort_order'), 'categories']);

        return view('admin.products.edit', [
            'product' => $product,
            'categories' => ProductCategory::orderBy('name')->get(),
            'selectedCategories' => $product->categories->pluck('id')->all(),
        ]);
    }

    public function update(Request $request, Product $product): RedirectResponse
    {
        $data = $this->validatedProductData($request, $product);
        $pricing = $this->pricing($data);

        $product->update([
            'name' => $data['name'],
            'slug' => $this->uniqueSlug($data['slug'] ?: $data['name'], $product->old_id, $product),
            'sku' => $data['sku'] ?: null,
            'regular_price' => $pricing['regular_price'],
            'sale_price' => $pricing['sale_price'],
            'price' => $pricing['price'],
            'has_price' => $pricing['price'] !== null,
            'stock_quantity' => $data['stock_quantity'],
            'manage_stock' => $request->boolean('manage_stock'),
            'stock_status' => $data['stock_status'],
            'status' => $data['status'],
            'is_visible' => $data['status'] === 'published',
            'is_purchasable' => $data['status'] === 'published' && $pricing['price'] !== null && $data['stock_status'] !== 'outofstock',
            'needs_review' => false,
            'needs_content_review' => empty($data['description']) && empty($data['short_description']),
            'description' => $data['description'],
            'short_description' => $data['short_description'],
            'meta_title' => $data['meta_title'],
            'meta_description' => $data['meta_description'],
            'source_updated_at' => now(),
        ]);

        $product->categories()->sync($request->input('category_ids', []));
        $this->storeUploadedImages($product, $request);

        return back()->with('status', 'تم تحديث المنتج.');
    }

    public function destroy(Product $product): RedirectResponse
    {
        $product->update([
            'status' => 'hidden',
            'is_visible' => false,
            'is_purchasable' => false,
        ]);

        return redirect()->route('admin.products.index')->with('status', 'تم تعطيل المنتج بدون حذف بيانات الاستيراد.');
    }

    public function setPrimaryImage(Product $product, ProductImage $image): RedirectResponse
    {
        abort_unless($image->product_id === $product->id, 404);

        ProductImage::where('product_id', $product->id)->update(['is_primary' => false]);
        $image->update(['is_primary' => true, 'sort_order' => 0]);

        return back()->with('status', 'تم تعيين الصورة الأساسية.');
    }

    public function destroyImage(Product $product, ProductImage $image): RedirectResponse
    {
        abort_unless($image->product_id === $product->id, 404);

        $image->delete();

        return back()->with('status', 'تم حذف ربط الصورة من المنتج.');
    }

    private function validatedProductData(Request $request, ?Product $product = null): array
    {
        return $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'slug' => ['nullable', 'string', 'max:255'],
            'sku' => ['nullable', 'string', 'max:255', 'unique:products,sku,'.($product?->id ?: 'NULL').',id'],
            'regular_price' => ['nullable', 'numeric', 'min:0'],
            'sale_price' => ['nullable', 'numeric', 'min:0'],
            'price' => ['nullable', 'numeric', 'min:0'],
            'stock_quantity' => ['nullable', 'integer'],
            'stock_status' => ['required', 'in:instock,outofstock,onbackorder'],
            'status' => ['required', 'in:published,hidden,unavailable'],
            'category_ids' => ['nullable', 'array'],
            'category_ids.*' => ['integer', 'exists:product_categories,id'],
            'description' => ['nullable', 'string'],
            'short_description' => ['nullable', 'string'],
            'meta_title' => ['nullable', 'string', 'max:255'],
            'meta_description' => ['nullable', 'string'],
            'images' => ['nullable', 'array'],
            'images.*' => ['image', 'max:6144'],
        ]);
    }

    private function pricing(array $data): array
    {
        $regular = $this->money($data['regular_price'] ?? null);
        $sale = $this->money($data['sale_price'] ?? null);
        $price = $this->money($data['price'] ?? null) ?? $sale ?? $regular;

        return [
            'regular_price' => $regular,
            'sale_price' => $sale,
            'price' => $price,
        ];
    }

    private function money(mixed $value): ?float
    {
        if ($value === null || $value === '') {
            return null;
        }

        return round((float) $value, 2);
    }

    private function nextLocalOldId(): int
    {
        return max(1000000, (int) Product::max('old_id') + 1);
    }

    private function uniqueSlug(string $candidate, int $oldId, ?Product $product = null): string
    {
        $base = Str::slug($candidate) ?: "product-{$oldId}";
        $slug = $base;
        $suffix = 2;

        while (Product::where('slug', $slug)->when($product, fn ($query) => $query->whereKeyNot($product->id))->exists()) {
            $slug = "{$base}-{$suffix}";
            $suffix++;
        }

        return $slug;
    }

    private function storeUploadedImages(Product $product, Request $request): void
    {
        if (! $request->hasFile('images')) {
            return;
        }

        $sort = (int) ProductImage::where('product_id', $product->id)->max('sort_order');

        foreach ($request->file('images', []) as $uploadedFile) {
            if (! $uploadedFile instanceof UploadedFile) {
                continue;
            }

            $sort++;
            $stored = $this->storeImageFile($uploadedFile, $product);

            ProductImage::create([
                'product_id' => $product->id,
                'old_attachment_id' => null,
                'source_path' => null,
                'path' => $stored['path'],
                'thumbnail_path' => $stored['thumbnail_path'],
                'webp_path' => $stored['webp_path'],
                'alt' => $product->name,
                'is_primary' => ! ProductImage::where('product_id', $product->id)->exists(),
                'sort_order' => $sort,
            ]);
        }
    }

    /**
     * @return array{path: string, thumbnail_path: null|string, webp_path: null|string}
     */
    private function storeImageFile(UploadedFile $file, Product $product): array
    {
        $directory = public_path('dashboard/products');
        $thumbDirectory = public_path('dashboard/products/thumbnails');
        $webpDirectory = public_path('dashboard/products/webp');

        File::ensureDirectoryExists($directory);
        File::ensureDirectoryExists($thumbDirectory);
        File::ensureDirectoryExists($webpDirectory);

        $extension = strtolower($file->getClientOriginalExtension() ?: 'jpg');
        $name = $product->id.'-'.Str::random(10).'.'.$extension;
        $file->move($directory, $name);

        $path = $directory.DIRECTORY_SEPARATOR.$name;
        $base = pathinfo($name, PATHINFO_FILENAME);
        $thumbPath = $thumbDirectory.DIRECTORY_SEPARATOR.$base.'-thumb.jpg';
        $webpPath = $webpDirectory.DIRECTORY_SEPARATOR.$base.'.webp';

        return [
            'path' => 'dashboard/products/'.$name,
            'thumbnail_path' => $this->createDerivative($path, $thumbPath, 'jpg', 480) ? 'dashboard/products/thumbnails/'.$base.'-thumb.jpg' : null,
            'webp_path' => $this->createDerivative($path, $webpPath, 'webp', 1200) ? 'dashboard/products/webp/'.$base.'.webp' : null,
        ];
    }

    private function createDerivative(string $sourcePath, string $destinationPath, string $format, int $maxWidth): bool
    {
        $size = @getimagesize($sourcePath);
        if (! $size) {
            return false;
        }

        [$width, $height, $type] = $size;
        $source = match ($type) {
            IMAGETYPE_JPEG => @imagecreatefromjpeg($sourcePath),
            IMAGETYPE_PNG => @imagecreatefrompng($sourcePath),
            IMAGETYPE_GIF => @imagecreatefromgif($sourcePath),
            IMAGETYPE_WEBP => function_exists('imagecreatefromwebp') ? @imagecreatefromwebp($sourcePath) : false,
            default => false,
        };

        if (! $source || $width <= 0 || $height <= 0) {
            return false;
        }

        $targetWidth = min($width, $maxWidth);
        $targetHeight = (int) round($height * ($targetWidth / $width));
        $target = imagecreatetruecolor($targetWidth, $targetHeight);
        imagecopyresampled($target, $source, 0, 0, 0, 0, $targetWidth, $targetHeight, $width, $height);

        $created = $format === 'webp' && function_exists('imagewebp')
            ? imagewebp($target, $destinationPath, 82)
            : imagejpeg($target, $destinationPath, 82);

        imagedestroy($source);
        imagedestroy($target);

        return (bool) $created;
    }
}
