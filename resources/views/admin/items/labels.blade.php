<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Label QR ARTEGA — {{ $items->count() }} Barang</title>
    <link href="{{ asset('vendor/fonts/plus-jakarta-sans.css') }}" rel="stylesheet">
    <link href="{{ asset('vendor/bootstrap/css/bootstrap.min.css') }}" rel="stylesheet">
    <link href="{{ asset('vendor/bootstrap-icons/bootstrap-icons.min.css') }}" rel="stylesheet">
    <link href="{{ asset('css/app.css') }}" rel="stylesheet">
</head>
<body style="background:#eef3fa">
    <div class="container py-4">
        <div class="d-flex align-items-center justify-content-between flex-wrap gap-2 mb-3 no-print">
            <div>
                <h5 class="fw-bold mb-1">Label QR Inventaris</h5>
                <div class="text-muted" style="font-size:.8rem">{{ $items->count() }} label siap dicetak · format 2 kolom</div>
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
                    <span class="brand-logo" style="width:32px;height:32px;flex-basis:32px;border-radius:9px">
                        <img src="{{ asset('images/logo-artega.png') }}" alt="Logo ARTEGA">
                    </span>
                    <div>
                        <div class="fw-bold" style="font-size:.82rem">ARTEGA</div>
                        <div class="text-muted" style="font-size:.75rem">Label QR resmi inventaris Dinas Kebudayaan dan Pendidikan Kabupaten Tegal</div>
                    </div>
                </div>
                <div class="text-muted" style="font-size:.75rem">Dicetak {{ tanggal_id(now(), 'd M Y H:i') }}</div>
            </div>

            <div class="label-grid">
                @foreach ($items as $item)
                    @include('admin.items._label', ['item' => $item])
                @endforeach
            </div>
        </div>

        <div class="text-center mt-3 no-print" style="font-size:.75rem;color:#94a3b8">
            Gunakan pengaturan cetak: ukuran A4, margin default, skala 100%.
        </div>
    </div>

    <script src="{{ asset('js/app.js') }}"></script>
</body>
</html>
