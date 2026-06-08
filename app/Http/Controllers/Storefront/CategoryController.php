<?php

namespace App\Http\Controllers\Storefront;

use App\Http\Controllers\Controller;
use App\Models\ProductCategory;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;

class CategoryController extends Controller
{
    public function index(): View
    {
        $categories = ProductCategory::query()
            ->whereNull('parent_id')
            ->where('is_active', true)
            ->withCount(['products' => fn ($query) => $query->where('status', 'published')->where('is_visible', true)])
            ->with(['children' => fn ($query) => $query->where('is_active', true)->orderBy('sort_order')->orderBy('name')])
            ->orderBy('sort_order')
            ->orderBy('name')
            ->get();

        return view('storefront.categories.index', [
            'categories' => $categories,
        ]);
    }

    public function show(Request $request, ProductCategory $category): View
    {
        abort_unless($category->is_active, 404);

        $sort = $request->input('sort', 'newest');

        $products = $category->products()
            ->with(['images' => fn ($query) => $query->orderByDesc('is_primary')->orderBy('sort_order')])
            ->where('status', 'published')
            ->where('is_visible', true)
            ->when($sort === 'price_asc', fn ($query) => $query->orderBy('price'))
            ->when($sort === 'price_desc', fn ($query) => $query->orderByDesc('price'))
            ->when($sort === 'name', fn ($query) => $query->orderBy('name'))
            ->when($sort === 'newest' || ! in_array($sort, ['price_asc', 'price_desc', 'name']), fn ($query) => $query->orderByDesc('id'))
            ->paginate(24)
            ->withQueryString();

        $subcategories = $category->children()
            ->where('is_active', true)
            ->orderBy('sort_order')
            ->orderBy('name')
            ->get();

        $breadcrumbs = $this->buildBreadcrumbs($category);

        return view('storefront.categories.show', [
            'category' => $category,
            'products' => $products,
            'subcategories' => $subcategories,
            'breadcrumbs' => $breadcrumbs,
            'currentSort' => $sort,
        ]);
    }

    private function buildBreadcrumbs(ProductCategory $category): array
    {
        $crumbs = [];
        $current = $category;

        while ($current) {
            array_unshift($crumbs, $current);
            $current = $current->parent;
        }

        return $crumbs;
    }
}
