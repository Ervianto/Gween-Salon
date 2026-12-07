
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->string('username', 100)->nullable()->unique()->after('name');
        });

        // Membuat username untuk semua akun lama.
        $users = DB::table('users')->orderBy('id')->get();

        foreach ($users as $user) {
            $base = Str::slug($user->name, '.');

            if (empty($base)) {
                $base = 'user';
            }

            $username = $base;
            $counter = 2;

            while (
                DB::table('users')
                    ->where('username', $username)
                    ->exists()
            ) {
                $username = $base . $counter;
                $counter++;
            }

            DB::table('users')
                ->where('id', $user->id)
                ->update(['username' => $username]);
        }

        // Setelah semua akun memiliki username, jadikan wajib.
        Schema::table('users', function (Blueprint $table) {
            $table->string('username', 100)->nullable(false)->change();
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropUnique(['username']);
            $table->dropColumn('username');
        });
    }
};
