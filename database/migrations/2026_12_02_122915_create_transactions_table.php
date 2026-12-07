
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('transactions', function (Blueprint $table) {
            $table->id();

            // Nomor transaksi
            $table->string('transaction_number', 40)->unique();

            // Relasi booking jika transaksi berasal dari booking
            $table->foreignId('booking_id')
                ->nullable()
                ->unique()
                ->constrained('bookings')
                ->restrictOnDelete();

            // Pelanggan opsional
            $table->foreignId('customer_id')
                ->nullable()
                ->constrained('customers')
                ->nullOnDelete();

            // Informasi transaksi
            $table->dateTime('transaction_date');

            $table->enum('status', [
                'pending',
                'paid',
                'cancelled',
            ])->default('pending');

            // Ringkasan nominal
            $table->decimal('subtotal', 15, 2)->default(0);
            $table->decimal('discount_amount', 15, 2)->default(0);
            $table->decimal('total_amount', 15, 2)->default(0);

            // DP booking yang diperhitungkan saat checkout
            $table->decimal('booking_dp_amount', 15, 2)->default(0);

            $table->text('notes')->nullable();

            $table->timestamp('paid_at')->nullable();

            $table->foreignId('created_by')
                ->nullable()
                ->constrained('users')
                ->nullOnDelete();

            $table->timestamps();

            $table->index(['transaction_date', 'status']);
            $table->index('customer_id');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('transactions');
    }
};
