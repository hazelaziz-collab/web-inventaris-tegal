<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        // Akun dengan password demo tidak boleh pernah dibuat di produksi.
        if (app()->environment('production')) {
            return;
        }

        $users = [
            [
                'name' => 'Administrator Inventaris',
                'username' => 'artega.admin.4821',
                'email' => 'admin@inventaris.test',
                'password' => 'admin123',
                'role' => 'admin',
                'nip' => '198203152006041002',
                'status_pegawai' => 'pns',
                'golongan' => 'III/c',
                'jabatan' => 'Pengelola Aset Bagian Umum',
                'unit_kerja' => 'Sekretariat Dinas',
                'tmt' => '2015-01-01',
                'jenis_kelamin' => 'L',
                'tempat_lahir' => 'Tegal',
                'tanggal_lahir' => '1982-03-15',
                'alamat' => 'Jl. Ahmad Yani No. 12, Tegal',
                'telepon' => '0812-3456-7890',
                'is_active' => true,
            ],
            [
                'name' => 'Petugas Pemantau',
                'username' => 'artega.user.4822',
                'email' => 'user@inventaris.test',
                'password' => 'user123',
                'role' => 'user',
                'nip' => '198807202010011003',
                'status_pegawai' => 'pns',
                'golongan' => 'III/a',
                'jabatan' => 'Staf Bagian Umum',
                'unit_kerja' => 'Bagian Umum',
                'tmt' => '2018-04-01',
                'jenis_kelamin' => 'L',
                'tempat_lahir' => 'Slawi',
                'tanggal_lahir' => '1988-07-20',
                'alamat' => 'Jl. Merdeka No. 8, Slawi',
                'telepon' => '0813-2222-3333',
                'is_active' => true,
            ],
            [
                'name' => 'Sekretaris Dinas',
                'username' => 'artega.sekretaris.4823',
                'email' => 'sekretaris@inventaris.test',
                'password' => 'password123',
                'role' => 'user',
                'nip' => '197505121999032001',
                'status_pegawai' => 'pns',
                'golongan' => 'IV/a',
                'jabatan' => 'Sekretaris',
                'unit_kerja' => 'Sekretariat Dinas',
                'tmt' => '2020-01-02',
                'jenis_kelamin' => 'P',
                'tempat_lahir' => 'Tegal',
                'tanggal_lahir' => '1975-05-12',
                'alamat' => 'Jl. Pemuda No. 21, Tegal',
                'telepon' => '0815-7777-8888',
                'is_active' => true,
            ],
            [
                'name' => 'Bendahara Barang',
                'username' => 'artega.bendahara.4824',
                'email' => 'bendahara@inventaris.test',
                'password' => 'password123',
                'role' => 'user',
                'nip' => '198011232005012004',
                'status_pegawai' => 'pns',
                'golongan' => 'III/d',
                'jabatan' => 'Bendahara Barang',
                'unit_kerja' => 'Bagian Keuangan',
                'tmt' => '2016-07-01',
                'jenis_kelamin' => 'P',
                'tempat_lahir' => 'Brebes',
                'tanggal_lahir' => '1980-11-23',
                'alamat' => 'Jl. Diponegoro No. 5, Brebes',
                'telepon' => '0817-9999-0000',
                'is_active' => true,
            ],
        ];

        foreach ($users as $user) {
            User::updateOrCreate(['email' => $user['email']], $user);
        }
    }
}
