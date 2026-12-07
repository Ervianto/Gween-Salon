
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('stylist_commission_payout_items', function (Blueprint $table) {
            $table->id();

            $table->unsignedBigInteger('stylist_commission_payout_id');
            $table->unsignedBigInteger('stylist_commission_id');

            $table->decimal('amount', 15, 2);

            $table->timestamps();

            // Foreign key dengan nama pendek
            $table->foreign(
                'stylist_commission_payout_id',
                'scp_items_payout_fk'
            )->references('id')
                ->on('stylist_commission_payouts')
                ->restrictOnDelete();

            $table->foreign(
                'stylist_commission_id',
                'scp_items_commission_fk'
            )->references('id')
                ->on('stylist_commissions')
                ->restrictOnDelete();

            // Satu komisi hanya boleh dibayarkan satu kali
            $table->unique(
                'stylist_commission_id',
                'scp_item_commission_unique'
            );

            $table->index(
                'stylist_commission_payout_id',
                'scp_item_payout_index'
            );
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('stylist_commission_payout_items');
    }
};
