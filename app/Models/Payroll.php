<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Payroll extends Model
{
    protected $fillable = [
        'payroll_number',
        'period_name',
        'date_from',
        'date_to',
        'payment_date',
        'status',
        'total_basic_salary',
        'total_allowances',
        'total_bonuses',
        'total_deductions',
        'total_net_salary',
        'notes',
        'created_by',
    ];

    protected function casts(): array
    {
        return [
            'date_from' => 'date',
            'date_to' => 'date',
            'payment_date' => 'date',
            'total_basic_salary' => 'decimal:2',
            'total_allowances' => 'decimal:2',
            'total_bonuses' => 'decimal:2',
            'total_deductions' => 'decimal:2',
            'total_net_salary' => 'decimal:2',
        ];
    }

    public function items(): HasMany
    {
        return $this->hasMany(PayrollItem::class);
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }
}