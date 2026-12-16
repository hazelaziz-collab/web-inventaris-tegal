<?php

namespace App\Http\Controllers\Admin;

use App\Enums\ItemKondisi;
use App\Enums\ItemStatus;
use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Item;
use App\Models\Location;
use App\Models\Supplier;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class ReportController extends Controller
{
    public function index(Request $request): View
    {
        $filters = $request->only(['q', 'category_id', 'location_id', 'supplier_id', 'kondisi', 'status', 'tahun']);

        $query = $this->query($filters);

        $items = (clone $query)->orderBy('kode_barang')->paginate(20)->withQueryString();

        $ringkasan = [
            'total' => (clone $query)->count(),
            'nilai' => (int) round((float) (clone $query)->sum('harga')),
            'baik' => (clone $query)->where('kondisi', 'baik')->count(),
            'rusak' => (clone $query)->whereIn('kondisi', ['rusak_ringan', 'rusak_berat'])->count(),
            'maintenance' => (clone $query)->where('status', 'maintenance')->count(),
        ];

        $perKondisi = (clone $query)
            ->selectRaw('kondisi, count(*) as total, sum(harga) as nilai')
            ->groupBy('kondisi')
            ->get();

        $perKategori = (clone $query)
            ->selectRaw('category_id, count(*) as total, sum(harga) as nilai')
            ->groupBy('category_id')
            ->with('category')
            ->get();

        $perSupplier = (clone $query)
            ->selectRaw('supplier_id, count(*) as total, sum(harga) as nilai')
            ->groupBy('supplier_id')
            ->with('supplier')
            ->get()
            ->sortByDesc('nilai')
            ->values();

        $categories = Category::orderBy('nama')->get();
        $locations = Location::orderBy('nama')->get();
        $suppliers = Supplier::orderBy('nama')->get();
        $tahunList = Item::whereNotNull('tahun_pengadaan')
            ->distinct()
            ->orderByDesc('tahun_pengadaan')
            ->pluck('tahun_pengadaan');

        return view('admin.reports.index', compact(
            'items',
            'filters',
            'ringkasan',
            'perKondisi',
            'perKategori',
            'perSupplier',
            'categories',
            'locations',
            'suppliers',
            'tahunList'
        ));
    }

    public function export(Request $request): StreamedResponse
    {
        $filters = $request->only(['q', 'category_id', 'location_id', 'supplier_id', 'kondisi', 'status', 'tahun']);
        $items = $this->query($filters)->orderBy('kode_barang')->get();

        $filename = 'laporan-inventaris-tegal-'.now()->format('Ymd-His').'.csv';

        return response()->streamDownload(function () use ($items) {
            $handle = fopen('php://output', 'w');

            // BOM agar Excel membaca UTF-8 dengan benar.
            fwrite($handle, "\xEF\xBB\xBF");

            fputcsv($handle, [
                'Kode Barang', 'Nama Barang', 'Kategori', 'Lokasi', 'Supplier', 'Merk', 'Model',
                'Serial Number', 'Tahun Pengadaan', 'Tanggal Pengadaan', 'Harga (Rp)',
                'Kondisi', 'Status', 'Penanggung Jawab',
            ]);

            foreach ($items as $item) {
                fputcsv($handle, array_map([$this, 'csvCell'], [
                    $item->kode_barang,
                    $item->nama,
                    $item->category?->nama,
                    $item->location?->nama,
                    $item->supplier?->nama,
                    $item->merk,
                    $item->model,
                    $item->serial_number,
                    $item->tahun_pengadaan,
                    $item->tanggal_pengadaan?->format('Y-m-d'),
                    (int) $item->harga,
                    $item->kondisiLabel(),
                    $item->statusLabel(),
                    $item->penanggung_jawab,
                ]));
            }

            fclose($handle);
        }, $filename, ['Content-Type' => 'text/csv; charset=UTF-8']);
    }

    public function print(Request $request): View
    {
        $filters = $request->only(['q', 'category_id', 'location_id', 'supplier_id', 'kondisi', 'status', 'tahun']);
        $items = $this->query($filters)->orderBy('kode_barang')->get();

        $ringkasan = [
            'total' => $items->count(),
            'nilai' => (int) round((float) $items->sum('harga')),
        ];

        $perSupplier = $items
            ->groupBy(fn (Item $item) => $item->supplier?->nama ?? 'Belum ditentukan')
            ->map(fn ($group) => [
                'total' => $group->count(),
                'nilai' => (int) round((float) $group->sum('harga')),
            ])
            ->sortByDesc('nilai');

        $label = collect([
            'Kategori' => Category::find($request->input('category_id'))?->nama,
            'Lokasi' => Location::find($request->input('location_id'))?->nama,
            'Supplier' => Supplier::find($request->input('supplier_id'))?->nama,
            'Kondisi' => $request->filled('kondisi') ? (ItemKondisi::tryFrom((string) $request->input('kondisi'))?->label()) : null,
            'Status' => $request->filled('status') ? (ItemStatus::tryFrom((string) $request->input('status'))?->label()) : null,
            'Tahun' => $request->input('tahun'),
            'Pencarian' => $request->input('q'),
        ])->filter()->all();

        return view('admin.reports.print', compact('items', 'ringkasan', 'perSupplier', 'label'));
    }

    private function query(array $filters): Builder
    {
        return Item::with(['category', 'location', 'supplier'])->filter($filters);
    }

    /**
     * Cegah CSV formula injection: sel yang diawali =, +, -, atau @ dapat
     * dieksekusi Excel sebagai rumus. Tambahkan apostrof agar dibaca literal.
     */
    private function csvCell(mixed $value): string
    {
        $value = (string) $value;

        return preg_match('/^[=+\-@\t\r]/', $value) ? "'".$value : $value;
    }
}
