<?php

namespace Database\Seeders;

use App\Models\Location;
use Illuminate\Database\Seeder;

class LocationSeeder extends Seeder
{
    public function run(): void
    {
        $locations = [
            ['nama' => 'Ruang IT', 'gedung' => 'Gedung A', 'lantai' => '2', 'keterangan' => 'Ruang pengelolaan jaringan dan perangkat komputer.'],
            ['nama' => 'Ruang Keuangan', 'gedung' => 'Gedung A', 'lantai' => '1', 'keterangan' => 'Bagian keuangan dan anggaran.'],
            ['nama' => 'Ruang Rapat Utama', 'gedung' => 'Gedung B', 'lantai' => '1', 'keterangan' => 'Ruang rapat dengan proyektor dan AC.'],
            ['nama' => 'Front Office', 'gedung' => 'Gedung A', 'lantai' => '1', 'keterangan' => 'Area penerimaan tamu dan pelayanan publik.'],
            ['nama' => 'Ruang Kepala Dinas', 'gedung' => 'Gedung B', 'lantai' => '2', 'keterangan' => 'Ruang kerja kepala dinas.'],
            ['nama' => 'Ruang Umum & Kepegawaian', 'gedung' => 'Gedung A', 'lantai' => '2', 'keterangan' => 'Bagian umum, kepegawaian, dan administrasi.'],
            ['nama' => 'Ruang Arsip', 'gedung' => 'Gedung B', 'lantai' => '1', 'keterangan' => 'Penyimpanan dokumen dan arsip kantor.'],
            ['nama' => 'Ruang Server', 'gedung' => 'Gedung A', 'lantai' => '3', 'keterangan' => 'Ruangan khusus server dan perangkat jaringan.'],
        ];

        foreach ($locations as $location) {
            Location::updateOrCreate(
                ['nama' => $location['nama']],
                $location
            );
        }
    }
}
