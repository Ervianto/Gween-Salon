
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('payroll_settings', function (Blueprint $table) {
            $table->id();

            // Potongan Alpa per hari
            $table->decimal('absence_deduction', 15, 2)->default(0);

            // Potongan Izin per hari
            $table->decimal('permission_deduction', 15, 2)->default(0);

            // Status pengaturan
            $table->boolean('is_active')->default(true);

            // User yang terakhir mengubah pengaturan
            $table->foreignId('updated_by')
                ->nullable()
                ->constrained('users')
                ->nullOnDelete();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('payroll_settings');
    }
};
