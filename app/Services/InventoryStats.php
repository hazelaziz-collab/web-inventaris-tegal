<?php

namespace App\Services;

use App\Models\Category;
use App\Models\Item;
use App\Models\Location;
use App\Models\User;
use Illuminate\Support\Facades\Cache;

/**
 * Ringkasan statistik inventaris yang dipakai bersama oleh beranda publik dan
 * dashboard. Hasilnya di-cache sebentar dan otomatis dibersihkan ketika data
 * induk berubah (lihat AppServiceProvider).
 */
class InventoryStats
{
    public const CACHE_KEY = 'inventaris:ringkasan';

    private const TTL_MINUTES = 5;

    /**
     * @return array<string, mixed>
     */
    public function get(): array
    {
        return Cache::remember(self::CACHE_KEY, now()->addMinutes(self::TTL_MINUTES), fn () => $this->compute());
    }

    public function forget(): void
    {
        Cache::forget(self::CACHE_KEY);
    }

    /**
     * @return array<string, mixed>
     */
    private function compute(): array
    {
        $kondisi = Item::selectRaw('kondisi, count(*) as total')
            ->groupBy('kondisi')
            ->pluck('total', 'kondisi');

        $status = Item::selectRaw('status, count(*) as total')
            ->groupBy('status')
            ->pluck('total', 'status');

        $perTahun = Item::selectRaw('tahun_pengadaan, count(*) as total')
            ->whereNotNull('tahun_pengadaan')
            ->groupBy('tahun_pengadaan')
            ->orderBy('tahun_pengadaan')
            ->pluck('total', 'tahun_pengadaan');

        // Nilai disimpan sebagai rupiah bulat (integer) agar total di dashboard,
        // Data Barang, dan laporan identik tanpa selisih pembulatan float.
        $totalHarga = (int) round((float) Item::sum('harga'));

        return [
            'items' => Item::count(),
            'value' => $totalHarga,
            'categories' => Category::count(),
            'locations' => Location::count(),
            'users' => User::count(),
            'kondisi' => $kondisi->all(),
            'status' => $status->all(),
            'tahun' => $perTahun->all(),
        ];
    }
}
