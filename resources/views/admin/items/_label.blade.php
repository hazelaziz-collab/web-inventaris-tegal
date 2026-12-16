@php
    $qrSize = $qrSize ?? 260;
@endphp

<div class="label-card">
    <div class="label-head">
        <span class="label-brand">ARTEGA</span>
    </div>

    <div class="label-body">
        <div class="label-logo">
            <img src="{{ asset('images/logo-artega.png') }}" alt="Logo ARTEGA">
        </div>
        <div class="label-divider" aria-hidden="true"></div>
        <div class="label-qr">
            {!! \SimpleSoftwareIO\QrCode\Facades\QrCode::size($qrSize)->margin(0)->generate(route('public.item', $item->qr_token)) !!}
        </div>
    </div>

    <div class="label-meta">
        <div class="label-code">{{ $item->kode_barang }}</div>
        <div class="label-loc">
            <i class="bi bi-geo-alt-fill"></i> {{ $item->location?->nama ?? 'Lokasi belum diisi' }}
        </div>
        <div class="label-rule" aria-hidden="true"></div>
        <div class="label-scan">Scan untuk melihat detail aset</div>
    </div>
</div>
