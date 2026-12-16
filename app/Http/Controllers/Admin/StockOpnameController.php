<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Item;
use App\Models\Location;
use App\Models\StockOpname;
use App\Models\StockOpnameItem;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class StockOpnameController extends Controller
{
    public function index(Request $request): View
    {
        $opnames = StockOpname::with(['location', 'creator'])
            ->withCount([
                'items as total_item',
                'items as ditemukan' => fn ($query) => $query->where('status', 'ditemukan'),
                'items as tidak_ditemukan' => fn ($query) => $query->where('status', 'tidak_ditemukan'),
                'items as selisih' => fn ($query) => $query->where('status', 'selisih'),
                'items as belum' => fn ($query) => $query->where('status', 'belum'),
            ])
            ->when($request->filled('status'), fn ($query) => $query->where('status', $request->input('status')))
            ->latest('tanggal')
            ->latest('id')
            ->paginate(10)
            ->withQueryString();

        return view('admin.opnames.index', compact('opnames'));
    }

    public function create(): View
    {
        $locations = Location::orderBy('nama')->get();

        return view('admin.opnames.create', compact('locations'));
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'nama' => ['required', 'string', 'max:150'],
            'tanggal' => ['required', 'date'],
            'location_id' => ['nullable', 'exists:locations,id'],
            'catatan' => ['nullable', 'string', 'max:1000'],
        ], [], [
            'nama' => 'nama kegiatan',
            'tanggal' => 'tanggal cek fisik',
            'location_id' => 'lokasi',
        ]);

        $items = Item::query()
            ->when($data['location_id'] ?? null, fn ($query, $location) => $query->where('location_id', $location))
            ->get(['id', 'nama', 'kode_barang']);

        if ($items->isEmpty()) {
            return back()->withInput()->with('error', 'Tidak ada barang pada lokasi tersebut. Pilih lokasi lain atau tambahkan barang terlebih dahulu.');
        }

        $opname = DB::transaction(function () use ($data, $items, $request) {
            $opname = StockOpname::create([
                'nama' => $data['nama'],
                'tanggal' => $data['tanggal'],
                'location_id' => $data['location_id'] ?? null,
                'catatan' => $data['catatan'] ?? null,
                'status' => 'draft',
                'created_by' => $request->user()->id,
            ]);

            $rows = $items->map(fn ($item) => [
                'stock_opname_id' => $opname->id,
                'item_id' => $item->id,
                // Salinan identitas agar hasil opname tetap terbaca bila
                // barangnya kelak dihapus permanen.
                'item_nama' => $item->nama,
                'item_kode' => $item->kode_barang,
                'status' => 'belum',
                'created_at' => now(),
                'updated_at' => now(),
            ])->all();

            StockOpnameItem::insert($rows);

            return $opname;
        });

        return redirect()
            ->route('admin.opname.show', $opname)
            ->with('success', 'Kegiatan cek fisik dibuat dengan '.$items->count().' barang. Mulai pindai QR atau tandai manual.');
    }

    public function show(Request $request, StockOpname $opname): View
    {
        $opname->load(['location', 'creator']);

        $items = $opname->items()
            ->with(['item.category', 'item.location', 'checker'])
            ->when($request->filled('status'), fn ($query) => $query->where('status', $request->input('status')))
            ->when($request->filled('q'), function ($query) use ($request) {
                $q = $request->input('q');
                $query->where(function ($query) use ($q) {
                    $query->whereHas('item', function ($query) use ($q) {
                        $query->where('nama', 'like', "%{$q}%")->orWhere('kode_barang', 'like', "%{$q}%");
                    })->orWhere('item_nama', 'like', "%{$q}%")->orWhere('item_kode', 'like', "%{$q}%");
                });
            })
            ->orderBy('id')
            ->paginate(25)
            ->withQueryString();

        $ringkasan = [
            'total' => $opname->items()->count(),
            'ditemukan' => $opname->items()->where('status', 'ditemukan')->count(),
            'tidak_ditemukan' => $opname->items()->where('status', 'tidak_ditemukan')->count(),
            'selisih' => $opname->items()->where('status', 'selisih')->count(),
            'belum' => $opname->items()->where('status', 'belum')->count(),
        ];

        return view('admin.opnames.show', compact('opname', 'items', 'ringkasan'));
    }

    public function scan(Request $request, StockOpname $opname): RedirectResponse
    {
        $request->validate([
            'kode' => ['required', 'string', 'max:255'],
        ], [
            'kode.required' => 'Hasil pindai tidak terbaca. Coba ulangi atau masukkan kode manual.',
        ]);

        if ($opname->isSelesai()) {
            return back()->with('error', 'Kegiatan cek fisik sudah diselesaikan dan tidak dapat diubah.');
        }

        $kode = trim($request->input('kode'));

        if (preg_match('~/p/([A-Za-z0-9\-]+)~', $kode, $matches)) {
            $kode = $matches[1];
        }

        $item = Item::where('qr_token', $kode)->orWhere('kode_barang', $kode)->first();

        if (! $item) {
            return back()->with('error', 'Barang dengan kode "'.$kode.'" tidak ditemukan.');
        }

        $baris = $opname->items()->where('item_id', $item->id)->first();

        if (! $baris) {
            return back()->with('error', 'Barang "'.$item->nama.'" tidak termasuk dalam kegiatan cek fisik ini.');
        }

        $baris->update([
            'status' => 'ditemukan',
            'checked_by' => $request->user()->id,
            'checked_at' => now(),
        ]);

        return back()->with('success', 'Barang "'.$item->nama.'" ('.$item->kode_barang.') ditandai ditemukan.');
    }

    public function mark(Request $request, StockOpname $opname, Item $item): RedirectResponse
    {
        $data = $request->validate([
            'status' => ['required', 'in:ditemukan,tidak_ditemukan,selisih,belum'],
            'catatan' => ['nullable', 'string', 'max:500'],
        ], [], [
            'status' => 'status pemeriksaan',
            'catatan' => 'catatan',
        ]);

        if ($opname->isSelesai()) {
            return back()->with('error', 'Kegiatan cek fisik sudah diselesaikan dan tidak dapat diubah.');
        }

        $baris = $opname->items()->where('item_id', $item->id)->firstOrFail();

        $baris->update([
            'status' => $data['status'],
            'catatan' => $data['catatan'] ?? $baris->catatan,
            'checked_by' => $request->user()->id,
            'checked_at' => now(),
        ]);

        return back()->with('success', 'Status "'.$item->nama.'" diperbarui menjadi '.$baris->statusLabel().'.');
    }

    public function finalize(Request $request, StockOpname $opname): RedirectResponse
    {
        if ($opname->isSelesai()) {
            return back()->with('error', 'Kegiatan cek fisik ini sudah selesai.');
        }

        DB::transaction(function () use ($opname, $request) {
            $opname->items()
                ->where('status', 'belum')
                ->update([
                    'status' => 'tidak_ditemukan',
                    'checked_by' => $request->user()->id,
                    'checked_at' => now(),
                    'updated_at' => now(),
                ]);

            $opname->update([
                'status' => 'selesai',
                'completed_at' => now(),
            ]);
        });

        return redirect()
            ->route('admin.opname.show', $opname)
            ->with('success', 'Cek fisik diselesaikan. Barang yang belum diperiksa ditandai sebagai tidak ditemukan.');
    }

    public function destroy(StockOpname $opname): RedirectResponse
    {
        if ($opname->isSelesai()) {
            return back()->with('error', 'Kegiatan cek fisik yang sudah selesai tidak dapat dihapus.');
        }

        $opname->delete();

        return redirect()
            ->route('admin.opname.index')
            ->with('success', 'Kegiatan cek fisik dihapus.');
    }
}
