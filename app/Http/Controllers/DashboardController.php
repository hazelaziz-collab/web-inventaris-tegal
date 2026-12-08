<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Item;
use App\Models\ItemMovement;
use App\Models\Location;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(Request $request): View
    {
        $user = $request->user();

        $totalItems = Item::count();
        $totalValue = Item::sum('harga');

        $kondisi = Item::selectRaw('kondisi, count(*) as total')
            ->groupBy('kondisi')
            ->pluck('total', 'kondisi');

        $status = Item::selectRaw('status, count(*) as total')
            ->groupBy('status')
            ->pluck('total', 'status');

        $perKategori = Category::withCount('items')
            ->orderByDesc('items_count')
            ->take(6)
            ->get();

        $perTahun = Item::selectRaw('tahun_pengadaan, count(*) as total')
            ->whereNotNull('tahun_pengadaan')
            ->groupBy('tahun_pengadaan')
            ->orderBy('tahun_pengadaan')
            ->pluck('total', 'tahun_pengadaan');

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

        $ringkasan = [
            'items' => $totalItems,
            'value' => $totalValue,
            'baik' => (int) ($kondisi['baik'] ?? 0),
            'perlu_perhatian' => (int) (($kondisi['rusak_ringan'] ?? 0) + ($kondisi['rusak_berat'] ?? 0)),
            'kategori' => Category::count(),
            'lokasi' => Location::count(),
            'pengguna' => User::count(),
            'dipinjam' => (int) ($status['dipinjam'] ?? 0),
            'maintenance' => (int) ($status['maintenance'] ?? 0),
            'tidak_aktif' => (int) ($status['tidak_aktif'] ?? 0),
            'aktif' => (int) ($status['aktif'] ?? 0),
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
            'tahun_labels' => $perTahun->keys()->map(fn ($t) => (string) $t)->values(),
            'tahun_data' => $perTahun->values(),
        ];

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
            'chart'
        ));
    }
}
