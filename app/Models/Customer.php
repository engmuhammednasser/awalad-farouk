<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Customer extends Model
{
    protected $guarded = [];

    protected function casts(): array
    {
        return [
            'last_active_at' => 'datetime',
            'registered_at' => 'datetime',
        ];
    }

    public function historicalOrders(): HasMany
    {
        return $this->hasMany(HistoricalOrder::class);
    }

    public function orders(): HasMany
    {
        return $this->hasMany(Order::class);
    }
}
