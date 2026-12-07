
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('services', function (Blueprint $table) {
            $table->id();

            $table->foreignId('service_category_id')
                ->constrained('service_categories')
                ->restrictOnDelete();

            $table->string('name', 150);
            $table->text('description')->nullable();

            // Estimasi durasi pengerjaan dalam menit.
            $table->unsignedInteger('duration_minutes')->default(30);

            // Pengaturan komisi per layanan.
            $table->enum('commission_type', ['percentage', 'fixed'])
                ->default('percentage');

            $table->decimal('commission_value', 15, 2)->default(0);

            $table->boolean('is_active')->default(true);

            $table->timestamps();

            $table->index('name');
            $table->index('is_active');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('services');
    }
};
