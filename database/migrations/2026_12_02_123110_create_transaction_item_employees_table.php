
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('transaction_item_employees', function (Blueprint $table) {
            $table->id();

            $table->foreignId('transaction_item_id')
                ->constrained('transaction_items')
                ->cascadeOnDelete();

            $table->foreignId('employee_id')
                ->constrained('employees')
                ->restrictOnDelete();

            // Urutan stylist yang menangani layanan
            $table->unsignedInteger('sort_order')->default(1);

            // Catatan pembagian pekerjaan
            $table->text('notes')->nullable();

            $table->timestamps();

            // Stylist yang sama tidak boleh tercatat dua kali
            // pada satu item layanan.
            $table->unique(
                ['transaction_item_id', 'employee_id'],
                'transaction_item_employee_unique'
            );

            $table->index('employee_id');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('transaction_item_employees');
    }
};
