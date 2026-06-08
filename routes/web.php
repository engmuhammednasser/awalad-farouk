<?php

use App\Http\Controllers\Admin\CustomerController as AdminCustomerController;
use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\Admin\HistoricalOrderController as AdminHistoricalOrderController;
use App\Http\Controllers\Admin\OrderController as AdminOrderController;
use App\Http\Controllers\Admin\ProductController as AdminProductController;
use App\Http\Controllers\Admin\SettingController as AdminSettingController;
use App\Http\Controllers\Admin\ShippingController as AdminShippingController;
use App\Http\Controllers\Storefront\CartController;
use App\Http\Controllers\Storefront\CategoryController;
use App\Http\Controllers\Storefront\CheckoutController;
use App\Http\Controllers\Storefront\HomeController;
use App\Http\Controllers\Storefront\ProductController;
use App\Http\Controllers\Storefront\SearchController;
use App\Http\Middleware\HandleRedirects;
use Illuminate\Support\Facades\Route;

Route::middleware([HandleRedirects::class])->group(function () {
    Route::get('/', HomeController::class)->name('storefront.home');

    Route::get('/categories', [CategoryController::class, 'index'])->name('storefront.categories.index');
    Route::get('/category/{category:slug}', [CategoryController::class, 'show'])->name('storefront.categories.show');

    Route::get('/product/{product:slug}', [ProductController::class, 'show'])->name('storefront.products.show');

    Route::get('/search', SearchController::class)->name('storefront.search');

    Route::get('/cart', [CartController::class, 'index'])->name('storefront.cart');
    Route::post('/cart/add', [CartController::class, 'add'])->name('storefront.cart.add');
    Route::patch('/cart/update', [CartController::class, 'update'])->name('storefront.cart.update');
    Route::delete('/cart/remove', [CartController::class, 'remove'])->name('storefront.cart.remove');

    Route::get('/checkout', [CheckoutController::class, 'show'])->name('storefront.checkout');
    Route::post('/checkout', [CheckoutController::class, 'place'])->name('storefront.checkout.place');
    Route::get('/order/{order}/confirmation', [CheckoutController::class, 'confirmation'])->name('storefront.order.confirmation');
    Route::get('/about', function () {
        return view('storefront.about');
    })->name('storefront.about');

    Route::get('/contact', function () {
        return view('storefront.contact');
    })->name('storefront.contact');
});

Route::get('/api/shipping/areas', [CheckoutController::class, 'areas'])->name('api.shipping.areas');

Route::prefix('admin')->name('admin.')->group(function () {
    Route::get('/', AdminDashboardController::class)->name('dashboard');

    Route::resource('products', AdminProductController::class)->except(['show']);
    Route::post('products/{product}/images/{image}/primary', [AdminProductController::class, 'setPrimaryImage'])->name('products.images.primary');
    Route::delete('products/{product}/images/{image}', [AdminProductController::class, 'destroyImage'])->name('products.images.destroy');

    Route::get('orders', [AdminOrderController::class, 'index'])->name('orders.index');
    Route::get('orders/{order}', [AdminOrderController::class, 'show'])->name('orders.show');
    Route::patch('orders/{order}/status', [AdminOrderController::class, 'updateStatus'])->name('orders.status');

    Route::get('historical-orders', [AdminHistoricalOrderController::class, 'index'])->name('historical-orders.index');
    Route::get('historical-orders/{historicalOrder}', [AdminHistoricalOrderController::class, 'show'])->name('historical-orders.show');

    Route::get('customers', [AdminCustomerController::class, 'index'])->name('customers.index');
    Route::get('customers/{customer}', [AdminCustomerController::class, 'show'])->name('customers.show');

    Route::get('shipping', [AdminShippingController::class, 'index'])->name('shipping.index');
    Route::post('shipping/governorates', [AdminShippingController::class, 'storeGovernorate'])->name('shipping.governorates.store');
    Route::patch('shipping/governorates/{governorate}', [AdminShippingController::class, 'updateGovernorate'])->name('shipping.governorates.update');
    Route::post('shipping/areas', [AdminShippingController::class, 'storeArea'])->name('shipping.areas.store');
    Route::patch('shipping/areas/{area}', [AdminShippingController::class, 'updateArea'])->name('shipping.areas.update');
    Route::delete('shipping/areas/{area}', [AdminShippingController::class, 'destroyArea'])->name('shipping.areas.destroy');

    Route::get('settings', [AdminSettingController::class, 'edit'])->name('settings.edit');
    Route::post('settings', [AdminSettingController::class, 'update'])->name('settings.update');
});
