<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\DamageReport;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DamageReportController extends Controller
{
    public function index(Request $request): View
    {
        $reports = DamageReport::with(['item.category', 'item.location', 'user', 'resolver'])
            ->when($request->filled('status'), fn ($query) => $query->where('status', $request->input('status')))
            ->when($request->filled('q'), function ($query) use ($request) {
                $q = $request->input('q');
                $query->where(function ($query) use ($q) {
                    $query->where('nama_pelapor', 'like', "%{$q}%")
                        ->orWhere('deskripsi', 'like', "%{$q}%")
                        ->orWhere('item_nama', 'like', "%{$q}%")
                        ->orWhere('item_kode', 'like', "%{$q}%")
                        ->orWhereHas('item', function ($query) use ($q) {
                            $query->where('nama', 'like', "%{$q}%")->orWhere('kode_barang', 'like', "%{$q}%");
                        });
                });
            })
            ->latest()
            ->paginate(15)
            ->withQueryString();

        $ringkasan = [
            'total' => DamageReport::count(),
            'baru' => DamageReport::where('status', 'baru')->count(),
            'diproses' => DamageReport::where('status', 'diproses')->count(),
            'selesai' => DamageReport::where('status', 'selesai')->count(),
        ];

        return view('admin.damage-reports.index', compact('reports', 'ringkasan'));
    }

    public function update(Request $request, DamageReport $report): RedirectResponse
    {
        $data = $request->validate([
            'status' => ['required', 'in:baru,diproses,selesai,ditolak'],
            'catatan_admin' => ['nullable', 'string', 'max:1000'],
        ], [], [
            'status' => 'status laporan',
            'catatan_admin' => 'catatan administrator',
        ]);

        $data['resolved_by'] = in_array($data['status'], ['selesai', 'ditolak'], true)
            ? $request->user()->id
            : null;
        $data['resolved_at'] = in_array($data['status'], ['selesai', 'ditolak'], true)
            ? now()
            : null;

        $report->update($data);

        return back()->with('success', 'Laporan dari "'.$report->nama_pelapor.'" diperbarui menjadi '.$report->statusLabel().'.');
    }

    public function destroy(DamageReport $report): RedirectResponse
    {
        $report->delete();

        return back()->with('success', 'Laporan kerusakan dihapus.');
    }
}
