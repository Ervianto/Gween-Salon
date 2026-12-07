
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('payroll_items', function (Blueprint $table) {
            $table->id();

            // Relasi payroll
            $table->foreignId('payroll_id')
                ->constrained('payrolls')
                ->cascadeOnDelete();

            // Relasi karyawan
            $table->foreignId('employee_id')
                ->constrained('employees')
                ->restrictOnDelete();

            // Snapshot data gaji pokok
            $table->decimal('basic_salary', 15, 2)->default(0);

            // Snapshot aturan potongan
            $table->decimal('absence_deduction_rate', 15, 2)->default(0);
            $table->decimal('permission_deduction_rate', 15, 2)->default(0);

            // Rekap absensi
            $table->unsignedInteger('total_work_days')->default(0);
            $table->unsignedInteger('present_days')->default(0);
            $table->unsignedInteger('late_days')->default(0);
            $table->unsignedInteger('absence_days')->default(0);
            $table->unsignedInteger('permission_days')->default(0);
            $table->unsignedInteger('sick_days')->default(0);
            $table->unsignedInteger('leave_days')->default(0);

            // Total potongan berdasarkan absensi
            $table->decimal('absence_deduction_total', 15, 2)->default(0);
            $table->decimal('permission_deduction_total', 15, 2)->default(0);

            // Komponen tambahan pendapatan
            $table->decimal('allowances', 15, 2)->default(0);
            $table->decimal('bonuses', 15, 2)->default(0);

            // Potongan tambahan
            $table->decimal('loan_deduction', 15, 2)->default(0);
            $table->decimal('other_deductions', 15, 2)->default(0);

            // Total potongan dan gaji bersih
            $table->decimal('total_deductions', 15, 2)->default(0);
            $table->decimal('net_salary', 15, 2)->default(0);

            // Catatan
            $table->text('notes')->nullable();

            $table->timestamps();

            // Satu karyawan hanya satu kali dalam satu payroll
            $table->unique(['payroll_id', 'employee_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('payroll_items');
    }
};
