<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class BookingItemEmployee extends Model
{
    protected $fillable = [
        'booking_item_id',
        'employee_id',
        'sort_order',
        'notes',
    ];

    protected function casts(): array
    {
        return [
            'sort_order' => 'integer',
        ];
    }

    // Item layanan yang ditangani.
    public function bookingItem(): BelongsTo
    {
        return $this->belongsTo(BookingItem::class);
    }

    // Karyawan / stylist.
    public function employee(): BelongsTo
    {
        return $this->belongsTo(Employee::class);
    }
}