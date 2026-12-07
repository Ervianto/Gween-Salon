<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('employees', function (Blueprint $table) {
            $table->id();

            // Relasi akun login
            $table->foreignId('user_id')
                ->unique()
                ->constrained('users')
                ->restrictOnDelete();

            // Identitas karyawan
            $table->string('employee_code', 30)->unique();
            $table->string('phone', 20)->nullable();
            $table->text('address')->nullable();

            // Informasi pekerjaan
            $table->string('position', 50);
            $table->decimal('basic_salary', 15, 2)->default(0);

            // Pengaturan komisi
            $table->enum('commission_type', ['percentage', 'fixed'])
                ->default('percentage');

            $table->decimal('commission_value', 15, 2)->default(0);

            // Status dan tanggal kerja
            $table->date('hire_date')->nullable();
            $table->enum('status', ['active', 'inactive'])
                ->default('active');

            $table->timestamps();

            $table->index('position');
            $table->index('status');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('employees');
    }
};