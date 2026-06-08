<?php

namespace Tests\Feature;

use App\Models\Order;
use App\Models\Product;
use App\Models\ProductCategory;
use App\Models\ProductImage;
use App\Models\ShippingGovernorate;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminDashboardTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_dashboard_loads(): void
    {
        Product::create([
            'old_id' => 1,
            'name' => 'Imported Product',
            'slug' => 'imported-product',
            'sku' => 'SKU-1',
            'price' => 100,
            'has_price' => true,
            'stock_status' => 'instock',
            'status' => 'published',
            'is_visible' => true,
            'is_purchasable' => true,
        ]);

        $this->get('/admin')
            ->assertOk()
            ->assertSee('لوحة إدارة Laravel')
            ->assertSee('كل المنتجات');
    }

    public function test_admin_can_update_product_core_fields_and_categories(): void
    {
        $category = ProductCategory::create([
            'old_id' => 10,
            'name' => 'Engine',
            'slug' => 'engine',
        ]);

        $product = Product::create([
            'old_id' => 20,
            'name' => 'Old Name',
            'slug' => 'old-name',
            'sku' => 'OLD-20',
            'price' => 50,
            'has_price' => true,
            'stock_status' => 'instock',
            'status' => 'published',
            'is_visible' => true,
            'is_purchasable' => true,
        ]);

        ProductImage::create([
            'product_id' => $product->id,
            'path' => 'imported/products/20-image.jpg',
            'is_primary' => true,
        ]);

        $this->put(route('admin.products.update', $product), [
            'name' => 'New Name',
            'slug' => 'new-name',
            'sku' => 'NEW-20',
            'regular_price' => 100,
            'sale_price' => 90,
            'price' => 90,
            'stock_quantity' => 8,
            'manage_stock' => 1,
            'stock_status' => 'instock',
            'status' => 'published',
            'category_ids' => [$category->id],
            'description' => 'Updated body',
            'short_description' => 'Short',
            'meta_title' => 'SEO title',
            'meta_description' => 'SEO description',
        ])->assertRedirect();

        $product->refresh();

        $this->assertSame('New Name', $product->name);
        $this->assertSame('NEW-20', $product->sku);
        $this->assertSame(8, $product->stock_quantity);
        $this->assertTrue($product->is_purchasable);
        $this->assertCount(1, $product->categories);
    }

    public function test_admin_can_manage_shipping_governorates_and_areas(): void
    {
        $this->post(route('admin.shipping.governorates.store'), [
            'name' => 'Cairo',
            'sort_order' => 1,
            'is_active' => 1,
        ])->assertRedirect();

        $governorate = ShippingGovernorate::firstOrFail();

        $this->post(route('admin.shipping.areas.store'), [
            'shipping_governorate_id' => $governorate->id,
            'name' => 'Nasr City',
            'shipping_cost' => 75,
            'delivery_days_min' => 1,
            'delivery_days_max' => 2,
            'is_active' => 1,
        ])->assertRedirect();

        $this->assertDatabaseHas('shipping_areas', [
            'shipping_governorate_id' => $governorate->id,
            'name' => 'Nasr City',
            'shipping_cost' => 75,
        ]);
    }

    public function test_admin_can_change_new_order_status(): void
    {
        $order = Order::create([
            'order_number' => 'LAR-1',
            'status' => 'pending',
            'billing_first_name' => 'Ali',
            'grand_total' => 100,
            'placed_at' => now(),
        ]);

        $this->patch(route('admin.orders.status', $order), [
            'status' => 'processing',
        ])->assertRedirect();

        $this->assertSame('processing', $order->fresh()->status);
    }
}
