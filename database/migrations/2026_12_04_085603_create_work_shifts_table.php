
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('work_shifts', function (Blueprint $table) {
            $table->id();

            $table->string('code', 30)->unique();
            $table->string('name', 100);

            $table->time('start_time');
            $table->time('end_time');

            $table->boolean('is_active')->default(true);

            $table->timestamps();
        });

        // Data awal shift Gween Salon
        DB::table('work_shifts')->insert([
            [
                'code' => 'SHIFT_1',
                'name' => 'Shift 1',
                'start_time' => '09:00:00',
                'end_time' => '14:30:00',
                'is_active' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'code' => 'SHIFT_2',
                'name' => 'Shift 2',
                'start_time' => '14:30:00',
                'end_time' => '20:00:00',
                'is_active' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }

    public function down(): void
    {
        Schema::dropIfExists('work_shifts');
    }
};
