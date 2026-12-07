
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('stylist_commission_payouts', function (Blueprint $table) {
            $table->id();

            // Nomor pembayaran komisi
            $table->string('payout_number', 50)->unique();

            // Stylist yang menerima pembayaran
            $table->foreignId('employee_id')
                ->constrained('employees')
                ->restrictOnDelete();

            // Total komisi yang dibayarkan
            $table->decimal('total_amount', 15, 2)->default(0);

            // Metode pembayaran
            $table->enum('payment_method', [
                'cash',
                'transfer',
                'qris',
                'debit',
                'credit',
            ]);

            // Informasi pembayaran
            $table->timestamp('paid_at');
            $table->text('notes')->nullable();

            // User yang memproses pembayaran
            $table->foreignId('processed_by')
                ->nullable()
                ->constrained('users')
                ->nullOnDelete();

            $table->timestamps();

            $table->index(['employee_id', 'paid_at']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('stylist_commission_payouts');
    }
};
