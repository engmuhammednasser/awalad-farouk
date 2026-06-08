<?php

namespace Tests\Feature;

use App\Models\HistoricalOrder;
use App\Models\ImportBatch;
use App\Models\ImportError;
use App\Models\Product;
use App\Models\ProductCategory;
use App\Models\ProductImage;
use App\Models\Redirect;
use Illuminate\Foundation\Testing\RefreshDatabase;
use LogicException;
use Tests\TestCase;

class WooCommerceImportValidationTest extends TestCase
{
    use RefreshDatabase;

    public function test_import_batch_collects_errors(): void
    {
        $batch = ImportBatch::create([
            'type' => 'woocommerce',
            'status' => 'completed',
            'started_at' => now(),
            'finished_at' => now(),
        ]);

        ImportError::create([
            'import_batch_id' => $batch->id,
            'entity_type' => 'product',
            'source_id' => '123',
            'severity' => 'warning',
            'message' => 'Missing SKU',
        ]);

        $this->assertCount(1, $batch->fresh()->errors);
    }

    public function test_product_import_fields_support_availability_images_categories_and_redirects(): void
    {
        $category = ProductCategory::create([
            'old_id' => 10,
            'name' => 'Shoes',
            'slug' => 'shoes',
        ]);

        $product = Product::create([
            'old_id' => 20,
            'name' => 'Imported Product',
            'slug' => 'imported-product',
            'sku' => 'SKU-20',
            'price' => 120,
            'has_price' => true,
            'stock_status' => 'instock',
            'status' => 'published',
            'is_visible' => true,
            'is_purchasable' => true,
        ]);

        $product->categories()->sync([$category->id]);

        ProductImage::create([
            'product_id' => $product->id,
            'old_attachment_id' => 30,
            'source_path' => 'C:/xampp/htdocs/awald-farouk/wp-content/uploads/image.jpg',
            'path' => 'imported/products/30-image.jpg',
            'thumbnail_path' => 'imported/products/thumbnails/30-image-thumb.jpg',
            'webp_path' => 'imported/products/webp/30-image.webp',
            'is_primary' => true,
        ]);

        Redirect::create([
            'old_path' => '/product/old-product/',
            'new_path' => '/products/imported-product',
            'entity_type' => 'product',
            'entity_id' => $product->id,
        ]);

        $this->assertTrue($product->fresh()->availableForSale());
        $this->assertCount(1, $product->fresh()->categories);
        $this->assertCount(1, $product->fresh()->images);
        $this->assertDatabaseHas('redirects', ['old_path' => '/product/old-product/']);
    }

    public function test_historical_orders_are_read_only_outside_import_context(): void
    {
        $order = HistoricalOrder::allowReadonlyWrites(fn () => HistoricalOrder::create([
            'old_id' => 100,
            'order_number' => 'WC-100',
            'status' => 'completed',
            'is_historical' => true,
            'is_readonly' => true,
            'grand_total' => 100,
        ]));

        $this->expectException(LogicException::class);

        $order->update(['status' => 'processing']);
    }
}
