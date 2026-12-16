<?php

namespace App\Http\Controllers\Admin;

use App\Enums\ItemKondisi;
use App\Enums\ItemStatus;
use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Item;
use App\Models\ItemMovement;
use App\Models\Location;
use App\Models\Supplier;
use App\Services\ImageOptimizer;
use App\Services\InventoryStats;
use App\Services\ItemBulkActions;
use App\Services\ItemImporter;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Illuminate\View\View;
use SimpleSoftwareIO\QrCode\Facades\QrCode;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpFoundation\StreamedResponse;

class ItemController extends Controller
{
    public function index(Request $request, InventoryStats $stats): View
    {
        $filters = $request->only([
            'q', 'category_id', 'location_id', 'supplier_id', 'kondisi', 'status', 'tahun', 'sort', 'direction',
        ]);

        $items = Item::with(['category', 'location', 'supplier'])
            ->filter($filters)
            ->sort($filters['sort'] ?? null, $filters['direction'] ?? null)
            ->paginate(12)
            ->withQueryString();

        $categories = Category::orderBy('nama')->get();
        $locations = Location::orderBy('nama')->get();
        $suppliers = Supplier::orderBy('nama')->get();

        // Satu sumber angka dengan dashboard/beranda agar total selalu sama
        // persis (tanpa pembulatan yang berbeda-beda).
        $statistik = $stats->get();

        $ringkasan = [
            'total' => $statistik['items'],
            'nilai' => $statistik['value'],
            'rusak' => (int) ($statistik['kondisi'][ItemKondisi::RusakRingan->value] ?? 0)
                + (int) ($statistik['kondisi'][ItemKondisi::RusakBerat->value] ?? 0),
            'maintenance' => (int) ($statistik['status'][ItemStatus::Maintenance->value] ?? 0),
        ];

        return view('admin.items.index', [
            'items' => $items,
            'categories' => $categories,
            'locations' => $locations,
            'suppliers' => $suppliers,
            'filters' => $filters,
            'ringkasan' => $ringkasan,
            'modeHapus' => $request->input('mode') === 'hapus',
        ]);
    }

    public function create(Request $request): View
    {
        $categories = Category::orderBy('nama')->get();
        $locations = Location::orderBy('nama')->get();
        $suppliers = Supplier::orderBy('nama')->get();

        $saranKode = $request->filled('category_id')
            ? Item::generateKode((int) $request->input('category_id'))
            : optional($categories->first())->kode;

        return view('admin.items.create', compact('categories', 'locations', 'suppliers', 'saranKode'));
    }

    public function store(Request $request, ImageOptimizer $images): RedirectResponse
    {
        $data = $this->validated($request);
        $data['created_by'] = $request->user()->id;
        $data['harga'] = $data['harga'] ?? 0;

        if ($request->hasFile('foto')) {
            $data['foto'] = $images->optimize($request->file('foto'))?->store('items', 'public');
        }

        if (empty($data['kode_barang'])) {
            unset($data['kode_barang']);
        }

        $item = DB::transaction(function () use ($data, $request) {
            if (empty($data['kode_barang']) && ! empty($data['category_id'])) {
                // Kunci baris kategori agar dua admin yang menyimpan bersamaan
                // tidak memperoleh nomor urut yang sama.
                Category::whereKey($data['category_id'])->lockForUpdate()->first();
            }

            $create = fn () => Item::create($data);

            $item = empty($data['kode_barang'])
                ? retry(3, $create, 30)
                : $create();

            ItemMovement::create([
                'item_id' => $item->id,
                'user_id' => $request->user()->id,
                'tipe' => 'masuk',
                'tanggal' => $item->tanggal_pengadaan ?: now()->toDateString(),
                'keterangan' => 'Pencatatan awal barang inventaris.',
            ]);

            return $item;
        });

        return redirect()
            ->route('admin.barang.show', $item)
            ->with('success', 'Barang "'.$item->nama.'" berhasil ditambahkan dengan kode '.$item->kode_barang.'.');
    }

    public function show(Item $item): View
    {
        $item->load(['category', 'location', 'supplier', 'creator', 'updater']);

        $movements = $item->movements()->with('user')->paginate(10);

        return view('items.show', [
            'item' => $item,
            'movements' => $movements,
            'isAdminView' => true,
        ]);
    }

    public function edit(Item $item): View
    {
        $categories = Category::orderBy('nama')->get();
        $locations = Location::orderBy('nama')->get();
        $suppliers = Supplier::orderBy('nama')->get();

        return view('admin.items.edit', compact('item', 'categories', 'locations', 'suppliers'));
    }

    public function update(Request $request, Item $item, ImageOptimizer $images): RedirectResponse
    {
        $statusLama = $item->status;
        $kondisiLama = $item->kondisi;
        $lokasiLamaId = (int) $item->location_id;
        $lokasiLama = $item->location?->fullName() ?? 'lokasi sebelumnya';

        $data = $this->validated($request, $item);
        $data['updated_by'] = $request->user()->id;

        if (array_key_exists('harga', $data)) {
            $data['harga'] = $data['harga'] ?? 0;
        }

        if ($request->hasFile('foto')) {
            if ($item->foto) {
                Storage::disk('public')->delete($item->foto);
            }

            $data['foto'] = $images->optimize($request->file('foto'))?->store('items', 'public');
        }

        if ($request->boolean('hapus_foto') && $item->foto) {
            Storage::disk('public')->delete($item->foto);
            $data['foto'] = null;
        }

        if (empty($data['kode_barang'])) {
            unset($data['kode_barang']);
        }

        DB::transaction(function () use ($item, $data, $request, $statusLama, $kondisiLama, $lokasiLamaId, $lokasiLama) {
            $item->update($data);

            $catatan = [];

            if ($statusLama !== $item->status) {
                $catatan[] = 'status: '.$this->labelStatus($statusLama).' → '.$this->labelStatus($item->status);
            }

            if ($kondisiLama !== $item->kondisi) {
                $catatan[] = 'kondisi: '.$this->labelKondisi($kondisiLama).' → '.$this->labelKondisi($item->kondisi);
            }

            if ($lokasiLamaId !== (int) $item->location_id) {
                $lokasiBaru = $item->location?->fullName() ?? 'lokasi baru';

                ItemMovement::create([
                    'item_id' => $item->id,
                    'user_id' => $request->user()->id,
                    'tipe' => 'pindah',
                    'tanggal' => now()->toDateString(),
                    'keterangan' => 'Pemindahan lokasi dari '.$lokasiLama.' ke '.$lokasiBaru.'.',
                ]);
            }

            if ($catatan) {
                // Perubahan status/kondisi lewat form edit juga harus masuk
                // jejak audit, bukan hanya perubahan lewat menu Riwayat.
                ItemMovement::create([
                    'item_id' => $item->id,
                    'user_id' => $request->user()->id,
                    'tipe' => $this->tipeDariStatus($statusLama, $item->status, $kondisiLama, $item->kondisi),
                    'tanggal' => now()->toDateString(),
                    'keterangan' => 'Perubahan data melalui form edit — '.implode('; ', $catatan).'.',
                ]);
            }
        });

        return redirect()
            ->route('admin.barang.show', $item)
            ->with('success', 'Data barang berhasil diperbarui.');
    }

    public function destroy(Request $request, Item $item): RedirectResponse
    {
        ItemMovement::create([
            'item_id' => $item->id,
            'user_id' => $request->user()->id,
            'tipe' => 'keluar',
            'tanggal' => now()->toDateString(),
            'keterangan' => 'Barang dihapus dari daftar inventaris.',
        ]);

        $item->delete();

        return redirect()
            ->route('admin.barang.index')
            ->with('success', 'Barang "'.$item->nama.'" dipindahkan ke sampah. Data masih dapat dipulihkan.');
    }

    /**
     * Hapus beberapa barang sekaligus dari halaman Data Barang.
     * Tetap memakai soft delete agar dapat dipulihkan dari menu Sampah.
     */
    public function bulkDestroy(Request $request, ItemBulkActions $bulk): RedirectResponse
    {
        $this->authorize('manage-inventory');

        $semua = $request->boolean('semua');

        $data = $request->validate([
            'semua' => ['nullable', 'boolean'],
            'ids' => [Rule::requiredIf(fn () => ! $semua), 'array', 'min:1'],
            'ids.*' => ['integer', 'distinct', Rule::exists('items', 'id')->whereNull('deleted_at')],
            'q' => ['nullable', 'string', 'max:120'],
            'category_id' => ['nullable', 'integer', 'exists:categories,id'],
            'location_id' => ['nullable', 'integer', 'exists:locations,id'],
            'supplier_id' => ['nullable', 'integer', 'exists:suppliers,id'],
            'kondisi' => ['nullable', Rule::in(array_keys(ItemKondisi::options()))],
            'status' => ['nullable', Rule::in(array_keys(ItemStatus::options()))],
            'tahun' => ['nullable', 'integer'],
            'konfirmasi' => ['nullable', 'string', 'max:20'],
        ], [
            'ids.required' => 'Pilih minimal satu barang yang akan dihapus.',
            'ids.min' => 'Pilih minimal satu barang yang akan dihapus.',
            'ids.*.integer' => 'Data barang yang dipilih tidak valid.',
            'ids.*.distinct' => 'Ada barang yang terpilih lebih dari sekali.',
            'ids.*.exists' => 'Sebagian barang sudah tidak tersedia. Muat ulang halaman lalu coba lagi.',
        ], [
            'ids' => 'barang terpilih',
            'ids.*' => 'barang terpilih',
        ]);

        // Konfirmasi di browser saja tidak cukup: permintaan "hapus semua"
        // tanpa filter harus disertai kata kunci HAPUS yang diperiksa server.
        $tanpaFilter = collect(['q', 'category_id', 'location_id', 'supplier_id', 'kondisi', 'status', 'tahun'])
            ->every(fn (string $key) => blank($data[$key] ?? null));

        if ($semua && $tanpaFilter && mb_strtoupper(trim((string) ($data['konfirmasi'] ?? ''))) !== 'HAPUS') {
            return back()->with(
                'error',
                'Untuk menghapus SEMUA barang tanpa filter, ketik HAPUS pada kolom konfirmasi.'
            );
        }

        $items = $semua
            ? Item::filter($data)->get()
            : Item::whereIn('id', $data['ids'] ?? [])->get();

        if ($items->isEmpty()) {
            return back()->with('error', 'Tidak ada barang yang cocok untuk dihapus. Muat ulang halaman lalu coba lagi.');
        }

        $jumlah = $bulk->moveToTrash($items, $request->user()->id);

        return back()->with(
            'success',
            $jumlah.' barang dipindahkan ke sampah. Data masih dapat dipulihkan dari menu Sampah.'
        );
    }

    public function trash(Request $request): View
    {
        Item::purgeTrashOlderThan();

        $items = Item::onlyTrashed()
            ->with(['category', 'location'])
            ->when($request->filled('q'), function ($query) use ($request) {
                $q = $request->input('q');
                $query->where(fn ($query) => $query->where('nama', 'like', "%{$q}%")
                    ->orWhere('kode_barang', 'like', "%{$q}%"));
            })
            ->latest('deleted_at')
            ->paginate(12)
            ->withQueryString();

        return view('admin.items.trash', [
            'items' => $items,
            'modeHapus' => $request->input('mode') === 'hapus',
            'modePulihkan' => $request->input('mode') === 'pulihkan',
        ]);
    }

    public function restore(int $id): RedirectResponse
    {
        $item = Item::onlyTrashed()->findOrFail($id);
        $item->restore();

        ItemMovement::create([
            'item_id' => $item->id,
            'user_id' => auth()->id(),
            'tipe' => 'masuk',
            'tanggal' => now()->toDateString(),
            'keterangan' => 'Barang dipulihkan dari sampah.',
        ]);

        return back()->with('success', 'Barang "'.$item->nama.'" berhasil dipulihkan.');
    }

    public function forceDelete(int $id): RedirectResponse
    {
        $this->authorize('manage-inventory');

        $item = Item::onlyTrashed()->findOrFail($id);

        if ($item->foto) {
            Storage::disk('public')->delete($item->foto);
        }

        $nama = $item->nama;
        $item->forceDelete();

        return back()->with('success', 'Barang "'.$nama.'" dihapus permanen.');
    }

    /**
     * Hapus permanen beberapa barang dari halaman Sampah sekaligus.
     */
    public function bulkForceDelete(Request $request, ItemBulkActions $bulk): RedirectResponse
    {
        $this->authorize('manage-inventory');

        $semua = $request->boolean('semua');

        $data = $request->validate([
            'semua' => ['nullable', 'boolean'],
            'ids' => [Rule::requiredIf(fn () => ! $semua), 'array', 'min:1'],
            'ids.*' => ['integer', 'distinct', Rule::exists('items', 'id')->whereNotNull('deleted_at')],
            'q' => ['nullable', 'string', 'max:120'],
        ], [
            'ids.required' => 'Pilih minimal satu barang yang akan dihapus permanen.',
            'ids.min' => 'Pilih minimal satu barang yang akan dihapus permanen.',
            'ids.*.integer' => 'Data barang yang dipilih tidak valid.',
            'ids.*.distinct' => 'Ada barang yang terpilih lebih dari sekali.',
            'ids.*.exists' => 'Sebagian barang sudah tidak ada di sampah. Muat ulang halaman lalu coba lagi.',
        ], [
            'ids' => 'barang terpilih',
            'ids.*' => 'barang terpilih',
        ]);

        $items = Item::onlyTrashed()
            ->when($semua && filled($data['q'] ?? null), function ($query) use ($data) {
                $q = $data['q'];
                $query->where(fn ($query) => $query->where('nama', 'like', "%{$q}%")
                    ->orWhere('kode_barang', 'like', "%{$q}%"));
            })
            ->when(! $semua, fn ($query) => $query->whereIn('id', $data['ids'] ?? []))
            ->get();

        if ($items->isEmpty()) {
            return back()->with('error', 'Tidak ada barang di sampah yang cocok untuk dihapus.');
        }

        $jumlah = $bulk->forceDelete($items);

        return back()->with('success', $jumlah.' barang dihapus permanen.');
    }

    /**
     * Pulihkan beberapa barang dari halaman Sampah sekaligus.
     */
    public function bulkRestore(Request $request, ItemBulkActions $bulk): RedirectResponse
    {
        $this->authorize('manage-inventory');

        $semua = $request->boolean('semua');

        $data = $request->validate([
            'semua' => ['nullable', 'boolean'],
            'ids' => [Rule::requiredIf(fn () => ! $semua), 'array', 'min:1'],
            'ids.*' => ['integer', 'distinct', Rule::exists('items', 'id')->whereNotNull('deleted_at')],
            'q' => ['nullable', 'string', 'max:120'],
        ], [
            'ids.required' => 'Pilih minimal satu barang yang akan dipulihkan.',
            'ids.min' => 'Pilih minimal satu barang yang akan dipulihkan.',
            'ids.*.integer' => 'Data barang yang dipilih tidak valid.',
            'ids.*.distinct' => 'Ada barang yang terpilih lebih dari sekali.',
            'ids.*.exists' => 'Sebagian barang sudah tidak ada di sampah. Muat ulang halaman lalu coba lagi.',
        ], [
            'ids' => 'barang terpilih',
            'ids.*' => 'barang terpilih',
        ]);

        $items = Item::onlyTrashed()
            ->when($semua && filled($data['q'] ?? null), function ($query) use ($data) {
                $q = $data['q'];
                $query->where(fn ($query) => $query->where('nama', 'like', "%{$q}%")
                    ->orWhere('kode_barang', 'like', "%{$q}%"));
            })
            ->when(! $semua, fn ($query) => $query->whereIn('id', $data['ids'] ?? []))
            ->get();

        if ($items->isEmpty()) {
            return back()->with('error', 'Tidak ada barang di sampah yang cocok untuk dipulihkan.');
        }

        $jumlah = $bulk->restore($items, $request->user()->id);

        return redirect()
            ->route('admin.barang.trash')
            ->with('success', $jumlah.' barang berhasil dipulihkan ke daftar inventaris.');
    }

    public function kode(Request $request): JsonResponse
    {
        $request->validate(['category_id' => ['required', 'exists:categories,id']]);

        return response()->json([
            'kode' => Item::generateKode((int) $request->input('category_id')),
        ]);
    }

    public function qr(Item $item): View
    {
        $url = route('public.item', $item->qr_token);

        return view('admin.items.qr', compact('item', 'url'));
    }

    public function qrDownload(Item $item): Response
    {
        $svg = QrCode::format('svg')
            ->size(700)
            ->margin(2)
            ->errorCorrection('H')
            ->generate(route('public.item', $item->qr_token));

        return response($svg, 200, [
            'Content-Type' => 'image/svg+xml',
            'Content-Disposition' => 'attachment; filename="qr-'.$item->kode_barang.'.svg"',
        ]);
    }

    public function labels(Request $request): View|RedirectResponse
    {
        $ids = $request->input('ids');

        if (is_array($ids) || is_string($ids)) {
            $ids = is_array($ids) ? $ids : explode(',', $ids);
            $ids = array_values(array_filter(array_map('intval', $ids)));

            if (empty($ids)) {
                return back()->with('error', 'Pilih minimal satu barang untuk dicetak labelnya.');
            }

            $items = Item::with(['category', 'location'])->whereIn('id', $ids)->orderBy('kode_barang')->get();

            return view('admin.items.labels', compact('items'));
        }

        $items = Item::with(['category', 'location'])
            ->when($request->filled('q'), function ($query) use ($request) {
                $q = $request->input('q');
                $query->where(fn ($query) => $query->where('nama', 'like', "%{$q}%")
                    ->orWhere('kode_barang', 'like', "%{$q}%"));
            })
            ->orderBy('kode_barang')
            ->paginate(24)
            ->withQueryString();

        return view('admin.items.label-select', compact('items'));
    }

    public function importForm(): View
    {
        return view('admin.items.import');
    }

    public function importTemplate(): StreamedResponse
    {
        return response()->streamDownload(function () {
            $handle = fopen('php://output', 'w');

            fwrite($handle, "\xEF\xBB\xBF");

            fputcsv($handle, [
                'nama', 'kategori', 'lokasi', 'merk', 'model', 'serial_number',
                'tahun_pengadaan', 'tanggal_pengadaan', 'harga', 'kondisi',
                'status', 'penanggung_jawab', 'supplier', 'keterangan',
            ]);

            fputcsv($handle, [
                'Komputer Desktop', 'Komputer', 'Ruang Tata Usaha', 'Lenovo', 'ThinkCentre M70q',
                'SN-CONTOH-001', '2024', '2024-03-15', '8500000', 'baik',
                'aktif', 'Budi Santoso', 'CV Sumber Komputer', 'Contoh baris — hapus sebelum mengimpor.',
            ]);

            fclose($handle);
        }, 'template-impor-barang.csv', ['Content-Type' => 'text/csv; charset=UTF-8']);
    }

    public function import(Request $request, ItemImporter $importer): RedirectResponse
    {
        $this->authorize('manage-inventory');

        $request->validate([
            // Cek ekstensi, bukan MIME: CSV dari Excel sering terdeteksi
            // sebagai application/vnd.ms-excel dan akan ditolak oleh mimes.
            'file' => ['required', 'file', 'extensions:csv,txt', 'max:4096'],
        ], [
            'file.required' => 'Pilih berkas CSV yang akan diimpor.',
            'file.extensions' => 'Berkas harus berformat CSV atau TXT.',
            'file.max' => 'Ukuran berkas maksimal 4 MB.',
        ], [
            'file' => 'berkas CSV',
        ]);

        $hasil = $importer->import($request->file('file'), $request->user());

        $pesan = $hasil['created'].' barang berhasil diimpor.';

        if ($hasil['skipped']) {
            $pesan .= ' '.count($hasil['skipped']).' baris dilewati.';
        }

        return redirect()
            ->route('admin.barang.import.form')
            ->with($hasil['created'] > 0 ? 'success' : 'error', $pesan)
            ->with('import_errors', $hasil['skipped']);
    }

    private function labelStatus(?string $status): string
    {
        return ItemStatus::tryFrom((string) $status)?->label() ?? (string) $status;
    }

    private function labelKondisi(?string $kondisi): string
    {
        return ItemKondisi::tryFrom((string) $kondisi)?->label() ?? (string) $kondisi;
    }

    /**
     * Pilih jenis riwayat yang paling mewakili perubahan status/kondisi.
     */
    private function tipeDariStatus(?string $statusLama, ?string $statusBaru, ?string $kondisiLama, ?string $kondisiBaru): string
    {
        return match ($statusBaru) {
            'maintenance' => 'perbaikan',
            'tidak_aktif' => 'keluar',
            'dipinjam' => 'pinjam',
            'aktif' => 'masuk',
            default => $kondisiLama !== $kondisiBaru ? 'perbaikan' : 'masuk',
        };
    }

    private function validated(Request $request, ?Item $item = null): array
    {
        return $request->validate([
            'kode_barang' => ['nullable', 'string', 'max:40', 'unique:items,kode_barang'.($item ? ','.$item->id : '')],
            'nama' => ['required', 'string', 'max:180'],
            'category_id' => ['required', 'exists:categories,id'],
            'location_id' => ['required', 'exists:locations,id'],
            'supplier_id' => ['nullable', 'exists:suppliers,id'],
            'merk' => ['nullable', 'string', 'max:100'],
            'model' => ['nullable', 'string', 'max:100'],
            'serial_number' => ['nullable', 'string', 'max:120'],
            'tahun_pengadaan' => ['nullable', 'integer', 'min:1990', 'max:'.(date('Y') + 1)],
            'tanggal_pengadaan' => ['nullable', 'date'],
            'harga' => ['nullable', 'numeric', 'min:0', 'max:9999999999999.99'],
            'kondisi' => ['required', Rule::enum(ItemKondisi::class)],
            'status' => ['required', Rule::enum(ItemStatus::class)],
            'penanggung_jawab' => ['nullable', 'string', 'max:150'],
            'keterangan' => ['nullable', 'string', 'max:2000'],
            'foto' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ], [], [
            'kode_barang' => 'kode barang',
            'category_id' => 'kategori',
            'location_id' => 'lokasi',
            'supplier_id' => 'supplier',
            'serial_number' => 'nomor seri',
            'tahun_pengadaan' => 'tahun pengadaan',
            'tanggal_pengadaan' => 'tanggal pengadaan',
            'penanggung_jawab' => 'penanggung jawab',
        ]);
    }
}
