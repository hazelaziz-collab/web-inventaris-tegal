<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Item;
use App\Models\ItemMovement;
use App\Models\Location;
use App\Models\Supplier;
use App\Models\User;
use Illuminate\Database\Seeder;

class ItemSeeder extends Seeder
{
    public function run(): void
    {
        $categories = Category::pluck('id', 'kode');
        $locations = Location::pluck('id', 'nama');
        $suppliers = Supplier::pluck('id', 'nama');
        $admin = User::where('email', 'admin@inventaris.test')->first();

        $items = [
            // Komputer
            ['PC Desktop Lenovo ThinkCentre M70q', 'PC', 'Ruang IT', 'PT Sumber Komputer Tegal', 'Lenovo', 'ThinkCentre M70q', 'SN-LNV-M70Q-001', 2022, '2022-03-14', 8500000, 'baik', 'aktif', 'Rudi Hartono'],
            ['PC Desktop HP ProDesk 400 G7', 'PC', 'Ruang Keuangan', 'PT Sumber Komputer Tegal', 'HP', 'ProDesk 400 G7', 'SN-HP-400G7-014', 2021, '2021-07-22', 7200000, 'baik', 'aktif', 'Sri Wahyuni'],
            ['PC All-in-One Dell OptiPlex 5490', 'PC', 'Front Office', 'CV Global Office Supply', 'Dell', 'OptiPlex 5490 AIO', 'SN-DLL-5490-032', 2020, '2020-11-05', 12000000, 'baik', 'aktif', 'Andi Setiawan'],
            ['PC Desktop Acer Veriton X2660G', 'PC', 'Ruang Umum & Kepegawaian', 'Toko Jaya Komputer', 'Acer', 'Veriton X2660G', 'SN-ACR-X2660-007', 2019, '2019-04-18', 6100000, 'rusak_ringan', 'maintenance', 'Dewi Lestari'],
            ['PC Desktop Lenovo ThinkCentre M720', 'PC', 'Ruang Arsip', 'PT Sumber Komputer Tegal', 'Lenovo', 'ThinkCentre M720', 'SN-LNV-M720-021', 2018, '2018-09-10', 5400000, 'rusak_berat', 'tidak_aktif', 'Joko Susilo'],

            // Laptop
            ['Laptop Lenovo ThinkPad L14 Gen 3', 'LAP', 'Ruang IT', 'PT Sumber Komputer Tegal', 'Lenovo', 'ThinkPad L14 Gen 3', 'SN-LNV-L14-118', 2023, '2023-02-20', 14500000, 'baik', 'aktif', 'Rudi Hartono'],
            ['Laptop HP EliteBook 840 G8', 'LAP', 'Ruang Kepala Dinas', 'PT Sumber Komputer Tegal', 'HP', 'EliteBook 840 G8', 'SN-HP-840G8-045', 2022, '2022-06-11', 16800000, 'baik', 'aktif', 'Drs. Ahmad Fauzi'],
            ['Laptop Dell Latitude 3420', 'LAP', 'Ruang Keuangan', 'CV Global Office Supply', 'Dell', 'Latitude 3420', 'SN-DLL-3420-077', 2021, '2021-08-30', 11200000, 'baik', 'dipinjam', 'Sri Wahyuni'],
            ['Laptop Asus ExpertBook B1400', 'LAP', 'Ruang Umum & Kepegawaian', 'Toko Jaya Komputer', 'Asus', 'ExpertBook B1400', 'SN-ASU-B1400-023', 2021, '2021-01-19', 9800000, 'rusak_ringan', 'aktif', 'Dewi Lestari'],
            ['Laptop Acer TravelMate P214', 'LAP', 'Ruang Rapat Utama', 'Toko Jaya Komputer', 'Acer', 'TravelMate P214', 'SN-ACR-P214-056', 2019, '2019-12-03', 7600000, 'baik', 'dipinjam', 'Sekretariat'],

            // Printer
            ['Printer Epson L3210 All-in-One', 'PRN', 'Ruang Umum & Kepegawaian', 'CV Global Office Supply', 'Epson', 'L3210', 'SN-EPS-L3210-141', 2022, '2022-05-17', 2850000, 'baik', 'aktif', 'Dewi Lestari'],
            ['Printer Canon imageRUNNER C3530', 'PRN', 'Ruang Arsip', 'PT Elektronik Mandiri', 'Canon', 'imageRUNNER C3530', 'SN-CNN-C3530-009', 2020, '2020-02-26', 24500000, 'baik', 'aktif', 'Joko Susilo'],
            ['Printer HP LaserJet Pro M404dn', 'PRN', 'Ruang Keuangan', 'CV Global Office Supply', 'HP', 'LaserJet Pro M404dn', 'SN-HP-M404-068', 2021, '2021-09-14', 4200000, 'rusak_ringan', 'maintenance', 'Sri Wahyuni'],
            ['Printer Epson TM-T82 Struk', 'PRN', 'Front Office', 'PT Elektronik Mandiri', 'Epson', 'TM-T82', 'SN-EPS-T82-012', 2020, '2020-07-08', 1950000, 'baik', 'aktif', 'Andi Setiawan'],
            ['Scanner Fujitsu fi-7160', 'PRN', 'Ruang Arsip', 'PT Elektronik Mandiri', 'Fujitsu', 'fi-7160', 'SN-FJT-7160-004', 2019, '2019-10-21', 18900000, 'baik', 'aktif', 'Joko Susilo'],

            // AC
            ['AC Daikin FTKC35TVM4 1.5 PK', 'AC', 'Ruang Rapat Utama', 'PT Elektronik Mandiri', 'Daikin', 'FTKC35TVM4', 'SN-DKN-35TVM-201', 2022, '2022-01-12', 6750000, 'baik', 'aktif', 'Bagian Umum'],
            ['AC LG Dual Inverter 1.5 PK', 'AC', 'Ruang Kepala Dinas', 'PT Elektronik Mandiri', 'LG', 'Dual Inverter S10EV4', 'SN-LG-S10EV4-015', 2021, '2021-03-08', 5900000, 'baik', 'aktif', 'Bagian Umum'],
            ['AC Sharp AH-A9UCY 1 PK', 'AC', 'Ruang IT', 'PT Elektronik Mandiri', 'Sharp', 'AH-A9UCY', 'SN-SRP-A9UCY-033', 2020, '2020-08-19', 4650000, 'baik', 'aktif', 'Rudi Hartono'],
            ['AC Panasonic CS-PN9WKJ 1 PK', 'AC', 'Front Office', 'PT Elektronik Mandiri', 'Panasonic', 'CS-PN9WKJ', 'SN-PNS-PN9WKJ-047', 2019, '2019-06-25', 4300000, 'rusak_ringan', 'maintenance', 'Andi Setiawan'],
            ['AC Daikin FTKF25TVM4 1 PK', 'AC', 'Ruang Umum & Kepegawaian', 'PT Elektronik Mandiri', 'Daikin', 'FTKF25TVM4', 'SN-DKN-25TVM-084', 2023, '2023-04-04', 5400000, 'baik', 'aktif', 'Bagian Umum'],

            // Proyektor
            ['Proyektor Epson EB-X51', 'PRJ', 'Ruang Rapat Utama', 'PT Sumber Komputer Tegal', 'Epson', 'EB-X51', 'SN-EPS-EBX51-019', 2022, '2022-09-06', 7800000, 'baik', 'aktif', 'Sekretariat'],
            ['Proyektor BenQ MX550', 'PRJ', 'Ruang Rapat Utama', 'CV Global Office Supply', 'BenQ', 'MX550', 'SN-BNQ-MX550-026', 2021, '2021-11-16', 6500000, 'baik', 'aktif', 'Sekretariat'],
            ['Proyektor InFocus IN114', 'PRJ', 'Ruang Arsip', 'Toko Jaya Komputer', 'InFocus', 'IN114', 'SN-INF-IN114-003', 2018, '2018-05-29', 4900000, 'rusak_berat', 'tidak_aktif', 'Joko Susilo'],

            // Jaringan
            ['Switch Cisco Catalyst 2960X-24TS', 'NET', 'Ruang Server', 'PT Solusi Jaringan Nusantara', 'Cisco', 'Catalyst 2960X-24TS', 'SN-CSC-2960X-002', 2021, '2021-04-13', 15500000, 'baik', 'aktif', 'Rudi Hartono'],
            ['Router MikroTik RB4011iGS+', 'NET', 'Ruang Server', 'PT Solusi Jaringan Nusantara', 'MikroTik', 'RB4011iGS+', 'SN-MTK-RB4011-008', 2022, '2022-02-23', 4600000, 'baik', 'aktif', 'Rudi Hartono'],
            ['Access Point TP-Link Omada EAP245', 'NET', 'Ruang Rapat Utama', 'PT Solusi Jaringan Nusantara', 'TP-Link', 'Omada EAP245', 'SN-TPL-EAP245-031', 2022, '2022-10-11', 1350000, 'baik', 'aktif', 'Rudi Hartono'],
            ['Server HPE ProLiant DL380 Gen10', 'NET', 'Ruang Server', 'PT Solusi Jaringan Nusantara', 'HPE', 'ProLiant DL380 Gen10', 'SN-HPE-DL380-001', 2020, '2020-01-15', 85000000, 'baik', 'aktif', 'Rudi Hartono'],
            ['UPS APC Smart-UPS 1500VA', 'AKS', 'Ruang Server', 'PT Solusi Jaringan Nusantara', 'APC', 'Smart-UPS SMT1500I', 'SN-APC-1500-005', 2021, '2021-05-20', 7800000, 'baik', 'aktif', 'Rudi Hartono'],

            // Perangkat pendukung
            ['Stabilizer Matsunaga 1000VA', 'AKS', 'Ruang IT', 'Toko Jaya Komputer', 'Matsunaga', 'SVC-1000N', 'SN-MTS-1000-018', 2019, '2019-03-07', 1250000, 'baik', 'aktif', 'Rudi Hartono'],
            ['Telepon Panasonic KX-TS580', 'AKS', 'Front Office', 'CV Global Office Supply', 'Panasonic', 'KX-TS580', 'SN-PNS-TS580-024', 2018, '2018-08-14', 650000, 'baik', 'aktif', 'Andi Setiawan'],
            ['Webcam Logitech C930e', 'AKS', 'Ruang Rapat Utama', 'PT Sumber Komputer Tegal', 'Logitech', 'C930e', 'SN-LGT-C930E-011', 2021, '2021-02-09', 1750000, 'baik', 'aktif', 'Sekretariat'],
            ['TV Samsung 43 inci Smart TV', 'AKS', 'Ruang Rapat Utama', 'PT Elektronik Mandiri', 'Samsung', 'UA43T5300', 'SN-SMS-43T5300-029', 2021, '2021-12-01', 5200000, 'baik', 'aktif', 'Sekretariat'],

            // Furnitur
            ['Meja Kerja Kayu Jati 120 cm', 'FUR', 'Ruang Kepala Dinas', 'CV Global Office Supply', 'Jepara', 'Meja Kerja 120', null, 2018, '2018-02-12', 3500000, 'baik', 'aktif', 'Drs. Ahmad Fauzi'],
            ['Kursi Kerja Ergonomis Savello', 'FUR', 'Ruang IT', 'CV Global Office Supply', 'Savello', 'Ergo Pro', null, 2022, '2022-04-25', 1450000, 'baik', 'aktif', 'Rudi Hartono'],
            ['Lemari Arsip Besi 4 Laci', 'FUR', 'Ruang Arsip', 'CV Global Office Supply', 'Brother', 'Filing Cabinet 4', null, 2019, '2019-09-02', 2250000, 'baik', 'aktif', 'Joko Susilo'],
            ['Sofa Tamu 3 Dudukan', 'FUR', 'Front Office', 'CV Global Office Supply', 'Informa', 'Sofa Oslo', null, 2020, '2020-10-06', 4750000, 'baik', 'aktif', 'Andi Setiawan'],
            ['Whiteboard 120 x 240 cm', 'FUR', 'Ruang Rapat Utama', 'CV Global Office Supply', 'Snowman', 'WB-1224', null, 2021, '2021-06-17', 980000, 'baik', 'aktif', 'Sekretariat'],
        ];

        $created = [];

        foreach ($items as $index => $row) {
            [$nama, $kategori, $lokasi, $supplier, $merk, $model, $serial, $tahun, $tanggal, $harga, $kondisi, $status, $pj] = $row;

            $item = Item::create([
                'nama' => $nama,
                'category_id' => $categories[$kategori],
                'location_id' => $locations[$lokasi],
                'supplier_id' => $supplier ? ($suppliers[$supplier] ?? null) : null,
                'merk' => $merk,
                'model' => $model,
                'serial_number' => $serial,
                'tahun_pengadaan' => $tahun,
                'tanggal_pengadaan' => $tanggal,
                'harga' => $harga,
                'kondisi' => $kondisi,
                'status' => $status,
                'penanggung_jawab' => $pj,
                'keterangan' => $this->keterangan($kondisi, $status),
                'created_by' => $admin?->id,
                'updated_by' => $admin?->id,
            ]);

            $created[] = $item;

            // Riwayat awal: barang masuk.
            ItemMovement::create([
                'item_id' => $item->id,
                'user_id' => $admin?->id,
                'tipe' => 'masuk',
                'tanggal' => $tanggal,
                'keterangan' => 'Pencatatan awal pengadaan barang.',
            ]);
        }

        // Riwayat tambahan agar contoh data lebih hidup.
        $extra = [
            [1, 'perbaikan', 190, 'Maintenance rutin dan pembersihan komponen.'],
            [9, 'pinjam', 182, 'Dipinjam untuk kegiatan rapat koordinasi daerah.'],
            [13, 'perbaikan', 96, 'Penggantian toner dan kalibrasi hasil cetak.'],
            [17, 'perbaikan', 61, 'Servis AC: pengisian freon dan pembersihan filter.'],
            [21, 'pindah', 45, 'Dipindahkan dari Ruang Rapat Utama ke Ruang Arsip.'],
            [27, 'perbaikan', 21, 'Pembersihan dan penggantian baterai UPS.'],
            [31, 'pindah', 12, 'Dipindahkan ke Ruang Rapat Utama untuk kebutuhan presentasi.'],
            [35, 'pindah', 5, 'Penataan ulang ruang tamu front office.'],
        ];

        foreach ($extra as [$index, $tipe, $hariLalu, $ket]) {
            if (! isset($created[$index])) {
                continue;
            }

            ItemMovement::create([
                'item_id' => $created[$index]->id,
                'user_id' => $admin?->id,
                'tipe' => $tipe,
                'tanggal' => now()->subDays($hariLalu)->toDateString(),
                'keterangan' => $ket,
            ]);
        }
    }

    private function keterangan(string $kondisi, string $status): ?string
    {
        return match (true) {
            $status === 'maintenance' => 'Sedang dalam proses perbaikan oleh teknisi.',
            $status === 'tidak_aktif' => 'Tidak digunakan lagi, menunggu proses penghapusan aset.',
            $status === 'dipinjam' => 'Sedang dipinjam untuk keperluan dinas.',
            $kondisi === 'rusak_ringan' => 'Terdapat kerusakan ringan, masih dapat digunakan dengan catatan.',
            $kondisi === 'rusak_berat' => 'Kerusakan berat, tidak dapat digunakan.',
            default => 'Kondisi terawat dan berfungsi normal.',
        };
    }
}
