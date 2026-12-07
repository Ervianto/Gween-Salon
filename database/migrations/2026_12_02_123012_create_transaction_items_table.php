
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('transaction_items', function (Blueprint $table) {
            $table->id();

            $table->foreignId('transaction_id')
                ->constrained('transactions')
                ->cascadeOnDelete();

            // Jenis item: layanan atau produk
            $table->enum('item_type', [
                'service',
                'product',
            ]);

            // Relasi master data
            $table->foreignId('service_id')
                ->nullable()
                ->constrained('services')
                ->nullOnDelete();

            $table->foreignId('service_price_id')
                ->nullable()
                ->constrained('service_prices')
                ->nullOnDelete();

            $table->foreignId('product_id')
                ->nullable()
                ->constrained('products')
                ->nullOnDelete();

            // Snapshot nama item saat transaksi
            $table->string('item_name');

            // Snapshot harga dan jumlah
            $table->unsignedInteger('quantity')->default(1);
            $table->decimal('unit_price', 15, 2)->default(0);
            $table->decimal('discount_amount', 15, 2)->default(0);
            $table->decimal('subtotal', 15, 2)->default(0);

            // Informasi khusus layanan
            $table->enum('price_tier', [
                'owner',
                'stylist',
            ])->nullable();

            $table->enum('hair_length', [
                'none',
                'short',
                'medium',
                'long',
            ])->nullable();

            $table->unsignedInteger('duration_minutes')
                ->nullable();

            // Informasi khusus produk
            $table->string('unit', 50)->nullable();

            $table->text('notes')->nullable();

            $table->timestamps();

            $table->index(['transaction_id', 'item_type']);
            $table->index('service_id');
            $table->index('product_id');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('transaction_items');
    }
};
