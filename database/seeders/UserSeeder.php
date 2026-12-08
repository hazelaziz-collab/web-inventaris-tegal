<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        $users = [
            [
                'name' => 'Administrator Inventaris',
                'email' => 'admin@inventaris.test',
                'password' => 'admin123',
                'role' => 'admin',
                'jabatan' => 'Pengelola Aset Bagian Umum',
                'telepon' => '0812-3456-7890',
                'is_active' => true,
            ],
            [
                'name' => 'Petugas Pemantau',
                'email' => 'user@inventaris.test',
                'password' => 'user123',
                'role' => 'user',
                'jabatan' => 'Staf Bagian Umum',
                'telepon' => '0813-2222-3333',
                'is_active' => true,
            ],
            [
                'name' => 'Sekretaris Dinas',
                'email' => 'sekretaris@inventaris.test',
                'password' => 'password123',
                'role' => 'user',
                'jabatan' => 'Sekretaris',
                'telepon' => '0815-7777-8888',
                'is_active' => true,
            ],
            [
                'name' => 'Bendahara Barang',
                'email' => 'bendahara@inventaris.test',
                'password' => 'password123',
                'role' => 'user',
                'jabatan' => 'Bendahara Barang',
                'telepon' => '0817-9999-0000',
                'is_active' => true,
            ],
        ];

        foreach ($users as $user) {
            User::updateOrCreate(['email' => $user['email']], $user);
        }
    }
}
