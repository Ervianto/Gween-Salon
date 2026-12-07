<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('booking_item_employees', function (Blueprint $table) {
            $table->id();

            $table->foreignId('booking_item_id')
                ->constrained('booking_items')
                ->cascadeOnDelete();

            $table->foreignId('employee_id')
                ->constrained('employees')
                ->restrictOnDelete();

            // Urutan penugasan stylist
            $table->unsignedInteger('sort_order')->default(1);

            // Catatan pekerjaan stylist
            $table->text('notes')->nullable();

            $table->timestamps();

            $table->unique(
                ['booking_item_id', 'employee_id'],
                'booking_item_employee_unique'
            );

            $table->index('employee_id');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('booking_item_employees');
    }
};