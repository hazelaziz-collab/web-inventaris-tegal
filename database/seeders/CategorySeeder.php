<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;

class CategorySeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            ['nama' => 'Komputer / PC', 'kode' => 'PC', 'ikon' => 'bi-pc-display', 'deskripsi' => 'Komputer desktop, all-in-one, dan workstation kantor.'],
            ['nama' => 'Laptop / Notebook', 'kode' => 'LAP', 'ikon' => 'bi-laptop', 'deskripsi' => 'Laptop dan notebook untuk operasional pegawai.'],
            ['nama' => 'Printer & Scanner', 'kode' => 'PRN', 'ikon' => 'bi-printer', 'deskripsi' => 'Printer, scanner, dan perangkat cetak lainnya.'],
            ['nama' => 'AC & Pendingin', 'kode' => 'AC', 'ikon' => 'bi-snow2', 'deskripsi' => 'Air conditioner dan perangkat pendingin ruangan.'],
            ['nama' => 'Proyektor', 'kode' => 'PRJ', 'ikon' => 'bi-projector', 'deskripsi' => 'Proyektor untuk rapat dan presentasi.'],
            ['nama' => 'Jaringan & Server', 'kode' => 'NET', 'ikon' => 'bi-router', 'deskripsi' => 'Switch, router, access point, dan server kantor.'],
            ['nama' => 'Perangkat Pendukung', 'kode' => 'AKS', 'ikon' => 'bi-plug', 'deskripsi' => 'UPS, stabilizer, telepon, webcam, dan aksesoris kantor.'],
            ['nama' => 'Furnitur Kantor', 'kode' => 'FUR', 'ikon' => 'bi-easel', 'deskripsi' => 'Meja, kursi, lemari arsip, dan perabot kantor.'],
        ];

        foreach ($categories as $category) {
            Category::updateOrCreate(['kode' => $category['kode']], $category);
        }
    }
}
