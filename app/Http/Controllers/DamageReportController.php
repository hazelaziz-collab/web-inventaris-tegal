<?php

namespace App\Http\Controllers;

use App\Models\DamageReport;
use App\Models\Item;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class DamageReportController extends Controller
{
    public function store(Request $request, string $token): RedirectResponse
    {
        $item = Item::where('qr_token', $token)->firstOrFail();

        $request->merge([
            'nama_pelapor' => trim((string) $request->input('nama_pelapor')) ?: ($request->user()?->name ?? ''),
        ]);

        // Honeypot sederhana: kolom tersembunyi ini tidak pernah diisi manusia.
        // Bot yang mengisinya dianggap spam dan tidak disimpan.
        if (filled($request->input('situs_web'))) {
            return redirect()
                ->route('public.item', $item->qr_token)
                ->with('success', 'Terima kasih. Laporan Anda sudah diterima dan akan diperiksa oleh administrator inventaris.');
        }

        $data = $request->validate([
            'nama_pelapor' => ['required', 'string', 'max:120'],
            'kontak' => ['nullable', 'string', 'max:100'],
            'deskripsi' => ['required', 'string', 'min:10', 'max:1000'],
        ], [
            'nama_pelapor.required' => 'Nama pelapor wajib diisi.',
            'deskripsi.required' => 'Jelaskan kondisi kerusakan yang ditemukan.',
            'deskripsi.min' => 'Deskripsi minimal 10 karakter agar dapat ditindaklanjuti.',
        ], [
            'nama_pelapor' => 'nama pelapor',
            'kontak' => 'kontak',
            'deskripsi' => 'deskripsi kerusakan',
        ]);

        DamageReport::create([
            'item_id' => $item->id,
            'user_id' => $request->user()?->id,
            'nama_pelapor' => $data['nama_pelapor'],
            'kontak' => $data['kontak'] ?? null,
            'deskripsi' => $data['deskripsi'],
            'status' => 'baru',
        ]);

        return redirect()
            ->route('public.item', $item->qr_token)
            ->with('success', 'Terima kasih. Laporan Anda sudah diterima dan akan diperiksa oleh administrator inventaris.');
    }
}
