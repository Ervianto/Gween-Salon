
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('payroll_item_components', function (Blueprint $table) {
            $table->id();

            // Relasi detail payroll karyawan
            $table->foreignId('payroll_item_id')
                ->constrained('payroll_items')
                ->cascadeOnDelete();

            // Jenis komponen
            $table->enum('component_type', [
                'allowance',
                'bonus',
                'loan',
                'deduction',
            ]);

            // Nama komponen
            $table->string('component_name', 150);

            // Nominal komponen
            $table->decimal('amount', 15, 2)->default(0);

            // Keterangan tambahan
            $table->text('notes')->nullable();

            $table->timestamps();

            $table->index('component_type');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('payroll_item_components');
    }
};
