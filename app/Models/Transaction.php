<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Transaction extends Model
{
    protected $fillable = [
        'transaction_number',
        'booking_id',
        'customer_id',
        'customer_name',
        'customer_phone',
        'transaction_date',
        'status',
        'subtotal',
        'discount_amount',
        'total_amount',
        'booking_dp_amount',
        'notes',
        'paid_at',
        'created_by',
    ];

    protected function casts(): array
    {
        return [
            'transaction_date' => 'datetime',
            'paid_at' => 'datetime',
            'subtotal' => 'decimal:2',
            'discount_amount' => 'decimal:2',
            'total_amount' => 'decimal:2',
            'booking_dp_amount' => 'decimal:2',
        ];
    }

    public function booking(): BelongsTo
    {
        return $this->belongsTo(Booking::class);
    }

    public function customer(): BelongsTo
    {
        return $this->belongsTo(Customer::class);
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function items(): HasMany
    {
        return $this->hasMany(TransactionItem::class);
    }

    public function payments(): HasMany
    {
        return $this->hasMany(TransactionPayment::class);
    }

    public function commissions(): HasMany
    {
        return $this->hasMany(StylistCommission::class);
    }

    public function latestPayment(): HasOne
    {
        return $this->hasOne(TransactionPayment::class)->latestOfMany();
    }

    public function getRemainingAmountAttribute(): float
    {
        return max(
            0,
            (float) $this->total_amount
            - (float) $this->booking_dp_amount
            - (float) $this->payments()->sum('amount')
        );
    }
}
