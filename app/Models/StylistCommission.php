<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;

class StylistCommission extends Model
{
    protected $fillable = [
        'transaction_id',
        'transaction_item_id',
        'employee_id',
        'commission_rate',
        'commission_base',
        'commission_amount',
        'status',
        'paid_at',
    ];

    protected function casts(): array
    {
        return [
            'commission_rate' => 'decimal:2',
            'commission_base' => 'decimal:2',
            'commission_amount' => 'decimal:2',
            'paid_at' => 'datetime',
        ];
    }

    public function transaction(): BelongsTo
    {
        return $this->belongsTo(Transaction::class);
    }

    public function transactionItem(): BelongsTo
    {
        return $this->belongsTo(TransactionItem::class);
    }

    public function employee(): BelongsTo
    {
        return $this->belongsTo(Employee::class);
    }

    public function payoutItem(): HasOne
    {
        return $this->hasOne(StylistCommissionPayoutItem::class);
    }
    public function payrollItem()
    {
        return $this->belongsTo(PayrollItem::class);
    }
}
