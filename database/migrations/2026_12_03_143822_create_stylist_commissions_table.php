
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('stylist_commissions', function (Blueprint $table) {
            $table->id();

            // Relasi transaksi dan item layanan
            $table->foreignId('transaction_id')
                ->constrained('transactions')
                ->restrictOnDelete();

            $table->foreignId('transaction_item_id')
                ->constrained('transaction_items')
                ->restrictOnDelete();

            // Stylist penerima komisi
            $table->foreignId('employee_id')
                ->constrained('employees')
                ->restrictOnDelete();

            // Snapshot perhitungan komisi
            $table->decimal('commission_rate', 5, 2);
            $table->decimal('commission_base', 15, 2);
            $table->decimal('commission_amount', 15, 2);

            // Status pembayaran
            $table->enum('status', [
                'unpaid',
                'paid',
            ])->default('unpaid');

            $table->timestamp('paid_at')->nullable();

            $table->timestamps();

            // Satu stylist hanya boleh mendapat satu catatan
            // komisi untuk satu item transaksi.
            $table->unique(
                ['transaction_item_id', 'employee_id'],
                'stylist_commission_item_employee_unique'
            );

            $table->index(['employee_id', 'status']);
            $table->index('transaction_id');
            $table->index('paid_at');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('stylist_commissions');
    }
};
