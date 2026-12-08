<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Item;
use App\Models\ItemMovement;
use App\Models\Location;
use App\Models\Supplier;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;
use SimpleSoftwareIO\QrCode\Facades\QrCode;
use Symfony\Component\HttpFoundation\Response;

class ItemController extends Controller
{
    public function index(Request $request): View
    {
        $filters = $request->only([
            'q', 'category_id', 'location_id', 'kondisi', 'status', 'tahun', 'sort', 'direction',
        ]);

        $items = Item::with(['category', 'location'])
            ->filter($filters)
            ->sort($filters['sort'] ?? null, $filters['direction'] ?? null)
            ->paginate(12)
            ->withQueryString();

        $categories = Category::orderBy('nama')->get();
        $locations = Location::orderBy('nama')->get();

        $ringkasan = [
            'total' => Item::count(),
            'nilai' => Item::sum('harga'),
            'rusak' => Item::whereIn('kondisi', ['rusak_ringan', 'rusak_berat'])->count(),
            'maintenance' => Item::where('status', 'maintenance')->count(),
        ];

        return view('admin.items.index', compact('items', 'categories', 'locations', 'filters', 'ringkasan'));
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

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validated($request);
        $data['created_by'] = $request->user()->id;

        if ($request->hasFile('foto')) {
            $data['foto'] = $request->file('foto')->store('items', 'public');
        }

        if (empty($data['kode_barang'])) {
            unset($data['kode_barang']);
        }

        $item = Item::create($data);

        ItemMovement::create([
            'item_id' => $item->id,
            'user_id' => $request->user()->id,
            'tipe' => 'masuk',
            'tanggal' => $item->tanggal_pengadaan ?: now()->toDateString(),
            'keterangan' => 'Pencatatan awal barang inventaris.',
        ]);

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

    public function update(Request $request, Item $item): RedirectResponse
    {
        $data = $this->validated($request, $item);
        $data['updated_by'] = $request->user()->id;

        if ($request->hasFile('foto')) {
            if ($item->foto) {
                Storage::disk('public')->delete($item->foto);
            }

            $data['foto'] = $request->file('foto')->store('items', 'public');
        }

        if ($request->boolean('hapus_foto') && $item->foto) {
            Storage::disk('public')->delete($item->foto);
            $data['foto'] = null;
        }

        if (empty($data['kode_barang'])) {
            unset($data['kode_barang']);
        }

        $lokasiLama = $item->location_id;
        $item->update($data);

        if ((int) $lokasiLama !== (int) $item->location_id) {
            ItemMovement::create([
                'item_id' => $item->id,
                'user_id' => $request->user()->id,
                'tipe' => 'pindah',
                'tanggal' => now()->toDateString(),
                'keterangan' => 'Pemindahan lokasi penyimpanan barang.',
            ]);
        }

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

    public function trash(Request $request): View
    {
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

        return view('admin.items.trash', compact('items'));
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
        $item = Item::onlyTrashed()->findOrFail($id);

        if ($item->foto) {
            Storage::disk('public')->delete($item->foto);
        }

        $nama = $item->nama;
        $item->forceDelete();

        return back()->with('success', 'Barang "'.$nama.'" dihapus permanen.');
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
            'harga' => ['nullable', 'numeric', 'min:0'],
            'kondisi' => ['required', 'in:baik,rusak_ringan,rusak_berat'],
            'status' => ['required', 'in:aktif,dipinjam,maintenance,tidak_aktif'],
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
