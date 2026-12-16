<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Akun demo dengan password lemah hanya untuk pengembangan/tes.
        // Jangan pernah menanamkannya di server produksi.
        if (app()->environment('production')) {
            return;
        }

        $this->call([
            UserSeeder::class,
            CategorySeeder::class,
            LocationSeeder::class,
            SupplierSeeder::class,
            ItemSeeder::class,
        ]);
    }
}
