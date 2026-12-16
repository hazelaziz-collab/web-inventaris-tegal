<?php

namespace App\Services;

use App\Enums\ItemKondisi;
use App\Enums\ItemStatus;
use App\Models\Category;
use App\Models\Item;
use App\Models\ItemMovement;
use App\Models\Location;
use App\Models\Supplier;
use App\Models\User;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;
use RuntimeException;
use Throwable;

/**
 * Menangani impor barang dari berkas CSV.
 *
 * Dipisahkan dari controller agar alur CRUD, label, QR, dan sampah tidak
 * bercampur dengan logika parsing berkas.
 */
class ItemImporter
{
    /**
     * @return array{created: int, skipped: array<int, string>}
     */
    public function import(UploadedFile $file, ?User $user = null): array
    {
        $handle = fopen($file->getRealPath(), 'r');

        if (! $handle) {
            return ['created' => 0, 'skipped' => ['Berkas tidak dapat dibaca. Coba simpan ulang sebagai CSV.']];
        }

        $delimiter = $this->detectDelimiter($handle);
        $header = fgetcsv($handle, 0, $delimiter);

        if (! $header) {
            fclose($handle);

            return ['created' => 0, 'skipped' => ['Berkas CSV kosong atau tidak memiliki baris judul.']];
        }

        $header[0] = preg_replace('/^\xEF\xBB\xBF/', '', (string) $header[0]);
        $columns = array_map(
            fn ($column) => Str::of((string) $column)->lower()->trim()->replace([' ', '-'], '_')->toString(),
            $header
        );

        $wajib = ['nama', 'kategori', 'lokasi'];
        $hilang = array_diff($wajib, $columns);

        if ($hilang) {
            fclose($handle);

            return [
                'created' => 0,
                'skipped' => ['Kolom wajib tidak ditemukan: '.implode(', ', $hilang).'. Gunakan template impor yang disediakan.'],
            ];
        }

        $created = 0;
        $skipped = [];
        $rowNumber = 1;

        while (($row = fgetcsv($handle, 0, $delimiter)) !== false) {
            $rowNumber++;

            if (count($row) === 1 && trim((string) $row[0]) === '') {
                continue;
            }

            $data = [];

            foreach ($columns as $index => $column) {
                if ($column !== '') {
                    $data[$column] = $row[$index] ?? null;
                }
            }

            try {
                DB::transaction(function () use ($data, $user) {
                    $this->importRow($data, $user);
                });

                $created++;
            } catch (RuntimeException $e) {
                $skipped[] = 'Baris '.$rowNumber.': '.$e->getMessage();
            } catch (Throwable $e) {
                // Detail teknis (termasuk pesan SQL) tidak boleh tampil ke pengguna.
                Log::error('Impor barang gagal pada baris '.$rowNumber.': '.$e->getMessage(), [
                    'exception' => $e,
                ]);

                $skipped[] = 'Baris '.$rowNumber.': data tidak dapat disimpan. Periksa kembali isian baris tersebut.';
            }
        }

        fclose($handle);

        return ['created' => $created, 'skipped' => $skipped];
    }

    private function importRow(array $data, ?User $user): void
    {
        $nama = trim((string) ($data['nama'] ?? ''));

        if ($nama === '') {
            throw new RuntimeException('Nama barang wajib diisi.');
        }

        $kategori = trim((string) ($data['kategori'] ?? ''));
        $lokasi = trim((string) ($data['lokasi'] ?? ''));

        if ($kategori === '' || $lokasi === '') {
            throw new RuntimeException('Kategori dan lokasi wajib diisi.');
        }

        $tanggal = $this->parseDate($data['tanggal_pengadaan'] ?? null);
        $tahun = (int) ($data['tahun_pengadaan'] ?? 0);

        // Tanggal selalu menjadi sumber kebenaran tahun pengadaan.
        if ($tanggal) {
            $tahun = (int) substr($tanggal, 0, 4);
        } elseif ($tahun <= 0) {
            $tahun = null;
        }

        $harga = $this->parsePrice($data['harga'] ?? null);
        $supplierNama = trim((string) ($data['supplier'] ?? ''));

        $supplier = null;

        if ($supplierNama !== '') {
            $supplier = Supplier::query()
                ->whereRaw('LOWER(nama) = ?', [mb_strtolower($supplierNama)])
                ->first() ?: Supplier::create(['nama' => $supplierNama]);
        }

        $item = Item::create([
            'nama' => $nama,
            'category_id' => $this->resolveCategory($kategori)->id,
            'location_id' => $this->resolveLocation($lokasi)->id,
            'supplier_id' => $supplier?->id,
            'merk' => trim((string) ($data['merk'] ?? '')) ?: null,
            'model' => trim((string) ($data['model'] ?? '')) ?: null,
            'serial_number' => trim((string) ($data['serial_number'] ?? '')) ?: null,
            'tahun_pengadaan' => $tahun,
            'tanggal_pengadaan' => $tanggal,
            'harga' => $harga ?? 0,
            'kondisi' => $this->normalizeKondisi($data['kondisi'] ?? null),
            'status' => $this->normalizeStatus($data['status'] ?? null),
            'penanggung_jawab' => trim((string) ($data['penanggung_jawab'] ?? '')) ?: null,
            'keterangan' => trim((string) ($data['keterangan'] ?? '')) ?: null,
            'created_by' => $user?->id,
        ]);

        ItemMovement::create([
            'item_id' => $item->id,
            'user_id' => $user?->id,
            'tipe' => 'masuk',
            'tanggal' => $tanggal ?: now()->toDateString(),
            'keterangan' => 'Impor data inventaris dari berkas CSV.',
        ]);
    }

    /**
     * Baca harga dari berbagai format umum tanpa mengubah nilainya 100 kali.
     *
     * Contoh: 8.500.000,50 / 8500000.00 / 8,500,000.00 / Rp 8.500.000
     */
    public function parsePrice(mixed $value): ?float
    {
        $value = trim((string) $value);

        if ($value === '') {
            return null;
        }

        // Buang mata uang, spasi, dan karakter lain; sisakan angka serta pemisah.
        $value = preg_replace('/[^0-9.,\-]/', '', $value) ?? '';

        if ($value === '' || $value === '-') {
            return null;
        }

        $hasComma = str_contains($value, ',');
        $hasDot = str_contains($value, '.');

        if ($hasComma && $hasDot) {
            // Pemisah yang muncul terakhir adalah pemisah desimal.
            if (strrpos($value, ',') > strrpos($value, '.')) {
                $value = str_replace('.', '', $value);
                $value = str_replace(',', '.', $value);
            } else {
                $value = str_replace(',', '', $value);
            }
        } elseif ($hasComma) {
            $value = preg_match('/,\d{1,2}$/', $value)
                ? str_replace(',', '.', $value)
                : str_replace(',', '', $value);
        } elseif ($hasDot) {
            if (substr_count($value, '.') > 1) {
                $value = str_replace('.', '', $value);
            } elseif (preg_match('/\.\d{3}$/', $value)) {
                // Format Indonesia: 8.500 berarti 8500.
                $value = str_replace('.', '', $value);
            }
        }

        if (! is_numeric($value)) {
            return null;
        }

        $number = (float) $value;

        return $number >= 0 ? $number : null;
    }

    private function resolveCategory(string $nama): Category
    {
        $category = Category::query()
            ->whereRaw('LOWER(nama) = ?', [mb_strtolower($nama)])
            ->orWhereRaw('LOWER(kode) = ?', [mb_strtolower($nama)])
            ->first();

        if ($category) {
            return $category;
        }

        $base = substr(strtoupper(Str::slug($nama, '')) ?: 'BRG', 0, 6);
        $kode = $base;
        $nomor = 1;

        while (Category::where('kode', $kode)->exists()) {
            $kode = substr($base, 0, 5).$nomor;
            $nomor++;
        }

        return Category::create([
            'nama' => $nama,
            'kode' => $kode,
        ]);
    }

    private function resolveLocation(string $nama): Location
    {
        return Location::query()
            ->whereRaw('LOWER(nama) = ?', [mb_strtolower($nama)])
            ->first() ?: Location::create(['nama' => $nama]);
    }

    private function parseDate(mixed $value): ?string
    {
        $value = trim((string) $value);

        if ($value === '') {
            return null;
        }

        foreach (['Y-m-d', 'd/m/Y', 'd-m-Y', 'm/d/Y'] as $format) {
            try {
                $tanggal = Carbon::createFromFormat($format, $value);

                if ($tanggal && $tanggal->format($format) === $value) {
                    return $tanggal->toDateString();
                }
            } catch (Throwable $e) {
                // Lanjut ke format berikutnya.
            }
        }

        try {
            return Carbon::parse($value)->toDateString();
        } catch (Throwable $e) {
            return null;
        }
    }

    private function normalizeKondisi(mixed $value): string
    {
        $value = mb_strtolower(trim((string) $value));

        $map = [
            'baik' => 'baik',
            'rusak ringan' => 'rusak_ringan',
            'rusak_ringan' => 'rusak_ringan',
            'rusak berat' => 'rusak_berat',
            'rusak_berat' => 'rusak_berat',
        ];

        $hasil = $map[$value] ?? $value;

        return ItemKondisi::tryFrom($hasil)?->value ?? 'baik';
    }

    private function normalizeStatus(mixed $value): string
    {
        $value = mb_strtolower(trim((string) $value));

        $map = [
            'aktif' => 'aktif',
            'aktif digunakan' => 'aktif',
            'dipinjam' => 'dipinjam',
            'maintenance' => 'maintenance',
            'dalam perbaikan' => 'maintenance',
            'tidak aktif' => 'tidak_aktif',
            'tidak_aktif' => 'tidak_aktif',
        ];

        $hasil = $map[$value] ?? $value;

        return ItemStatus::tryFrom($hasil)?->value ?? 'aktif';
    }

    private function detectDelimiter($handle): string
    {
        $firstLine = fgets($handle) ?: '';
        $delimiter = substr_count($firstLine, ';') > substr_count($firstLine, ',') ? ';' : ',';
        rewind($handle);

        return $delimiter;
    }
}
