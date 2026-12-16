<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Simpan salinan identitas barang pada riwayat agar jejak audit tetap
        // terbaca walaupun barangnya kelak dihapus permanen.
        if (! Schema::hasColumn('item_movements', 'item_nama')) {
            Schema::table('item_movements', function (Blueprint $table) {
                $table->string('item_nama', 180)->nullable()->after('item_id');
                $table->string('item_kode', 40)->nullable()->after('item_nama');
            });
        }

        $this->backfillItemSnapshots();
        $this->makeItemIdNullable();

        // Akun pengguna memakai soft delete agar riwayat tetap mengetahui
        // siapa pelakunya dan akun masih dapat dipulihkan.
        if (! Schema::hasColumn('users', 'deleted_at')) {
            Schema::table('users', function (Blueprint $table) {
                $table->softDeletes();
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasColumn('users', 'deleted_at')) {
            Schema::table('users', function (Blueprint $table) {
                $table->dropSoftDeletes();
            });
        }

        if (Schema::hasColumn('item_movements', 'item_nama')) {
            Schema::table('item_movements', function (Blueprint $table) {
                $table->dropColumn(['item_nama', 'item_kode']);
            });
        }

        if (DB::getDriverName() === 'mysql') {
            $foreign = $this->itemForeignKey();

            if ($foreign) {
                DB::statement("ALTER TABLE `item_movements` DROP FOREIGN KEY `{$foreign}`");
            }

            DB::statement('ALTER TABLE `item_movements` MODIFY `item_id` BIGINT UNSIGNED NOT NULL');
            DB::statement('ALTER TABLE `item_movements` ADD CONSTRAINT `item_movements_item_id_foreign` FOREIGN KEY (`item_id`) REFERENCES `items` (`id`) ON DELETE CASCADE');
        }
    }

    /**
     * Isi snapshot untuk riwayat lama yang belum memiliki salinan identitas.
     */
    private function backfillItemSnapshots(): void
    {
        if (! Schema::hasColumn('item_movements', 'item_nama')) {
            return;
        }

        DB::table('item_movements')
            ->whereNull('item_nama')
            ->orderBy('id')
            ->chunkById(200, function ($movements) {
                $items = DB::table('items')
                    ->whereIn('id', $movements->pluck('item_id')->filter()->all())
                    ->get(['id', 'nama', 'kode_barang'])
                    ->keyBy('id');

                foreach ($movements as $movement) {
                    $item = $items[$movement->item_id] ?? null;

                    if (! $item) {
                        continue;
                    }

                    DB::table('item_movements')->where('id', $movement->id)->update([
                        'item_nama' => $item->nama,
                        'item_kode' => $item->kode_barang,
                    ]);
                }
            });
    }

    private function makeItemIdNullable(): void
    {
        if (DB::getDriverName() !== 'mysql') {
            // Skema SQLite untuk instalasi baru sudah dibuat nullable pada
            // migrasi awal, jadi tidak ada perubahan tambahan yang diperlukan.
            return;
        }

        $column = DB::table('information_schema.COLUMNS')
            ->select('IS_NULLABLE')
            ->where('TABLE_SCHEMA', DB::getDatabaseName())
            ->where('TABLE_NAME', 'item_movements')
            ->where('COLUMN_NAME', 'item_id')
            ->value('IS_NULLABLE');

        if ($column === 'YES') {
            return;
        }

        $foreign = $this->itemForeignKey();

        if ($foreign) {
            DB::statement("ALTER TABLE `item_movements` DROP FOREIGN KEY `{$foreign}`");
        }

        DB::statement('ALTER TABLE `item_movements` MODIFY `item_id` BIGINT UNSIGNED NULL');
        DB::statement('ALTER TABLE `item_movements` ADD CONSTRAINT `item_movements_item_id_foreign` FOREIGN KEY (`item_id`) REFERENCES `items` (`id`) ON DELETE SET NULL');
    }

    private function itemForeignKey(): ?string
    {
        return DB::table('information_schema.KEY_COLUMN_USAGE')
            ->select('CONSTRAINT_NAME')
            ->where('TABLE_SCHEMA', DB::getDatabaseName())
            ->where('TABLE_NAME', 'item_movements')
            ->where('COLUMN_NAME', 'item_id')
            ->whereNotNull('REFERENCED_TABLE_NAME')
            ->value('CONSTRAINT_NAME');
    }
};
