<?php

namespace App\Http\Controllers;

use App\Enums\ItemStatus;
use App\Models\Category;
use App\Models\DamageReport;
use App\Models\Item;
use App\Models\ItemMovement;
use App\Models\Location;
use App\Services\InventoryStats;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(Request $request, InventoryStats $stats): View
    {
        $user = $request->user();
        $ringkasanInventaris = $stats->get();

        $totalItems = $ringkasanInventaris['items'];
        $totalValue = $ringkasanInventaris['value'];
        $kondisi = $ringkasanInventaris['kondisi'];
        $status = $ringkasanInventaris['status'];
        $perTahun = collect($ringkasanInventaris['tahun']);

        $perKategori = Category::withCount('items')
            ->orderByDesc('items_count')
            ->take(6)
            ->get();

        $perLokasi = Location::withCount('items')
            ->orderByDesc('items_count')
            ->take(5)
            ->get();

        $itemsTerbaru = Item::with(['category', 'location'])
            ->latest()
            ->take(6)
            ->get();

        $aktivitas = ItemMovement::with(['item', 'user'])
            ->latest('tanggal')
            ->latest('id')
            ->take(7)
            ->get();

        $perhatian = Item::with(['category', 'location'])
            ->where(function ($query) {
                $query->where('kondisi', '!=', 'baik')
                    ->orWhereIn('status', ['maintenance', 'tidak_aktif']);
            })
            ->latest()
            ->take(5)
            ->get();

        $pinjamanTerlambat = ItemMovement::with(['item.location', 'user'])
            ->where('tipe', 'pinjam')
            ->whereNotNull('jatuh_tempo')
            ->whereDate('jatuh_tempo', '<', today())
            ->whereHas('item', fn ($query) => $query->where('status', 'dipinjam'))
            ->orderBy('jatuh_tempo');

        $jumlahTerlambat = (clone $pinjamanTerlambat)->count();
        $terlambat = $pinjamanTerlambat->take(5)->get();

        $ringkasan = [
            'items' => $totalItems,
            'value' => $totalValue,
            'baik' => (int) ($kondisi['baik'] ?? 0),
            'perlu_perhatian' => (int) (($kondisi['rusak_ringan'] ?? 0) + ($kondisi['rusak_berat'] ?? 0)),
            'kategori' => $ringkasanInventaris['categories'],
            'lokasi' => $ringkasanInventaris['locations'],
            'pengguna' => $ringkasanInventaris['users'],
            'dipinjam' => (int) ($status['dipinjam'] ?? 0),
            'maintenance' => (int) ($status['maintenance'] ?? 0),
            'tidak_aktif' => (int) ($status['tidak_aktif'] ?? 0),
            'aktif' => (int) ($status['aktif'] ?? 0),
            'terlambat' => $jumlahTerlambat,
            'laporan_baru' => $user->isAdmin() ? DamageReport::where('status', 'baru')->count() : 0,
        ];

        $chart = [
            'kategori_labels' => $perKategori->pluck('nama'),
            'kategori_data' => $perKategori->pluck('items_count'),
            'kondisi_labels' => ['Baik', 'Rusak Ringan', 'Rusak Berat'],
            'kondisi_data' => [
                (int) ($kondisi['baik'] ?? 0),
                (int) ($kondisi['rusak_ringan'] ?? 0),
                (int) ($kondisi['rusak_berat'] ?? 0),
            ],
            'status_keys' => array_keys(ItemStatus::options()),
            'status_labels' => array_values(ItemStatus::options()),
            'status_data' => array_map(fn (string $key) => (int) ($status[$key] ?? 0), array_keys(ItemStatus::options())),
            'tahun_labels' => $perTahun->keys()->map(fn ($t) => (string) $t)->values(),
            'tahun_data' => $perTahun->values(),
        ];

        // Grafik hanya menampilkan enam kategori teratas; sisanya digabung
        // sebagai "Lainnya" agar jumlah irisan tetap sama dengan total unit.
        $sisaKategori = max(0, (int) $totalItems - (int) $perKategori->sum('items_count'));

        if ($sisaKategori > 0) {
            $chart['kategori_labels'] = $chart['kategori_labels']->push('Lainnya');
            $chart['kategori_data'] = $chart['kategori_data']->push($sisaKategori);
        }

        $isAdmin = $user->isAdmin();

        return view('dashboard', compact(
            'user',
            'isAdmin',
            'ringkasan',
            'perKategori',
            'perLokasi',
            'itemsTerbaru',
            'aktivitas',
            'perhatian',
            'terlambat',
            'sisaKategori',
            'chart'
        ));
    }
}
