<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class PayrollItem extends Model
{
    protected $fillable = [
        'payroll_id',
        'employee_id',
        'basic_salary',
        'commission_amount',
        'commission_count',
        'absence_deduction_rate',
        'permission_deduction_rate',
        'total_work_days',
        'present_days',
        'late_days',
        'absence_days',
        'permission_days',
        'sick_days',
        'leave_days',
        'absence_deduction_total',
        'permission_deduction_total',
        'allowances',
        'bonuses',
        'loan_deduction',
        'other_deductions',
        'total_deductions',
        'net_salary',
        'notes',
    ];

    protected function casts(): array
    {
        return [
            'basic_salary' => 'decimal:2',
            'absence_deduction_rate' => 'decimal:2',
            'permission_deduction_rate' => 'decimal:2',
            'absence_deduction_total' => 'decimal:2',
            'permission_deduction_total' => 'decimal:2',
            'allowances' => 'decimal:2',
            'bonuses' => 'decimal:2',
            'loan_deduction' => 'decimal:2',
            'other_deductions' => 'decimal:2',
            'total_deductions' => 'decimal:2',
            'net_salary' => 'decimal:2',
            'commission_amount' => 'decimal:2',
            'commission_count' => 'integer',
        ];
    }

    public function payroll(): BelongsTo
    {
        return $this->belongsTo(Payroll::class);
    }

    public function employee(): BelongsTo
    {
        return $this->belongsTo(Employee::class);
    }

    public function components(): HasMany
    {
        return $this->hasMany(PayrollItemComponent::class);
    }

    public function payments(): HasMany
    {
        return $this->hasMany(PayrollPayment::class);
    }
    public function commissions(): HasMany
    {
        return $this->hasMany(StylistCommission::class);
    }
}