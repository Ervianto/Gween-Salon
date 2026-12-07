
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('service_prices', function (Blueprint $table) {
            $table->id();

            $table->foreignId('service_id')
                ->constrained('services')
                ->cascadeOnDelete();

            // Harga khusus Owner atau Stylist.
            $table->enum('price_tier', ['owner', 'stylist']);

            // none digunakan untuk layanan yang tidak memakai
            // variasi panjang rambut.
            $table->enum('hair_length', [
                'none',
                'short',
                'medium',
                'long',
            ])->default('none');

            $table->decimal('price', 15, 2)->default(0);

            $table->timestamps();

            $table->unique(
                ['service_id', 'price_tier', 'hair_length'],
                'service_price_unique'
            );
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('service_prices');
    }
};
