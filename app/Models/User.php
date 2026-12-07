<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Spatie\Permission\Traits\HasRoles;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\Relations\HasMany;


class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable, HasRoles;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'username',
        'email',
        'password',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    public function employee(): HasOne
    {
        return $this->hasOne(Employee::class);
    }

    public function stockMovements(): HasMany
    {
        return $this->hasMany(StockMovement::class, 'created_by');
    }

    public function expenses(): HasMany
    {
        return $this->hasMany(Expense::class, 'created_by');
    }
    public function assignedWorkSchedules(): HasMany
    {
        return $this->hasMany(EmployeeWorkSchedule::class, 'assigned_by');
    }

    public function correctedAttendances(): HasMany
    {
        return $this->hasMany(Attendance::class, 'corrected_by');
    }

    public function attendanceAudits(): HasMany
    {
        return $this->hasMany(AttendanceAudit::class, 'changed_by');
    }

    public function createdPayrolls()
    {
        return $this->hasMany(Payroll::class, 'created_by');
    }

    public function payrollPayments()
    {
        return $this->hasMany(PayrollPayment::class, 'paid_by');
    }

    public function updatedPayrollSettings()
    {
        return $this->hasMany(PayrollSetting::class, 'updated_by');
    }

    public function auditLogs(): HasMany
    {
        return $this->hasMany(AuditLog::class);
    }
}
