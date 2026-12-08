@extends('layouts.app')

@section('title', 'Label QR Barang')
@section('subtitle', $item->kode_barang.' · '.$item->nama)

@section('content')
    <div class="d-flex align-items-center justify-content-between flex-wrap gap-2 mb-3 no-print">
        <a href="{{ route('admin.barang.show', $item) }}" class="btn btn-ghost btn-sm">
            <i class="bi bi-arrow-left me-1"></i> Kembali
        </a>
        <div class="d-flex gap-2 flex-wrap">
            <a href="{{ route('admin.barang.qr.download', $item) }}" class="btn btn-ghost btn-sm">
                <i class="bi bi-download me-1"></i> Unduh SVG
            </a>
            <button type="button" class="btn btn-brand btn-sm" data-print>
                <i class="bi bi-printer me-1"></i> Cetak Label
            </button>
        </div>
    </div>

    <div class="row g-3">
        <div class="col-lg-5 no-print">
            <div class="card-soft">
                <div class="card-header">
                    <div class="card-title"><i class="bi bi-info-circle me-1 text-primary"></i> Petunjuk Pemasangan</div>
                </div>
                <div class="card-body">
                    <ol class="ps-3 mb-0" style="font-size:.83rem;line-height:1.9">
                        <li>Cetak label pada kertas stiker atau kertas biasa.</li>
                        <li>Gunting mengikuti garis putus-putus.</li>
                        <li>Tempelkan pada bagian barang yang mudah terlihat.</li>
                        <li>Scan QR menggunakan kamera HP untuk menguji hasilnya.</li>
                    </ol>
                    <div class="divider my-3"></div>
                    <div class="d-flex justify-content-between align-items-center mb-2" style="font-size:.8rem">
                        <span class="text-muted">Tautan publik</span>
                        <button type="button" class="btn btn-ghost btn-sm" data-copy="{{ route('public.item', $item->qr_token) }}">
                            <i class="bi bi-clipboard me-1"></i> Salin tautan
                        </button>
                    </div>
                    <div class="code-chip text-break d-block" style="word-break:break-all">{{ route('public.item', $item->qr_token) }}</div>

                    <div class="mt-3" style="font-size:.76rem;color:#64748b">
                        <i class="bi bi-shield-check text-success me-1"></i>
                        Label ini bersifat unik dan hanya berlaku untuk barang dengan kode
                        <strong>{{ $item->kode_barang }}</strong>.
                    </div>
                </div>
            </div>
        </div>

        <div class="col-lg-7">
            <div class="card-soft">
                <div class="card-body">
                    <div class="label-sheet d-flex justify-content-center">
                        <div class="label-card" style="width:75mm;border-style:solid;border-color:#cbd5e1">
                            <div class="label-qr">
                                {!! \SimpleSoftwareIO\QrCode\Facades\QrCode::size(200)->margin(0)->generate(route('public.item', $item->qr_token)) !!}
                            </div>
                            <div class="label-code">{{ $item->kode_barang }}</div>
                            <div class="label-name">{{ \Illuminate\Support\Str::limit($item->nama, 46) }}</div>
                            <div class="label-loc">{{ $item->location?->nama }}</div>
                            <div class="label-footer">Inventaris Kota Tegal</div>
                        </div>
                    </div>

                    <div class="no-print text-center mt-3" style="font-size:.74rem;color:#94a3b8">
                        Pratinjau label ukuran 75 × 60 mm (skala layar).
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
