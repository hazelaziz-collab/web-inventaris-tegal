<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Item;
use App\Models\Supplier;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class SupplierController extends Controller
{
    public function index(Request $request): View
    {
        $suppliers = Supplier::withCount('items')
            ->withSum('items', 'harga')
            ->when($request->filled('q'), function ($query) use ($request) {
                $q = $request->input('q');
                $query->where(function ($query) use ($q) {
                    $query->where('nama', 'like', "%{$q}%")
                        ->orWhere('kontak', 'like', "%{$q}%")
                        ->orWhere('telepon', 'like', "%{$q}%")
                        ->orWhere('email', 'like', "%{$q}%")
                        ->orWhere('alamat', 'like', "%{$q}%");
                });
            })
            ->when($request->input('status') === 'dipakai', fn ($query) => $query->whereHas('items'))
            ->when($request->input('status') === 'kosong', fn ($query) => $query->whereDoesntHave('items'))
            ->orderBy('nama')
            ->paginate(10)
            ->withQueryString();

        // Ringkasan kecil: berapa penyedia aktif dan nilai aset yang tercatat
        // lewat penyedia, supaya halaman ini tidak sekadar daftar kontak.
        $ringkasan = [
            'total' => Supplier::count(),
            'dipakai' => Supplier::whereHas('items')->count(),
            'nilai' => (int) round((float) Item::whereNotNull('supplier_id')->sum('harga')),
        ];

        return view('admin.suppliers.index', compact('suppliers', 'ringkasan'));
    }

    public function create(): View
    {
        return view('admin.suppliers.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validated($request);
        Supplier::create($data);

        return redirect()->route('admin.supplier.index')->with('success', 'Supplier "'.$data['nama'].'" berhasil ditambahkan.');
    }

    public function show(Supplier $supplier): View
    {
        $supplier->loadCount('items')->loadSum('items', 'harga');

        $items = $supplier->items()
            ->with(['category', 'location'])
            ->orderBy('nama')
            ->paginate(12)
            ->withQueryString();

        $ringkasan = [
            'unit' => (int) $supplier->items_count,
            'nilai' => (int) round((float) ($supplier->items_sum_harga ?? 0)),
            'kategori' => $supplier->items()->distinct()->count('category_id'),
            'lokasi' => $supplier->items()->distinct()->count('location_id'),
        ];

        return view('admin.suppliers.show', compact('supplier', 'items', 'ringkasan'));
    }

    public function edit(Supplier $supplier): View
    {
        return view('admin.suppliers.edit', compact('supplier'));
    }

    public function update(Request $request, Supplier $supplier): RedirectResponse
    {
        $supplier->update($this->validated($request));

        return redirect()->route('admin.supplier.index')->with('success', 'Data supplier berhasil diperbarui.');
    }

    public function destroy(Supplier $supplier): RedirectResponse
    {
        $supplier->delete();

        return back()->with('success', 'Supplier "'.$supplier->nama.'" berhasil dihapus. Barang terkait tetap tersimpan tanpa supplier.');
    }

    private function validated(Request $request): array
    {
        return $request->validate([
            'nama' => ['required', 'string', 'max:150'],
            'kontak' => ['nullable', 'string', 'max:120'],
            'telepon' => ['nullable', 'string', 'max:40'],
            'email' => ['nullable', 'email', 'max:150'],
            'alamat' => ['nullable', 'string', 'max:500'],
        ], [], [
            'nama' => 'nama supplier',
            'kontak' => 'nama kontak',
            'telepon' => 'nomor telepon',
            'email' => 'email',
            'alamat' => 'alamat',
        ]);
    }
}
