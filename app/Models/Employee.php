<?php

namespace App\Models;


use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Employee extends Model
{
    protected $fillable = [
        'user_id',
        'employee_code',
        'phone',
        'address',
        'position',
        'basic_salary',
        'commission_type',
        'commission_value',
        'hire_date',
        'status',
    ];

    protected function casts(): array
    {
        return [
            'basic_salary' => 'decimal:2',
            'commission_value' => 'decimal:2',
            'hire_date' => 'date',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function bookingAssignments(): HasMany
    {
        return $this->hasMany(BookingItemEmployee::class);
    }

    public function commissions(): HasMany
    {
        return $this->hasMany(StylistCommission::class);
    }

    public function commissionPayouts(): HasMany
    {
        return $this->hasMany(StylistCommissionPayout::class);
    }
    public function workSchedules(): HasMany
    {
        return $this->hasMany(EmployeeWorkSchedule::class);
    }

    public function attendances(): HasMany
    {
        return $this->hasMany(Attendance::class);
    }

    public function payrollItems()
    {
        return $this->hasMany(PayrollItem::class);
    }
}