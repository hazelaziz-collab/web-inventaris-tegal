<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Label QR — {{ $items->count() }} Barang</title>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="{{ asset('css/app.css') }}" rel="stylesheet">
</head>
<body style="background:#eef3fa">
    <div class="container py-4">
        <div class="d-flex align-items-center justify-content-between flex-wrap gap-2 mb-3 no-print">
            <div>
                <h5 class="fw-bold mb-1">Label QR Inventaris</h5>
                <div class="text-muted" style="font-size:.8rem">{{ $items->count() }} label siap dicetak · format 3 kolom</div>
            </div>
            <div class="d-flex gap-2">
                <a href="{{ route('admin.barang.label') }}" class="btn btn-ghost btn-sm">
                    <i class="bi bi-arrow-left me-1"></i> Kembali
                </a>
                <button type="button" class="btn btn-brand btn-sm" data-print>
                    <i class="bi bi-printer me-1"></i> Cetak
                </button>
            </div>
        </div>

        <div class="card-soft p-4 label-sheet">
            <div class="d-flex align-items-center justify-content-between mb-3 pb-2" style="border-bottom:1px solid var(--line)">
                <div class="d-flex align-items-center gap-2">
                    <span class="brand-logo" style="width:32px;height:32px;flex-basis:32px;font-size:.9rem;border-radius:9px">
                        <i class="bi bi-box-seam-fill"></i>
                    </span>
                    <div>
                        <div class="fw-bold" style="font-size:.82rem">Web Inventaris Tegal</div>
                        <div class="text-muted" style="font-size:.66rem">Label QR resmi inventaris barang kantor</div>
                    </div>
                </div>
                <div class="text-muted" style="font-size:.68rem">Dicetak {{ tanggal_id(now(), 'd M Y H:i') }}</div>
            </div>

            <div class="label-grid">
                @foreach ($items as $item)
                    <div class="label-card">
                        <div class="label-qr">
                            {!! \SimpleSoftwareIO\QrCode\Facades\QrCode::size(150)->margin(0)->generate(route('public.item', $item->qr_token)) !!}
                        </div>
                        <div class="label-code">{{ $item->kode_barang }}</div>
                        <div class="label-name">{{ \Illuminate\Support\Str::limit($item->nama, 42) }}</div>
                        <div class="label-loc">{{ $item->location?->nama }}{{ $item->category?->nama ? ' · '.$item->category->nama : '' }}</div>
                        <div class="label-footer">Pemkot Tegal · Inventaris Resmi</div>
                    </div>
                @endforeach
            </div>
        </div>

        <div class="text-center mt-3 no-print" style="font-size:.72rem;color:#94a3b8">
            Gunakan pengaturan cetak: ukuran A4, margin default, skala 100%.
        </div>
    </div>

    <script src="{{ asset('js/app.js') }}"></script>
</body>
</html>
