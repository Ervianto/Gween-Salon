<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class StylistCommissionPayoutItem extends Model
{
    protected $fillable = [
        'stylist_commission_payout_id',
        'stylist_commission_id',
        'amount',
    ];

    protected function casts(): array
    {
        return [
            'amount' => 'decimal:2',
        ];
    }

    public function payout(): BelongsTo
    {
        return $this->belongsTo(
            StylistCommissionPayout::class,
            'stylist_commission_payout_id'
        );
    }

    public function commission(): BelongsTo
    {
        return $this->belongsTo(
            StylistCommission::class,
            'stylist_commission_id'
        );
    }
}
