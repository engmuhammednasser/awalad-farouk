<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ShippingArea extends Model
{
    protected $guarded = [];

    protected function casts(): array
    {
        return [
            'shipping_cost' => 'decimal:2',
            'delivery_days_min' => 'integer',
            'delivery_days_max' => 'integer',
            'is_active' => 'boolean',
        ];
    }

    public function governorate(): BelongsTo
    {
        return $this->belongsTo(ShippingGovernorate::class, 'shipping_governorate_id');
    }
}
