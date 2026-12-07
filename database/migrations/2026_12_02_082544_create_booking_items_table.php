<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('booking_items', function (Blueprint $table) {
            $table->id();

            $table->foreignId('booking_id')
                ->constrained('bookings')
                ->cascadeOnDelete();

            // Referensi master layanan dan harga
            $table->foreignId('service_id')
                ->nullable()
                ->constrained('services')
                ->nullOnDelete();

            $table->foreignId('service_price_id')
                ->nullable()
                ->constrained('service_prices')
                ->nullOnDelete();

            // Snapshot layanan saat booking dibuat
            $table->string('service_name', 150);

            $table->enum('price_tier', ['owner', 'stylist'])
                ->default('stylist');

            $table->enum('hair_length', [
                'none',
                'short',
                'medium',
                'long',
            ])->default('none');

            $table->unsignedInteger('duration_minutes')->default(30);

            $table->unsignedInteger('quantity')->default(1);

            $table->decimal('unit_price', 15, 2)->default(0);
            $table->decimal('subtotal', 15, 2)->default(0);

            $table->text('notes')->nullable();

            $table->timestamps();

            $table->index('service_id');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('booking_items');
    }
};