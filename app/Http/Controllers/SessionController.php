<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class SessionController extends Controller
{
    /**
     * Perpanjang sesi aktif tanpa memuat ulang halaman.
     * Dipanggil dari tombol "Tetap Masuk" pada peringatan sesi berakhir.
     */
    public function refresh(Request $request): Response
    {
        $request->session()->put('_sesi_diperpanjang', now()->toIso8601String());

        return response()->noContent();
    }
}
