<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Location;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class LocationController extends Controller
{
    public function index(Request $request): View
    {
        $locations = Location::withCount('items')
            ->when($request->filled('q'), function ($query) use ($request) {
                $q = $request->input('q');
                $query->where('nama', 'like', "%{$q}%")
                    ->orWhere('gedung', 'like', "%{$q}%");
            })
            ->orderBy('nama')
            ->paginate(10)
            ->withQueryString();

        return view('admin.locations.index', compact('locations'));
    }

    public function create(): View
    {
        return view('admin.locations.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validated($request);
        Location::create($data);

        return redirect()->route('admin.lokasi.index')->with('success', 'Lokasi "'.$data['nama'].'" berhasil ditambahkan.');
    }

    public function edit(Location $location): View
    {
        return view('admin.locations.edit', compact('location'));
    }

    public function update(Request $request, Location $location): RedirectResponse
    {
        $location->update($this->validated($request));

        return redirect()->route('admin.lokasi.index')->with('success', 'Lokasi berhasil diperbarui.');
    }

    public function destroy(Location $location): RedirectResponse
    {
        if ($location->items()->withTrashed()->exists()) {
            return back()->with('error', 'Lokasi "'.$location->nama.'" masih digunakan oleh barang, termasuk barang di sampah. Pindahkan atau hapus permanen barang terlebih dahulu.');
        }

        $location->delete();

        return back()->with('success', 'Lokasi "'.$location->nama.'" berhasil dihapus.');
    }

    private function validated(Request $request): array
    {
        return $request->validate([
            'nama' => ['required', 'string', 'max:120'],
            'gedung' => ['nullable', 'string', 'max:120'],
            'lantai' => ['nullable', 'string', 'max:30'],
            'keterangan' => ['nullable', 'string', 'max:500'],
        ], [], [
            'nama' => 'nama lokasi',
        ]);
    }
}
