<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class BookingItem extends Model
{
    protected $fillable = [
        'booking_id',
        'service_id',
        'service_price_id',
        'service_name',
        'price_tier',
        'hair_length',
        'duration_minutes',
        'quantity',
        'unit_price',
        'subtotal',
        'notes',
    ];

    protected function casts(): array
    {
        return [
            'duration_minutes' => 'integer',
            'quantity' => 'integer',
            'unit_price' => 'decimal:2',
            'subtotal' => 'decimal:2',
        ];
    }

    // Booking induk.
    public function booking(): BelongsTo
    {
        return $this->belongsTo(Booking::class);
    }

    // Master layanan.
    public function service(): BelongsTo
    {
        return $this->belongsTo(Service::class);
    }

    // Harga layanan yang digunakan.
    public function servicePrice(): BelongsTo
    {
        return $this->belongsTo(ServicePrice::class);
    }

    // Stylist yang menangani layanan.
    public function employees(): HasMany
    {
        return $this->hasMany(BookingItemEmployee::class);
    }
}