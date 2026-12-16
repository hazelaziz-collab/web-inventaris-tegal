<?php

namespace App\Console\Commands;

use App\Models\Item;
use Illuminate\Console\Command;

class PurgeTrash extends Command
{
    protected $signature = 'inventaris:purge-trash {--days=7 : Masa simpan barang di sampah (hari)}';

    protected $description = 'Hapus permanen barang di sampah yang sudah melewati masa simpan';

    public function handle(): int
    {
        $days = max(1, (int) $this->option('days'));
        $jumlah = Item::purgeTrashOlderThan($days);

        $this->info($jumlah > 0
            ? "{$jumlah} barang di sampah berhasil dihapus permanen."
            : 'Tidak ada barang di sampah yang perlu dihapus.');

        return self::SUCCESS;
    }
}
