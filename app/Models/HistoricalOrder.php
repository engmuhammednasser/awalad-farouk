<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use LogicException;

class HistoricalOrder extends Model
{
    protected $guarded = [];

    private static bool $allowReadonlyWrites = false;

    protected static function booted(): void
    {
        static::updating(function (self $order): void {
            if ($order->is_historical && $order->is_readonly && ! self::$allowReadonlyWrites) {
                throw new LogicException('Historical WooCommerce orders are read-only.');
            }
        });

        static::deleting(function (self $order): void {
            if ($order->is_historical && $order->is_readonly && ! self::$allowReadonlyWrites) {
                throw new LogicException('Historical WooCommerce orders are read-only.');
            }
        });
    }

    protected function casts(): array
    {
        return [
            'is_historical' => 'boolean',
            'is_readonly' => 'boolean',
            'is_visible_to_customer' => 'boolean',
            'is_partially_imported' => 'boolean',
            'shipping_fee' => 'decimal:2',
            'subtotal' => 'decimal:2',
            'discount_total' => 'decimal:2',
            'grand_total' => 'decimal:2',
            'ordered_at' => 'datetime',
            'raw_meta' => 'array',
        ];
    }

    public static function allowReadonlyWrites(callable $callback): mixed
    {
        $previous = self::$allowReadonlyWrites;
        self::$allowReadonlyWrites = true;

        try {
            return $callback();
        } finally {
            self::$allowReadonlyWrites = $previous;
        }
    }

    public function customer(): BelongsTo
    {
        return $this->belongsTo(Customer::class);
    }

    public function items(): HasMany
    {
        return $this->hasMany(HistoricalOrderItem::class);
    }
}
