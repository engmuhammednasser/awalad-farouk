<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('import_batches', function (Blueprint $table) {
            $table->id();
            $table->string('type')->index();
            $table->string('status')->default('running')->index();
            $table->unsignedInteger('woocommerce_products_count')->default(0);
            $table->unsignedInteger('laravel_products_count')->default(0);
            $table->unsignedInteger('woocommerce_categories_count')->default(0);
            $table->unsignedInteger('laravel_categories_count')->default(0);
            $table->unsignedInteger('woocommerce_images_count')->default(0);
            $table->unsignedInteger('laravel_images_count')->default(0);
            $table->unsignedInteger('woocommerce_customers_count')->default(0);
            $table->unsignedInteger('laravel_customers_count')->default(0);
            $table->unsignedInteger('woocommerce_orders_count')->default(0);
            $table->unsignedInteger('laravel_orders_count')->default(0);
            $table->unsignedInteger('error_count')->default(0);
            $table->timestamp('started_at')->nullable();
            $table->timestamp('finished_at')->nullable();
            $table->json('meta')->nullable();
            $table->timestamps();
        });

        Schema::create('import_errors', function (Blueprint $table) {
            $table->id();
            $table->foreignId('import_batch_id')->nullable()->constrained()->nullOnDelete();
            $table->string('entity_type')->index();
            $table->string('source_id')->nullable()->index();
            $table->string('severity')->default('warning')->index();
            $table->text('message');
            $table->json('payload')->nullable();
            $table->timestamps();
        });

        Schema::create('product_categories', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('old_id')->unique();
            $table->unsignedBigInteger('old_term_taxonomy_id')->nullable()->index();
            $table->foreignId('parent_id')->nullable()->constrained('product_categories')->nullOnDelete();
            $table->string('name');
            $table->string('slug')->unique();
            $table->string('old_slug')->nullable()->index();
            $table->text('description')->nullable();
            $table->string('meta_title')->nullable();
            $table->text('meta_description')->nullable();
            $table->unsignedInteger('products_count')->default(0);
            $table->boolean('is_active')->default(true)->index();
            $table->unsignedInteger('sort_order')->default(0)->index();
            $table->timestamps();

            $table->index(['parent_id', 'is_active', 'sort_order']);
        });

        Schema::create('products', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('old_id')->unique();
            $table->string('name');
            $table->string('slug')->unique();
            $table->string('old_slug')->nullable()->index();
            $table->string('sku')->nullable()->unique();
            $table->boolean('generated_sku')->default(false)->index();
            $table->decimal('regular_price', 12, 2)->nullable()->index();
            $table->decimal('sale_price', 12, 2)->nullable();
            $table->decimal('price', 12, 2)->nullable()->index();
            $table->boolean('has_price')->default(false)->index();
            $table->integer('stock_quantity')->nullable();
            $table->boolean('manage_stock')->default(false)->index();
            $table->string('stock_status')->default('out_of_stock')->index();
            $table->string('status')->default('published')->index();
            $table->boolean('is_visible')->default(true)->index();
            $table->boolean('is_purchasable')->default(false)->index();
            $table->boolean('needs_review')->default(false)->index();
            $table->boolean('needs_content_review')->default(false)->index();
            $table->boolean('is_variable')->default(false)->index();
            $table->longText('description')->nullable();
            $table->text('short_description')->nullable();
            $table->string('meta_title')->nullable();
            $table->text('meta_description')->nullable();
            $table->timestamp('published_at')->nullable();
            $table->timestamp('source_updated_at')->nullable();
            $table->timestamps();

            $table->index(['status', 'stock_status', 'has_price', 'is_purchasable']);
            $table->index(['status', 'is_visible', 'created_at']);
        });

        Schema::create('product_variations', function (Blueprint $table) {
            $table->id();
            $table->foreignId('product_id')->constrained()->cascadeOnDelete();
            $table->unsignedBigInteger('old_id')->unique();
            $table->string('sku')->nullable()->unique();
            $table->decimal('regular_price', 12, 2)->nullable();
            $table->decimal('sale_price', 12, 2)->nullable();
            $table->decimal('price', 12, 2)->nullable()->index();
            $table->boolean('has_price')->default(false)->index();
            $table->integer('stock_quantity')->nullable();
            $table->boolean('manage_stock')->default(false)->index();
            $table->string('stock_status')->default('out_of_stock')->index();
            $table->boolean('is_purchasable')->default(false)->index();
            $table->text('description')->nullable();
            $table->json('attributes')->nullable();
            $table->timestamps();

            $table->index(['product_id', 'stock_status', 'has_price']);
        });

        Schema::create('product_product_category', function (Blueprint $table) {
            $table->foreignId('product_id')->constrained()->cascadeOnDelete();
            $table->foreignId('product_category_id')->constrained('product_categories')->cascadeOnDelete();
            $table->primary(['product_id', 'product_category_id']);
            $table->index(['product_category_id', 'product_id']);
        });

        Schema::create('product_images', function (Blueprint $table) {
            $table->id();
            $table->foreignId('product_id')->constrained()->cascadeOnDelete();
            $table->unsignedBigInteger('old_attachment_id')->nullable()->index();
            $table->string('source_path')->nullable();
            $table->string('path');
            $table->string('thumbnail_path')->nullable();
            $table->string('webp_path')->nullable();
            $table->string('alt')->nullable();
            $table->boolean('is_primary')->default(false)->index();
            $table->unsignedInteger('sort_order')->default(0)->index();
            $table->timestamps();

            $table->unique(['product_id', 'old_attachment_id']);
            $table->index(['product_id', 'is_primary', 'sort_order']);
        });

        Schema::create('customers', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('old_id')->unique();
            $table->unsignedBigInteger('old_user_id')->nullable()->index();
            $table->string('username')->nullable();
            $table->string('first_name')->nullable();
            $table->string('last_name')->nullable();
            $table->string('email')->nullable()->index();
            $table->string('phone')->nullable()->index();
            $table->string('country')->nullable();
            $table->string('city')->nullable();
            $table->string('state')->nullable();
            $table->string('postcode')->nullable();
            $table->timestamp('last_active_at')->nullable();
            $table->timestamp('registered_at')->nullable();
            $table->timestamps();
        });

        Schema::create('historical_orders', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('old_id')->unique();
            $table->string('order_number')->unique();
            $table->foreignId('customer_id')->nullable()->constrained('customers')->nullOnDelete();
            $table->string('source')->default('woocommerce_import')->index();
            $table->boolean('is_historical')->default(true)->index();
            $table->boolean('is_readonly')->default(true);
            $table->boolean('is_visible_to_customer')->default(false)->index();
            $table->boolean('is_partially_imported')->default(false)->index();
            $table->string('status')->index();
            $table->string('billing_first_name')->nullable();
            $table->string('billing_last_name')->nullable();
            $table->string('billing_email')->nullable()->index();
            $table->string('billing_phone')->nullable()->index();
            $table->text('billing_address')->nullable();
            $table->string('billing_city')->nullable();
            $table->string('billing_country')->nullable();
            $table->string('shipping_first_name')->nullable();
            $table->string('shipping_last_name')->nullable();
            $table->text('shipping_address')->nullable();
            $table->string('shipping_city')->nullable();
            $table->string('shipping_country')->nullable();
            $table->decimal('shipping_fee', 12, 2)->default(0);
            $table->decimal('subtotal', 12, 2)->default(0);
            $table->decimal('discount_total', 12, 2)->default(0);
            $table->decimal('grand_total', 12, 2)->default(0);
            $table->string('currency')->default('EGP');
            $table->string('payment_method')->nullable();
            $table->string('payment_method_title')->nullable();
            $table->text('customer_note')->nullable();
            $table->timestamp('ordered_at')->nullable()->index();
            $table->json('raw_meta')->nullable();
            $table->timestamps();

            $table->index(['source', 'is_historical', 'status']);
        });

        Schema::create('historical_order_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('historical_order_id')->constrained('historical_orders')->cascadeOnDelete();
            $table->foreignId('product_id')->nullable()->constrained()->nullOnDelete();
            $table->unsignedBigInteger('old_order_item_id')->nullable()->index();
            $table->unsignedBigInteger('old_product_id')->nullable()->index();
            $table->unsignedBigInteger('old_variation_id')->nullable();
            $table->string('product_name');
            $table->string('sku')->nullable()->index();
            $table->unsignedInteger('quantity')->default(1);
            $table->decimal('unit_price', 12, 2)->default(0);
            $table->decimal('line_total', 12, 2)->default(0);
            $table->decimal('shipping_amount', 12, 2)->default(0);
            $table->timestamps();

            $table->index(['historical_order_id', 'old_product_id']);
        });

        Schema::create('redirects', function (Blueprint $table) {
            $table->id();
            $table->string('old_path')->unique();
            $table->string('new_path');
            $table->unsignedSmallInteger('status_code')->default(301)->index();
            $table->string('entity_type')->nullable()->index();
            $table->unsignedBigInteger('entity_id')->nullable()->index();
            $table->boolean('is_active')->default(true)->index();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('redirects');
        Schema::dropIfExists('historical_order_items');
        Schema::dropIfExists('historical_orders');
        Schema::dropIfExists('customers');
        Schema::dropIfExists('product_images');
        Schema::dropIfExists('product_product_category');
        Schema::dropIfExists('product_variations');
        Schema::dropIfExists('products');
        Schema::dropIfExists('product_categories');
        Schema::dropIfExists('import_errors');
        Schema::dropIfExists('import_batches');
    }
};
