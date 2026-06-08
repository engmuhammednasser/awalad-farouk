<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Customer;
use App\Models\HistoricalOrder;
use App\Models\ImportError;
use App\Models\Order;
use App\Models\Product;
use App\Models\ProductImage;
use Illuminate\Contracts\View\View;

class DashboardController extends Controller
{
    public function __invoke(): View
    {
        return view('admin.dashboard', [
            'stats' => [
                'products' => Product::count(),
                'published_products' => Product::where('status', 'published')->count(),
                'unavailable_products' => Product::where('status', 'unavailable')->count(),
                'images' => ProductImage::count(),
                'customers' => Customer::count(),
                'orders' => Order::count(),
                'historical_orders' => HistoricalOrder::count(),
                'import_warnings' => ImportError::count(),
            ],
            'latestProducts' => Product::with('images')->latest('id')->limit(8)->get(),
            'latestOrders' => Order::latest('id')->limit(8)->get(),
        ]);
    }
}
