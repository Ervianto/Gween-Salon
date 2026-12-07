<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PayrollSetting extends Model
{
    protected $fillable = [
        'absence_deduction',
        'permission_deduction',
        'is_active',
        'updated_by',
    ];

    protected function casts(): array
    {
        return [
            'absence_deduction' => 'decimal:2',
            'permission_deduction' => 'decimal:2',
            'is_active' => 'boolean',
        ];
    }

    public function updatedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'updated_by');
    }
}