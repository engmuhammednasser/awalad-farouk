<?php

namespace App\Http\Controllers\Storefront;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\ProductCategory;
use Illuminate\Contracts\View\View;

class HomeController extends Controller
{
    public function __invoke(): View
    {
        $latestProducts = Product::query()
            ->with(['images' => fn ($query) => $query->orderByDesc('is_primary')->orderBy('sort_order'), 'categories'])
            ->where('status', 'published')
            ->where('is_visible', true)
            ->where('is_purchasable', true)
            ->where('has_price', true)
            ->orderByDesc('id')
            ->limit(12)
            ->get();

        $onSaleProducts = Product::query()
            ->with(['images' => fn ($query) => $query->orderByDesc('is_primary')->orderBy('sort_order')])
            ->where('status', 'published')
            ->where('is_visible', true)
            ->where('has_price', true)
            ->whereNotNull('sale_price')
            ->whereColumn('sale_price', '<', 'regular_price')
            ->orderByDesc('id')
            ->limit(8)
            ->get();

        $topCategories = ProductCategory::query()
            ->whereNull('parent_id')
            ->where('is_active', true)
            ->where('products_count', '>', 0)
            ->orderByDesc('products_count')
            ->limit(12)
            ->get();

        return view('storefront.home', [
            'latestProducts' => $latestProducts,
            'onSaleProducts' => $onSaleProducts,
            'topCategories' => $topCategories,
            'totalProducts' => Product::where('status', 'published')->where('is_visible', true)->count(),
        ]);
    }
}
