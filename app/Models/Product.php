<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Product extends Model
{
    protected $guarded = [];

    protected function casts(): array
    {
        return [
            'regular_price' => 'decimal:2',
            'sale_price' => 'decimal:2',
            'price' => 'decimal:2',
            'has_price' => 'boolean',
            'stock_quantity' => 'integer',
            'manage_stock' => 'boolean',
            'generated_sku' => 'boolean',
            'is_visible' => 'boolean',
            'is_purchasable' => 'boolean',
            'needs_review' => 'boolean',
            'needs_content_review' => 'boolean',
            'is_variable' => 'boolean',
            'published_at' => 'datetime',
            'source_updated_at' => 'datetime',
        ];
    }

    public function categories(): BelongsToMany
    {
        return $this->belongsToMany(ProductCategory::class, 'product_product_category');
    }

    public function images(): HasMany
    {
        return $this->hasMany(ProductImage::class);
    }

    public function variations(): HasMany
    {
        return $this->hasMany(ProductVariation::class);
    }

    public function historicalOrderItems(): HasMany
    {
        return $this->hasMany(HistoricalOrderItem::class);
    }

    public function orderItems(): HasMany
    {
        return $this->hasMany(OrderItem::class);
    }

    public function availableForSale(): bool
    {
        return $this->status === 'published'
            && $this->is_visible
            && $this->is_purchasable
            && $this->has_price
            && $this->stock_status !== 'outofstock';
    }
}
