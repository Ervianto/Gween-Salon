
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('payroll_payments', function (Blueprint $table) {
            $table->id();

            // Relasi detail gaji karyawan
            $table->foreignId('payroll_item_id')
                ->constrained('payroll_items')
                ->restrictOnDelete();

            // Nomor pembayaran
            $table->string('payment_number', 50)->unique();

            // Tanggal pembayaran
            $table->date('payment_date');

            // Nominal yang dibayarkan
            $table->decimal('amount', 15, 2);

            // Metode pembayaran
            $table->enum('payment_method', [
                'cash',
                'transfer',
                'qris',
                'debit',
                'credit',
            ]);

            // Nomor referensi transaksi
            $table->string('reference_number', 100)->nullable();

            // Catatan pembayaran
            $table->text('notes')->nullable();

            // User yang memproses pembayaran
            $table->foreignId('paid_by')
                ->nullable()
                ->constrained('users')
                ->nullOnDelete();

            $table->timestamps();

            $table->index('payment_date');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('payroll_payments');
    }
};
