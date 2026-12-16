<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Tabel yang menyimpan jejak audit barang dan butuh salinan identitas.
     *
     * @var array<int, string>
     */
    private array $tables = ['damage_reports', 'stock_opname_items'];

    public function up(): void
    {
        foreach ($this->tables as $table) {
            if (! Schema::hasColumn($table, 'item_nama')) {
                Schema::table($table, function (Blueprint $table) {
                    $table->string('item_nama', 180)->nullable()->after('item_id');
                    $table->string('item_kode', 40)->nullable()->after('item_nama');
                });
            }

            $this->backfillSnapshots($table);
            $this->makeItemIdNullable($table);
        }
    }

    public function down(): void
    {
        foreach (array_reverse($this->tables) as $table) {
            if (DB::getDriverName() === 'mysql') {
                $foreign = $this->itemForeignKey($table);

                if ($foreign) {
                    DB::statement("ALTER TABLE `{$table}` DROP FOREIGN KEY `{$foreign}`");
                }

                DB::statement("ALTER TABLE `{$table}` MODIFY `item_id` BIGINT UNSIGNED NOT NULL");
                DB::statement("ALTER TABLE `{$table}` ADD CONSTRAINT `{$table}_item_id_foreign` FOREIGN KEY (`item_id`) REFERENCES `items` (`id`) ON DELETE CASCADE");
            }

            if (Schema::hasColumn($table, 'item_nama')) {
                Schema::table($table, function (Blueprint $table) {
                    $table->dropColumn(['item_nama', 'item_kode']);
                });
            }
        }
    }

    /**
     * Isi snapshot untuk baris lama yang belum memiliki salinan identitas.
     */
    private function backfillSnapshots(string $table): void
    {
        if (! Schema::hasColumn($table, 'item_nama')) {
            return;
        }

        DB::table($table)
            ->whereNull('item_nama')
            ->orderBy('id')
            ->chunkById(200, function ($rows) use ($table) {
                $items = DB::table('items')
                    ->whereIn('id', $rows->pluck('item_id')->filter()->all())
                    ->get(['id', 'nama', 'kode_barang'])
                    ->keyBy('id');

                foreach ($rows as $row) {
                    $item = $items[$row->item_id] ?? null;

                    if (! $item) {
                        continue;
                    }

                    DB::table($table)->where('id', $row->id)->update([
                        'item_nama' => $item->nama,
                        'item_kode' => $item->kode_barang,
                    ]);
                }
            });
    }

    private function makeItemIdNullable(string $table): void
    {
        if (DB::getDriverName() !== 'mysql') {
            // Skema SQLite untuk instalasi baru sudah nullable pada migrasi
            // awal, jadi tidak ada perubahan tambahan yang diperlukan.
            return;
        }

        $column = DB::table('information_schema.COLUMNS')
            ->select('IS_NULLABLE')
            ->where('TABLE_SCHEMA', DB::getDatabaseName())
            ->where('TABLE_NAME', $table)
            ->where('COLUMN_NAME', 'item_id')
            ->value('IS_NULLABLE');

        if ($column === 'YES') {
            return;
        }

        $foreign = $this->itemForeignKey($table);

        if ($foreign) {
            DB::statement("ALTER TABLE `{$table}` DROP FOREIGN KEY `{$foreign}`");
        }

        DB::statement("ALTER TABLE `{$table}` MODIFY `item_id` BIGINT UNSIGNED NULL");
        DB::statement("ALTER TABLE `{$table}` ADD CONSTRAINT `{$table}_item_id_foreign` FOREIGN KEY (`item_id`) REFERENCES `items` (`id`) ON DELETE SET NULL");
    }

    private function itemForeignKey(string $table): ?string
    {
        return DB::table('information_schema.KEY_COLUMN_USAGE')
            ->select('CONSTRAINT_NAME')
            ->where('TABLE_SCHEMA', DB::getDatabaseName())
            ->where('TABLE_NAME', $table)
            ->where('COLUMN_NAME', 'item_id')
            ->whereNotNull('REFERENCED_TABLE_NAME')
            ->value('CONSTRAINT_NAME');
    }
};
