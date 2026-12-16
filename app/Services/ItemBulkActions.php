<?php

namespace App\Services;

use App\Models\Item;
use App\Models\ItemMovement;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

/**
 * Tindakan massal pada Data Barang dan sampah.
 *
 * Dipisahkan dari Admin\ItemController agar controller hanya mengurus
 * validasi/pemilihan data, sementara transaksi, jejak audit, dan penghapusan
 * foto diuji serta dirawat di satu tempat.
 */
class ItemBulkActions
{
    /**
     * Pindahkan barang ke sampah (soft delete) dan catat satu riwayat keluar.
     *
     * @param  Collection<int, Item>  $items
     */
    public function moveToTrash(Collection $items, ?int $userId, string $catatan = 'Barang dihapus dari daftar inventaris (hapus massal).'): int
    {
        if ($items->isEmpty()) {
            return 0;
        }

        DB::transaction(function () use ($items, $userId, $catatan) {
            foreach ($items as $item) {
                ItemMovement::create([
                    'item_id' => $item->id,
                    'user_id' => $userId,
                    'tipe' => 'keluar',
                    'tanggal' => now()->toDateString(),
                    'keterangan' => $catatan,
                ]);

                $item->delete();
            }
        });

        return $items->count();
    }

    /**
     * Pulihkan barang dari sampah dan catat satu riwayat masuk.
     *
     * @param  Collection<int, Item>  $items
     */
    public function restore(Collection $items, ?int $userId, string $catatan = 'Barang dipulihkan dari sampah (pulihkan massal).'): int
    {
        if ($items->isEmpty()) {
            return 0;
        }

        DB::transaction(function () use ($items, $userId, $catatan) {
            foreach ($items as $item) {
                $item->restore();

                ItemMovement::create([
                    'item_id' => $item->id,
                    'user_id' => $userId,
                    'tipe' => 'masuk',
                    'tanggal' => now()->toDateString(),
                    'keterangan' => $catatan,
                ]);
            }
        });

        return $items->count();
    }

    /**
     * Hapus permanen barang beserta fotonya. Snapshot item_nama/item_kode pada
     * riwayat tetap tersimpan karena foreign key memakai ON DELETE SET NULL.
     *
     * @param  Collection<int, Item>  $items
     */
    public function forceDelete(Collection $items): int
    {
        if ($items->isEmpty()) {
            return 0;
        }

        DB::transaction(function () use ($items) {
            foreach ($items as $item) {
                if ($item->foto) {
                    Storage::disk('public')->delete($item->foto);
                }

                $item->forceDelete();
            }
        });

        return $items->count();
    }
}
