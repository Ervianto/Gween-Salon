<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Tambahkan informasi komisi pada rincian payroll
        Schema::table('payroll_items', function (Blueprint $table) {
            $table->decimal('commission_amount', 15, 2)
                ->default(0)
                ->after('basic_salary');

            $table->unsignedInteger('commission_count')
                ->default(0)
                ->after('commission_amount');
        });

        // Hubungkan komisi dengan rincian payroll
        Schema::table('stylist_commissions', function (Blueprint $table) {
            $table->foreignId('payroll_item_id')
                ->nullable()
                ->after('employee_id')
                ->constrained('payroll_items')
                ->nullOnDelete();
        });
    }

    public function down(): void
    {
        Schema::table('stylist_commissions', function (Blueprint $table) {
            $table->dropForeign(['payroll_item_id']);
            $table->dropColumn('payroll_item_id');
        });

        Schema::table('payroll_items', function (Blueprint $table) {
            $table->dropColumn([
                'commission_amount',
                'commission_count',
            ]);
        });
    }
};