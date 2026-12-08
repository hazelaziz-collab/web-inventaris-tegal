<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Laporan Inventaris — Web Inventaris Tegal</title>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="{{ asset('css/app.css') }}" rel="stylesheet">
    <style>
        body { background: #fff; }
        .report-title { font-size: 1.35rem; font-weight: 800; letter-spacing: -.02em; }
        .report-table { font-size: .72rem; }
        .report-table th { background: #f1f5f9 !important; font-size: .64rem; text-transform: uppercase; letter-spacing: .05em; }
        .report-table td, .report-table th { padding: .4rem .45rem; }
        .signature-box { height: 70px; }
        @media print { .no-print { display: none !important; } }
    </style>
</head>
<body>
    <div class="container py-4">
        <div class="d-flex justify-content-between align-items-center mb-3 no-print">
            <a href="{{ route('admin.laporan.index', request()->query()) }}" class="btn btn-ghost btn-sm">
                <i class="bi bi-arrow-left me-1"></i> Kembali
            </a>
            <button type="button" class="btn btn-brand btn-sm" data-print>
                <i class="bi bi-printer me-1"></i> Cetak Sekarang
            </button>
        </div>

        <div class="d-flex align-items-start justify-content-between mb-3 pb-3" style="border-bottom:2px solid #0a2342">
            <div class="d-flex align-items-center gap-3">
                <span style="width:46px;height:46px;border-radius:12px;display:grid;place-items:center;background:linear-gradient(135deg,#0ea5e9,#2563eb);color:#fff;font-size:1.3rem">
                    <i class="bi bi-box-seam-fill"></i>
                </span>
                <div>
                    <div class="report-title">Laporan Inventaris Barang</div>
                    <div class="text-muted" style="font-size:.76rem">Web Inventaris Tegal · Pemerintah Kota Tegal</div>
                </div>
            </div>
            <div class="text-end text-muted" style="font-size:.7rem">
                <div>Dicetak: {{ tanggal_id(now(), 'd F Y H:i') }}</div>
                <div>Oleh: {{ auth()->user()->name }}</div>
            </div>
        </div>

        <div class="row g-2 mb-2" style="font-size:.72rem">
            <div class="col-6">
                <strong>Filter:</strong>
                @if (empty($label))
                    Seluruh data inventaris
                @else
                    @foreach ($label as $key => $value)
                        <span class="d-inline-block me-2">{{ $key }}: {{ $value }}</span>
                    @endforeach
                @endif
            </div>
            <div class="col-6 text-end">
                <strong>Total unit:</strong> {{ number_format($ringkasan['total'], 0, ',', '.') }} ·
                <strong>Total nilai:</strong> {{ rupiah($ringkasan['nilai']) }}
            </div>
        </div>

        @if ($items->isEmpty())
            <div class="text-center text-muted py-5">Tidak ada data pada filter ini.</div>
        @else
            <table class="table table-bordered report-table align-middle">
                <thead>
                    <tr>
                        <th style="width:26px">No</th>
                        <th>Kode</th>
                        <th>Nama Barang</th>
                        <th>Kategori</th>
                        <th>Lokasi</th>
                        <th>Tahun</th>
                        <th class="text-end">Harga (Rp)</th>
                        <th>Kondisi</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($items as $index => $item)
                        <tr>
                            <td class="text-center">{{ $index + 1 }}</td>
                            <td>{{ $item->kode_barang }}</td>
                            <td>{{ $item->nama }}</td>
                            <td>{{ $item->category?->nama }}</td>
                            <td>{{ $item->location?->nama }}</td>
                            <td class="text-center">{{ $item->tahun_pengadaan ?: '-' }}</td>
                            <td class="text-end">{{ number_format((float) $item->harga, 0, ',', '.') }}</td>
                            <td>{{ $item->kondisiLabel() }}</td>
                            <td>{{ $item->statusLabel() }}</td>
                        </tr>
                    @endforeach
                </tbody>
                <tfoot>
                    <tr style="background:#f8fafc">
                        <td colspan="6" class="fw-bold text-end">TOTAL</td>
                        <td class="fw-bold text-end">{{ number_format($items->sum('harga'), 0, ',', '.') }}</td>
                        <td colspan="2"></td>
                    </tr>
                </tfoot>
            </table>
        @endif

        <div class="row mt-5 pt-3" style="font-size:.75rem">
            <div class="col-6 text-center">
                <div>Mengetahui,</div>
                <div class="signature-box"></div>
                <div class="fw-bold" style="border-top:1px solid #94a3b8;display:inline-block;padding-top:.35rem;min-width:180px">
                    Kepala Bagian Umum
                </div>
            </div>
            <div class="col-6 text-center">
                <div>Tegal, {{ tanggal_id(now(), 'd F Y') }}</div>
                <div>Pengelola Inventaris</div>
                <div class="signature-box"></div>
                <div class="fw-bold" style="border-top:1px solid #94a3b8;display:inline-block;padding-top:.35rem;min-width:180px">
                    {{ auth()->user()->name }}
                </div>
            </div>
        </div>
    </div>

    <script src="{{ asset('js/app.js') }}"></script>
</body>
</html>
