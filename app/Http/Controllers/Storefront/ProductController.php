<?php

namespace App\Http\Controllers\Storefront;

use App\Http\Controllers\Controller;
use App\Models\Product;
use Illuminate\Contracts\View\View;

class ProductController extends Controller
{
    public function show(Product $product): View
    {
        abort_unless($product->status === 'published' && $product->is_visible, 404);

        $product->load([
            'images' => fn ($query) => $query->orderByDesc('is_primary')->orderBy('sort_order'),
            'categories',
            'variations',
        ]);

        $relatedProducts = Product::query()
            ->with(['images' => fn ($query) => $query->orderByDesc('is_primary')->orderBy('sort_order')])
            ->where('status', 'published')
            ->where('is_visible', true)
            ->where('has_price', true)
            ->where('id', '!=', $product->id)
            ->when($product->categories->isNotEmpty(), function ($query) use ($product) {
                $categoryIds = $product->categories->pluck('id');
                $query->whereHas('categories', fn ($sub) => $sub->whereIn('product_categories.id', $categoryIds));
            })
            ->inRandomOrder()
            ->limit(4)
            ->get();

        $breadcrumbs = [];
        if ($product->categories->isNotEmpty()) {
            $category = $product->categories->first();
            $current = $category;

            while ($current) {
                array_unshift($breadcrumbs, $current);
                $current = $current->parent;
            }
        }

        return view('storefront.products.show', [
            'product' => $product,
            'relatedProducts' => $relatedProducts,
            'breadcrumbs' => $breadcrumbs,
        ]);
    }
}
