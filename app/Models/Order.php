<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Order extends Model
{
    public const STATUSES = [
        'pending' => 'قيد المراجعة',
        'processing' => 'جاري التجهيز',
        'shipped' => 'تم الشحن',
        'completed' => 'مكتمل',
        'cancelled' => 'ملغي',
        'refunded' => 'مرتجع',
    ];

    protected $guarded = [];

    protected function casts(): array
    {
        return [
            'shipping_fee' => 'decimal:2',
            'subtotal' => 'decimal:2',
            'discount_total' => 'decimal:2',
            'grand_total' => 'decimal:2',
            'customer_snapshot' => 'array',
            'shipping_snapshot' => 'array',
            'placed_at' => 'datetime',
            'status_changed_at' => 'datetime',
        ];
    }

    public function customer(): BelongsTo
    {
        return $this->belongsTo(Customer::class);
    }

    public function items(): HasMany
    {
        return $this->hasMany(OrderItem::class);
    }

    public function governorate(): BelongsTo
    {
        return $this->belongsTo(ShippingGovernorate::class, 'shipping_governorate_id');
    }

    public function area(): BelongsTo
    {
        return $this->belongsTo(ShippingArea::class, 'shipping_area_id');
    }
}
