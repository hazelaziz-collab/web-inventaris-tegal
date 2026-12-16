<?php

namespace App\Http\Controllers\Admin;

use App\Enums\MovementType;
use App\Http\Controllers\Controller;
use App\Models\Item;
use App\Models\ItemMovement;
use App\Models\Location;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class MovementController extends Controller
{
    public function index(Request $request): View
    {
        $movements = ItemMovement::with(['item.category', 'user'])
            ->when($request->filled('q'), function ($query) use ($request) {
                $q = $request->input('q');
                $query->where(function ($query) use ($q) {
                    $query->where('item_nama', 'like', "%{$q}%")
                        ->orWhere('item_kode', 'like', "%{$q}%")
                        ->orWhereHas('item', function ($query) use ($q) {
                            $query->where('nama', 'like', "%{$q}%")
                                ->orWhere('kode_barang', 'like', "%{$q}%");
                        });
                });
            })
            ->when($request->filled('tipe'), fn ($query) => $query->where('tipe', $request->input('tipe')))
            ->when($request->filled('dari'), fn ($query) => $query->whereDate('tanggal', '>=', $request->input('dari')))
            ->when($request->filled('sampai'), fn ($query) => $query->whereDate('tanggal', '<=', $request->input('sampai')))
            ->when($request->boolean('terlambat'), function ($query) {
                $query->where('tipe', 'pinjam')
                    ->whereNotNull('jatuh_tempo')
                    ->whereDate('jatuh_tempo', '<', today())
                    ->whereHas('item', fn ($query) => $query->where('status', 'dipinjam'));
            })
            ->latest('tanggal')
            ->latest('id')
            ->paginate(15)
            ->withQueryString();

        $pinjamAktif = ItemMovement::query()
            ->where('tipe', 'pinjam')
            ->whereHas('item', fn ($query) => $query->where('status', 'dipinjam'));

        $ringkasan = [
            'total' => ItemMovement::count(),
            'bulan_ini' => ItemMovement::whereMonth('tanggal', now()->month)
                ->whereYear('tanggal', now()->year)
                ->count(),
            'perbaikan' => ItemMovement::where('tipe', 'perbaikan')->count(),
            'pinjam' => (clone $pinjamAktif)->count(),
            'terlambat' => (clone $pinjamAktif)
                ->whereNotNull('jatuh_tempo')
                ->whereDate('jatuh_tempo', '<', today())
                ->count(),
        ];

        return view('admin.movements.index', compact('movements', 'ringkasan'));
    }

    public function create(Request $request): View
    {
        $items = Item::with('location')->orderBy('nama')->get();
        $locations = Location::orderBy('nama')->get();
        $itemTerpilih = $request->integer('item_id') ?: null;

        return view('admin.movements.create', compact('items', 'locations', 'itemTerpilih'));
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'item_id' => ['required', 'exists:items,id'],
            'tipe' => ['required', 'in:masuk,keluar,pinjam,kembali,perbaikan,pindah'],
            'tanggal' => ['required', 'date'],
            'peminjam' => ['nullable', 'string', 'max:150'],
            'jatuh_tempo' => ['nullable', 'date', 'after_or_equal:tanggal'],
            'location_id' => ['nullable', 'exists:locations,id'],
            'keterangan' => ['nullable', 'string', 'max:1000'],
        ], [], [
            'item_id' => 'barang',
            'tipe' => 'jenis transaksi',
            'peminjam' => 'nama peminjam',
            'jatuh_tempo' => 'jatuh tempo',
            'location_id' => 'lokasi tujuan',
        ]);

        if ($data['tipe'] === 'pinjam' && empty($data['peminjam'])) {
            throw ValidationException::withMessages([
                'peminjam' => 'Nama peminjam wajib diisi untuk transaksi peminjaman.',
            ]);
        }

        if ($data['tipe'] === 'pindah' && empty($data['location_id'])) {
            throw ValidationException::withMessages([
                'location_id' => 'Pilih lokasi tujuan untuk transaksi pemindahan.',
            ]);
        }

        $data['user_id'] = $request->user()->id;

        // Jangan simpan data yang tidak relevan dengan jenis transaksi.
        if (! in_array($data['tipe'], ['pinjam'], true)) {
            $data['peminjam'] = null;
            $data['jatuh_tempo'] = null;
        }

        if ($data['tipe'] !== 'pindah') {
            $data['location_id'] = null;
        }

        $movement = DB::transaction(function () use ($data) {
            $item = Item::lockForUpdate()->findOrFail($data['item_id']);

            // Jaga agar riwayat transaksi tetap logis: barang yang sedang
            // dipinjam tidak bisa dipinjam lagi, dan pengembalian hanya sah
            // untuk barang yang memang sedang dipinjam.
            if ($data['tipe'] === 'pinjam' && $item->status === 'dipinjam') {
                throw ValidationException::withMessages([
                    'tipe' => 'Barang "'.$item->nama.'" masih dipinjam. Catat pengembalian terlebih dahulu.',
                ]);
            }

            if ($data['tipe'] === 'kembali' && $item->status !== 'dipinjam') {
                throw ValidationException::withMessages([
                    'tipe' => 'Barang "'.$item->nama.'" tidak sedang dipinjam, sehingga tidak dapat dikembalikan.',
                ]);
            }

            if ($data['tipe'] === 'pindah' && (int) $item->location_id === (int) $data['location_id']) {
                throw ValidationException::withMessages([
                    'location_id' => 'Lokasi tujuan sama dengan lokasi barang saat ini.',
                ]);
            }

            $perubahan = [];
            $statusHasil = MovementType::tryFrom($data['tipe'])?->itemStatus();

            if ($statusHasil) {
                $perubahan['status'] = $statusHasil->value;
            }

            if ($data['tipe'] === 'pindah') {
                $lokasiAsal = $item->location?->fullName() ?? 'lokasi sebelumnya';
                $lokasiTujuan = Location::find($data['location_id'])?->fullName() ?? 'lokasi baru';
                $perubahan['location_id'] = $data['location_id'];

                if (empty($data['keterangan'])) {
                    $data['keterangan'] = 'Pemindahan lokasi dari '.$lokasiAsal.' ke '.$lokasiTujuan.'.';
                }
            }

            if ($perubahan) {
                $item->update($perubahan);
            }

            return ItemMovement::create($data);
        });

        return redirect()
            ->route('admin.barang.show', $movement->item_id)
            ->with('success', 'Riwayat "'.$movement->tipeLabel().'" berhasil dicatat dan status barang diperbarui.');
    }
}
