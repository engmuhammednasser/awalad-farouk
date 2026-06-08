<?php

namespace App\Http\Controllers\Storefront;

use App\Http\Controllers\Controller;
use App\Models\Product;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;

class SearchController extends Controller
{
    public function __invoke(Request $request): View
    {
        $query = $request->string('q')->trim();
        $products = collect();

        if ($query->isNotEmpty()) {
            $term = '%' . $query . '%';

            $products = Product::query()
                ->with(['images' => fn ($q) => $q->orderByDesc('is_primary')->orderBy('sort_order')])
                ->where('status', 'published')
                ->where('is_visible', true)
                ->where(function ($q) use ($term) {
                    $q->where('name', 'like', $term)
                        ->orWhere('sku', 'like', $term)
                        ->orWhere('short_description', 'like', $term);
                })
                ->orderByDesc('is_purchasable')
                ->orderByDesc('has_price')
                ->orderByDesc('id')
                ->paginate(24)
                ->withQueryString();
        }

        return view('storefront.search', [
            'query' => (string) $query,
            'products' => $products,
        ]);
    }
}
