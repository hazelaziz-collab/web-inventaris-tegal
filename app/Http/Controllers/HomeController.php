<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Item;
use App\Models\ItemMovement;
use App\Models\Location;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class HomeController extends Controller
{
    public function index(): View
    {
        $stats = [
            'items' => Item::count(),
            'categories' => Category::count(),
            'locations' => Location::count(),
            'value' => Item::sum('harga'),
            'baik' => Item::where('kondisi', 'baik')->count(),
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
            'kode' => ['required', 'string', 'max:60'],
        ], [
            'kode.required' => 'Masukkan kode barang atau kode QR terlebih dahulu.',
        ]);

        $kode = trim($request->input('kode'));

        // Jika yang ditempel adalah URL hasil scan, ambil token di belakangnya.
        if (preg_match('~/p/([A-Za-z0-9\-]+)~', $kode, $matches)) {
            $kode = $matches[1];
        }

        $item = Item::where('qr_token', $kode)
            ->orWhere('kode_barang', $kode)
            ->first();

        if (! $item) {
            return back()->with('error', 'Barang dengan kode "'.$kode.'" tidak ditemukan. Periksa kembali kode tersebut.');
        }

        return redirect()->route('public.item', $item->qr_token);
    }

    public function stats(): array
    {
        return [
            'total' => Item::count(),
            'kondisi' => DB::table('items')
                ->select('kondisi', DB::raw('count(*) as jumlah'))
                ->groupBy('kondisi')
                ->pluck('jumlah', 'kondisi'),
            'pengguna' => User::count(),
        ];
    }
}
