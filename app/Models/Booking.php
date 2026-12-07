<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Booking extends Model
{
    protected $fillable = [
        'booking_code',
        'queue_number',
        'booking_type',
        'customer_id',
        'customer_name',
        'customer_phone',
        'booking_date',
        'start_time',
        'end_time',
        'arrived_at',
        'started_at',
        'completed_at',
        'status',
        'subtotal',
        'discount_amount',
        'total_amount',
        'deposit_amount',
        'notes',
        'cancellation_reason',
        'created_by',
    ];

    protected function casts(): array
    {
        return [
            'booking_date' => 'date',
            'arrived_at' => 'datetime',
            'started_at' => 'datetime',
            'completed_at' => 'datetime',
            'subtotal' => 'decimal:2',
            'discount_amount' => 'decimal:2',
            'total_amount' => 'decimal:2',
            'deposit_amount' => 'decimal:2',
        ];
    }

    // Relasi ke pelanggan (opsional).
    public function customer(): BelongsTo
    {
        return $this->belongsTo(Customer::class);
    }

    // Relasi ke petugas yang membuat booking.
    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    // Daftar layanan dalam booking.
    public function items(): HasMany
    {
        return $this->hasMany(BookingItem::class);
    }

    // Riwayat pembayaran booking.
    public function payments(): HasMany
    {
        return $this->hasMany(BookingPayment::class);
    }

    // Total pembayaran DP yang tercatat.
    public function getTotalPaidAttribute(): float
    {
        return (float) $this->payments()->sum('amount');
    }

    // Sisa pembayaran booking.
    public function getRemainingPaymentAttribute(): float
    {
        return max(
            0,
            (float) $this->total_amount - $this->total_paid
        );
    }

    // Label jenis kedatangan.
    public function getBookingTypeLabelAttribute(): string
    {
        return match ($this->booking_type) {
            'booking' => 'Booking',
            'walk_in' => 'Walk-In',
            default => 'Tidak diketahui',
        };
    }

    // Label status antrean.
    public function getStatusLabelAttribute(): string
    {
        return match ($this->status) {
            'upcoming' => 'Menunggu',
            'in_progress' => 'Sedang Dikerjakan',
            'completed' => 'Selesai',
            'cancelled' => 'Dibatalkan',
            'no_show' => 'Tidak Hadir',
            default => 'Tidak diketahui',
        };
    }
}