<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Laporan Inventaris — ARTEGA</title>
    <link href="{{ asset('vendor/fonts/plus-jakarta-sans.css') }}" rel="stylesheet">
    <link href="{{ asset('vendor/bootstrap/css/bootstrap.min.css') }}" rel="stylesheet">
    <link href="{{ asset('vendor/bootstrap-icons/bootstrap-icons.min.css') }}" rel="stylesheet">
    <link href="{{ asset('css/app.css') }}" rel="stylesheet">
    <style>
        body { background: #fff; }
        .report-title { font-size: 1.02rem; font-weight: 800; letter-spacing: -.02em; line-height: 1.35; max-width: 680px; }
        .report-table { font-size:.75rem; }
        .report-table th { background: #f1f5f9 !important; font-size:.75rem; text-transform: uppercase; letter-spacing: .05em; }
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

        <div class="d-flex align-items-center gap-3 pb-3 mb-3" style="border-bottom:3px double #0a2342">
            <span style="width:64px;height:64px;border-radius:8px;display:grid;place-items:center;background:#fff;border:1px solid #e2e8f0;flex:0 0 64px;overflow:hidden">
                <img src="{{ asset('images/logo-artega.png') }}" alt="Logo Dinas Kebudayaan dan Pendidikan Kabupaten Tegal" style="width:60px;height:60px;object-fit:contain">
            </span>
            <div class="flex-grow-1 text-center">
                <div style="font-size:.82rem;font-weight:700;letter-spacing:.08em;text-transform:uppercase">Pemerintah Kabupaten Tegal</div>
                <div style="font-size:1.02rem;font-weight:800;letter-spacing:.02em;text-transform:uppercase">Dinas Kebudayaan dan Pendidikan</div>
                <div class="text-muted" style="font-size:.75rem">Asset Resource &amp; Technology of Dikbud Kab Tegal (ARTEGA)</div>
                <div class="text-muted" style="font-size:.75rem">Kabupaten Tegal, Jawa Tengah</div>
            </div>
            <div style="width:64px;flex:0 0 64px" class="d-none d-sm-block"></div>
        </div>

        <div class="text-center mb-3">
            <div class="report-title mx-auto" style="max-width:760px">LAPORAN INVENTARIS ASET</div>
            <div style="font-size:.78rem">Nomor: ............................ / INV / {{ now()->format('Y') }}</div>
        </div>

        <div class="d-flex justify-content-between text-muted mb-3" style="font-size:.75rem">
            <div>
                Dicetak: {{ tanggal_id(now(), 'd F Y H:i') }}<br>
                Oleh: {{ auth()->user()->name }}
            </div>
            <div class="text-end">
                Tanggal dokumen: {{ tanggal_id(now(), 'd F Y') }}<br>
                Halaman: 1
            </div>
        </div>

        <div class="row g-2 mb-2" style="font-size:.75rem">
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
            @if ($perSupplier->isNotEmpty())
                <div class="mb-3">
                    <div class="fw-bold mb-1" style="font-size:.78rem">Rekap Nilai per Supplier</div>
                    <table class="table table-bordered report-table mb-0">
                        <thead>
                            <tr>
                                <th>Supplier</th>
                                <th class="text-center" style="width:70px">Unit</th>
                                <th class="text-end" style="width:140px">Nilai (Rp)</th>
                                <th class="text-end" style="width:70px">Porsi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($perSupplier as $nama => $row)
                                <tr>
                                    <td>{{ $nama }}</td>
                                    <td class="text-center">{{ number_format($row['total'], 0, ',', '.') }}</td>
                                    <td class="text-end">{{ number_format($row['nilai'], 0, ',', '.') }}</td>
                                    <td class="text-end">{{ $ringkasan['nilai'] > 0 ? round(($row['nilai'] / $ringkasan['nilai']) * 100, 1) : 0 }}%</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif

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
            <div class="col-4 text-center">
                <div>Mengetahui,</div>
                <div class="fw-semibold">Kepala Dinas Kebudayaan dan Pendidikan</div>
                <div class="signature-box"></div>
                <div class="fw-bold" style="border-top:1px solid #94a3b8;display:inline-block;padding-top:.35rem;min-width:190px">
                    ..........................................
                </div>
                <div class="text-muted mt-1">NIP. ..............................................</div>
            </div>
            <div class="col-4 text-center">
                <div>Menyetujui,</div>
                <div class="fw-semibold">Kepala Bagian Umum</div>
                <div class="signature-box"></div>
                <div class="fw-bold" style="border-top:1px solid #94a3b8;display:inline-block;padding-top:.35rem;min-width:190px">
                    ..........................................
                </div>
                <div class="text-muted mt-1">NIP. ..............................................</div>
            </div>
            <div class="col-4 text-center">
                <div>Tegal, {{ tanggal_id(now(), 'd F Y') }}</div>
                <div class="fw-semibold">Pengelola Inventaris</div>
                <div class="signature-box"></div>
                <div class="fw-bold" style="border-top:1px solid #94a3b8;display:inline-block;padding-top:.35rem;min-width:190px">
                    {{ auth()->user()->name }}
                </div>
                <div class="text-muted mt-1">NIP. {{ auth()->user()->nip ?: '..............................' }}</div>
            </div>
        </div>
    </div>

    <script src="{{ asset('js/app.js') }}"></script>
</body>
</html>
