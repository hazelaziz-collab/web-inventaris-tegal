<?php

namespace Database\Seeders;

use App\Models\Supplier;
use Illuminate\Database\Seeder;

class SupplierSeeder extends Seeder
{
    public function run(): void
    {
        $suppliers = [
            [
                'nama' => 'PT Sumber Komputer Tegal',
                'kontak' => 'Budi Santoso',
                'telepon' => '0283-321-456',
                'email' => 'sales@sumberkomputer.co.id',
                'alamat' => 'Jl. Kolonel Sugiono No. 45, Tegal',
            ],
            [
                'nama' => 'CV Global Office Supply',
                'kontak' => 'Rina Wulandari',
                'telepon' => '0283-355-789',
                'email' => 'order@globaloffice.co.id',
                'alamat' => 'Jl. Ahmad Yani No. 12, Tegal',
            ],
            [
                'nama' => 'PT Elektronik Mandiri',
                'kontak' => 'Agus Pratama',
                'telepon' => '0283-412-900',
                'email' => 'info@elektronikmandiri.com',
                'alamat' => 'Jl. Sudirman No. 88, Tegal',
            ],
            [
                'nama' => 'Toko Jaya Komputer',
                'kontak' => 'Hendra Kusuma',
                'telepon' => '0812-2500-7788',
                'email' => 'jayakomputer@gmail.com',
                'alamat' => 'Jl. Cipto Mangunkusumo No. 21, Tegal',
            ],
            [
                'nama' => 'PT Solusi Jaringan Nusantara',
                'kontak' => 'Dian Permata',
                'telepon' => '021-7890-1234',
                'email' => 'support@sjnetwork.id',
                'alamat' => 'Jl. Gatot Subroto No. 10, Jakarta Selatan',
            ],
        ];

        foreach ($suppliers as $supplier) {
            Supplier::updateOrCreate(['nama' => $supplier['nama']], $supplier);
        }
    }
}
