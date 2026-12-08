<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Item;
use App\Models\ItemMovement;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class MovementController extends Controller
{
    public function index(Request $request): View
    {
        $movements = ItemMovement::with(['item.category', 'user'])
            ->when($request->filled('q'), function ($query) use ($request) {
                $q = $request->input('q');
                $query->whereHas('item', function ($query) use ($q) {
                    $query->where('nama', 'like', "%{$q}%")->orWhere('kode_barang', 'like', "%{$q}%");
                });
            })
            ->when($request->filled('tipe'), fn ($query) => $query->where('tipe', $request->input('tipe')))
            ->when($request->filled('dari'), fn ($query) => $query->whereDate('tanggal', '>=', $request->input('dari')))
            ->when($request->filled('sampai'), fn ($query) => $query->whereDate('tanggal', '<=', $request->input('sampai')))
            ->latest('tanggal')
            ->latest('id')
            ->paginate(15)
            ->withQueryString();

        $ringkasan = [
            'total' => ItemMovement::count(),
            'bulan_ini' => ItemMovement::whereMonth('tanggal', now()->month)
                ->whereYear('tanggal', now()->year)
                ->count(),
            'perbaikan' => ItemMovement::where('tipe', 'perbaikan')->count(),
            'pinjam' => ItemMovement::where('tipe', 'pinjam')->count(),
        ];

        return view('admin.movements.index', compact('movements', 'ringkasan'));
    }

    public function create(Request $request): View
    {
        $items = Item::orderBy('nama')->get();
        $itemTerpilih = $request->integer('item_id') ?: null;

        return view('admin.movements.create', compact('items', 'itemTerpilih'));
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'item_id' => ['required', 'exists:items,id'],
            'tipe' => ['required', 'in:masuk,keluar,pinjam,kembali,perbaikan,pindah'],
            'tanggal' => ['required', 'date'],
            'keterangan' => ['nullable', 'string', 'max:1000'],
        ], [], [
            'item_id' => 'barang',
            'tipe' => 'jenis transaksi',
        ]);

        $data['user_id'] = $request->user()->id;

        $movement = ItemMovement::create($data);

        return redirect()
            ->route('admin.barang.show', $movement->item_id)
            ->with('success', 'Riwayat "'.$movement->tipeLabel().'" berhasil dicatat.');
    }

    public function destroy(ItemMovement $movement): RedirectResponse
    {
        $itemId = $movement->item_id;
        $movement->delete();

        return redirect()
            ->route('admin.barang.show', $itemId)
            ->with('success', 'Riwayat transaksi berhasil dihapus.');
    }
}
