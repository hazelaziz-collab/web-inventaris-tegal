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
            $table->string('username', 40)->nullable()->after('name');
            $table->string('foto')->nullable()->after('telepon');
        });

        $demoUsernames = [
            'admin@inventaris.test' => 'artega.admin.4821',
            'user@inventaris.test' => 'artega.user.4822',
            'sekretaris@inventaris.test' => 'artega.sekretaris.4823',
            'bendahara@inventaris.test' => 'artega.bendahara.4824',
        ];

        DB::table('users')->orderBy('id')->get()->each(function ($user) use ($demoUsernames) {
            $username = $demoUsernames[$user->email] ?? $this->makeUsername($user->name);

            DB::table('users')->where('id', $user->id)->update(['username' => $username]);
        });

        Schema::table('users', function (Blueprint $table) {
            $table->unique('username');
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropUnique(['username']);
            $table->dropColumn(['username', 'foto']);
        });
    }

    private function makeUsername(string $name): string
    {
        $base = str_replace('-', '.', Str::slug($name)) ?: 'pengguna';

        do {
            $username = 'artega.'.$base.'.'.random_int(1000, 9999);
        } while (DB::table('users')->where('username', $username)->exists());

        return $username;
    }
};
