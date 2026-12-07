
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('payrolls', function (Blueprint $table) {
            $table->id();

            // Nomor penggajian
            $table->string('payroll_number', 50)->unique();

            // Nama periode penggajian
            $table->string('period_name', 100);

            // Rentang tanggal penggajian
            $table->date('date_from');
            $table->date('date_to');

            // Tanggal pembayaran gaji
            $table->date('payment_date')->nullable();

            // Status penggajian
            $table->enum('status', [
                'draft',
                'processed',
                'paid',
            ])->default('draft');

            // Total seluruh gaji
            $table->decimal('total_basic_salary', 15, 2)->default(0);
            $table->decimal('total_allowances', 15, 2)->default(0);
            $table->decimal('total_bonuses', 15, 2)->default(0);
            $table->decimal('total_deductions', 15, 2)->default(0);
            $table->decimal('total_net_salary', 15, 2)->default(0);

            // Catatan
            $table->text('notes')->nullable();

            // Pembuat penggajian
            $table->foreignId('created_by')
                ->nullable()
                ->constrained('users')
                ->nullOnDelete();

            $table->timestamps();

            $table->index(['date_from', 'date_to']);
            $table->index('status');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('payrolls');
    }
};
