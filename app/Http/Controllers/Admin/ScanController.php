<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Item;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ScanController extends Controller
{
    public function index(): View
    {
        $ringkasan = [
            'total' => Item::count(),
            'terverifikasi' => Item::whereNotNull('qr_token')->count(),
        ];

        return view('admin.scan.index', compact('ringkasan'));
    }

    public function resolve(Request $request): RedirectResponse
    {
        $request->validate([
            'kode' => ['required', 'string', 'max:255'],
        ], [
            'kode.required' => 'Hasil pindai tidak terbaca. Coba ulangi atau masukkan kode manual.',
        ]);

        $kode = trim($request->input('kode'));

        if (preg_match('~/p/([A-Za-z0-9\-]+)~', $kode, $matches)) {
            $kode = $matches[1];
        }

        $item = Item::with('category')
            ->where('qr_token', $kode)
            ->orWhere('kode_barang', $kode)
            ->first();

        if (! $item) {
            return back()->with('error', 'QR / kode "'.$kode.'" tidak terdaftar dalam inventaris.');
        }

        return redirect()
            ->route('admin.barang.show', $item)
            ->with('success', 'QR terverifikasi: '.$item->kode_barang.' — '.$item->nama.'.');
    }
}
