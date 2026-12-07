
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('attendances', function (Blueprint $table) {
            $table->id();

            // Karyawan dan jadwal kerja
            $table->foreignId('employee_id')
                ->constrained('employees')
                ->restrictOnDelete();

            $table->foreignId('employee_work_schedule_id')
                ->nullable()
                ->constrained('employee_work_schedules')
                ->nullOnDelete();

            // Tanggal dan waktu absensi
            $table->date('attendance_date');

            $table->dateTime('check_in_at')->nullable();
            $table->dateTime('check_out_at')->nullable();

            // Status kehadiran
            $table->enum('status', [
                'present',
                'late',
                'permission',
                'sick',
                'leave',
                'absent',
            ])->default('present');

            // Keterangan karyawan
            $table->text('employee_notes')->nullable();

            // Informasi koreksi Owner
            $table->text('correction_reason')->nullable();

            $table->foreignId('corrected_by')
                ->nullable()
                ->constrained('users')
                ->nullOnDelete();

            $table->dateTime('corrected_at')->nullable();

            $table->timestamps();

            // Satu catatan absensi per karyawan per tanggal
            $table->unique(
                ['employee_id', 'attendance_date'],
                'attendance_employee_date_unique'
            );

            $table->index('attendance_date');
            $table->index('status');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('attendances');
    }
};
