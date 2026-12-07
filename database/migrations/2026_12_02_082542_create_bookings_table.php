<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('bookings', function (Blueprint $table) {
            $table->id();

            // Nomor booking dan antrean
            $table->string('booking_code', 30)->unique();
            $table->unsignedInteger('queue_number')->nullable();

            // Booking atau pelanggan datang langsung
            $table->enum('booking_type', ['booking', 'walk_in'])
                ->default('booking');

            // Pelanggan opsional
            $table->foreignId('customer_id')
                ->nullable()
                ->constrained('customers')
                ->nullOnDelete();

            // Snapshot identitas jika pelanggan tidak terdaftar
            $table->string('customer_name', 150)->nullable();
            $table->string('customer_phone', 20)->nullable();

            // Jadwal dan waktu pelayanan
            $table->date('booking_date');
            $table->time('start_time')->nullable();
            $table->time('end_time')->nullable();

            $table->timestamp('arrived_at')->nullable();
            $table->timestamp('started_at')->nullable();
            $table->timestamp('completed_at')->nullable();

            // Status antrean
            $table->enum('status', [
                'upcoming',
                'in_progress',
                'completed',
                'cancelled',
                'no_show',
            ])->default('upcoming');

            // Informasi pembayaran
            $table->decimal('subtotal', 15, 2)->default(0);
            $table->decimal('discount_amount', 15, 2)->default(0);
            $table->decimal('total_amount', 15, 2)->default(0);
            $table->decimal('deposit_amount', 15, 2)->default(0);

            $table->text('notes')->nullable();
            $table->text('cancellation_reason')->nullable();

            // Petugas yang membuat booking
            $table->foreignId('created_by')
                ->nullable()
                ->constrained('users')
                ->nullOnDelete();

            $table->timestamps();

            $table->unique(
                ['booking_date', 'queue_number'],
                'booking_date_queue_unique'
            );

            $table->index(['booking_date', 'status']);
            $table->index(['customer_id', 'booking_date']);
            $table->index('booking_type');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('bookings');
    }
};