<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('shipping_governorates', function (Blueprint $table) {
            $table->id();
            $table->string('name')->unique();
            $table->boolean('is_active')->default(true)->index();
            $table->unsignedInteger('sort_order')->default(0)->index();
            $table->text('delivery_notes')->nullable();
            $table->timestamps();
        });

        Schema::create('shipping_areas', function (Blueprint $table) {
            $table->id();
            $table->foreignId('shipping_governorate_id')->constrained()->cascadeOnDelete();
            $table->string('name');
            $table->decimal('shipping_cost', 12, 2)->default(0);
            $table->unsignedTinyInteger('delivery_days_min')->default(1);
            $table->unsignedTinyInteger('delivery_days_max')->default(3);
            $table->boolean('is_active')->default(true)->index();
            $table->unsignedInteger('sort_order')->default(0)->index();
            $table->timestamps();

            $table->unique(['shipping_governorate_id', 'name']);
            $table->index(['shipping_governorate_id', 'is_active', 'sort_order']);
        });

        Schema::create('orders', function (Blueprint $table) {
            $table->id();
            $table->string('order_number')->unique();
            $table->foreignId('customer_id')->nullable()->constrained('customers')->nullOnDelete();
            $table->foreignId('shipping_governorate_id')->nullable()->constrained()->nullOnDelete();
            $table->foreignId('shipping_area_id')->nullable()->constrained()->nullOnDelete();
            $table->string('source')->default('laravel_storefront')->index();
            $table->string('status')->default('pending')->index();
            $table->string('billing_first_name')->nullable();
            $table->string('billing_last_name')->nullable();
            $table->string('billing_email')->nullable()->index();
            $table->string('billing_phone')->nullable()->index();
            $table->text('billing_address')->nullable();
            $table->string('billing_city')->nullable();
            $table->string('billing_country')->default('EG');
            $table->string('shipping_first_name')->nullable();
            $table->string('shipping_last_name')->nullable();
            $table->text('shipping_address')->nullable();
            $table->string('shipping_city')->nullable();
            $table->string('shipping_country')->default('EG');
            $table->decimal('shipping_fee', 12, 2)->default(0);
            $table->decimal('subtotal', 12, 2)->default(0);
            $table->decimal('discount_total', 12, 2)->default(0);
            $table->decimal('grand_total', 12, 2)->default(0);
            $table->string('currency')->default('EGP');
            $table->string('payment_method')->nullable();
            $table->text('customer_note')->nullable();
            $table->json('customer_snapshot')->nullable();
            $table->json('shipping_snapshot')->nullable();
            $table->timestamp('placed_at')->nullable()->index();
            $table->timestamp('status_changed_at')->nullable();
            $table->timestamps();

            $table->index(['status', 'placed_at']);
        });

        Schema::create('order_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('order_id')->constrained()->cascadeOnDelete();
            $table->foreignId('product_id')->nullable()->constrained()->nullOnDelete();
            $table->string('product_name');
            $table->string('sku')->nullable()->index();
            $table->unsignedInteger('quantity')->default(1);
            $table->decimal('unit_price', 12, 2)->default(0);
            $table->decimal('line_total', 12, 2)->default(0);
            $table->json('product_snapshot')->nullable();
            $table->timestamps();
        });

        Schema::create('store_settings', function (Blueprint $table) {
            $table->id();
            $table->string('key')->unique();
            $table->text('value')->nullable();
            $table->string('type')->default('text');
            $table->string('group')->default('general')->index();
            $table->timestamps();
        });

        DB::table('store_settings')->insert([
            ['key' => 'store_name', 'value' => 'Awlad Farouk', 'type' => 'text', 'group' => 'store', 'created_at' => now(), 'updated_at' => now()],
            ['key' => 'store_phone', 'value' => null, 'type' => 'text', 'group' => 'store', 'created_at' => now(), 'updated_at' => now()],
            ['key' => 'whatsapp_number', 'value' => null, 'type' => 'text', 'group' => 'whatsapp', 'created_at' => now(), 'updated_at' => now()],
            ['key' => 'whatsapp_order_template', 'value' => "طلب جديد رقم {order_number}\nالعميل: {customer_name}\nالإجمالي: {grand_total} {currency}", 'type' => 'textarea', 'group' => 'whatsapp', 'created_at' => now(), 'updated_at' => now()],
            ['key' => 'seo_title', 'value' => 'Awlad Farouk', 'type' => 'text', 'group' => 'seo', 'created_at' => now(), 'updated_at' => now()],
            ['key' => 'seo_description', 'value' => null, 'type' => 'textarea', 'group' => 'seo', 'created_at' => now(), 'updated_at' => now()],
        ]);
    }

    public function down(): void
    {
        Schema::dropIfExists('store_settings');
        Schema::dropIfExists('order_items');
        Schema::dropIfExists('orders');
        Schema::dropIfExists('shipping_areas');
        Schema::dropIfExists('shipping_governorates');
    }
};
