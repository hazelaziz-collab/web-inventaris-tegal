<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Item;
use App\Models\ItemMovement;
use App\Services\InventoryStats;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class HomeController extends Controller
{
    public function index(InventoryStats $stats): View
    {
        $ringkasan = $stats->get();

        $stats = [
            'items' => $ringkasan['items'],
            'categories' => $ringkasan['categories'],
            'locations' => $ringkasan['locations'],
            'value' => $ringkasan['value'],
            'baik' => (int) ($ringkasan['kondisi']['baik'] ?? 0),
        ];

        $categories = Category::withCount('items')
            ->orderByDesc('items_count')
            ->take(8)
            ->get();

        $latest = Item::with(['category', 'location'])
            ->latest()
            ->take(6)
            ->get();

        $movements = ItemMovement::with('item')
            ->latest('tanggal')
            ->latest('id')
            ->take(5)
            ->get();

        return view('home', compact('stats', 'categories', 'latest', 'movements'));
    }

    public function publicItem(string $token): View
    {
        $item = Item::with(['category', 'location', 'movements' => fn ($q) => $q->limit(6)])
            ->where('qr_token', $token)
            ->firstOrFail();

        return view('public.item', compact('item'));
    }

    public function lookup(Request $request): RedirectResponse
    {
        $request->validate([
            'kode' => ['required', 'string', 'max:255'],
        ], [
            'kode.required' => 'Tempel tautan hasil pemindaian QR terlebih dahulu.',
        ]);

        $kode = trim($request->input('kode'));

        // Jika yang ditempel adalah URL hasil scan, ambil token di belakangnya.
        if (preg_match('~/p/([A-Za-z0-9\-]+)~', $kode, $matches)) {
            $kode = $matches[1];
        }

        // Pencarian publik hanya menerima token QR. Kode barang berurutan
        // (PC-0001, PC-0002, ...) tidak boleh dipakai untuk menelusuri seluruh
        // inventaris tanpa memindai label resmi.
        $item = Item::where('qr_token', $kode)->first();

        if (! $item) {
            return back()->with('error', 'Data barang tidak ditemukan. Pastikan tautan QR yang ditempel sudah benar.');
        }

        return redirect()->route('public.item', $item->qr_token);
    }
}
