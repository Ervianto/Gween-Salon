<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class TransactionItem extends Model
{
    protected $fillable = [
        'transaction_id',
        'item_type',
        'service_id',
        'service_price_id',
        'product_id',
        'item_name',
        'quantity',
        'unit_price',
        'unit_cost',
        'discount_amount',
        'subtotal',
        'price_tier',
        'hair_length',
        'duration_minutes',
        'unit',
        'notes',
    ];

    protected function casts(): array
    {
        return [
            'quantity' => 'integer',
            'unit_price' => 'decimal:2',
            'unit_cost' => 'decimal:2',
            'discount_amount' => 'decimal:2',
            'subtotal' => 'decimal:2',
            'duration_minutes' => 'integer',
        ];
    }

    public function transaction(): BelongsTo
    {
        return $this->belongsTo(Transaction::class);
    }

    public function service(): BelongsTo
    {
        return $this->belongsTo(Service::class);
    }

    public function servicePrice(): BelongsTo
    {
        return $this->belongsTo(ServicePrice::class);
    }

    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }

    public function employees(): HasMany
    {
        return $this->hasMany(TransactionItemEmployee::class);
    }

    public function commissions(): HasMany
    {
        return $this->hasMany(StylistCommission::class);
    }
}
