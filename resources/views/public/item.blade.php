@extends('layouts.public')

@section('title', $item->kode_barang.' — '.$item->nama)
@section('description', 'Data inventaris resmi: '.$item->nama.' ('.$item->kode_barang.') di '.($item->location?->nama ?? 'Kota Tegal').'.')

@section('content')
    <div style="background:linear-gradient(160deg,#f4f8fe,#eef4fc);padding:1.5rem 0 2.5rem">
        <div class="container">
            <nav aria-label="breadcrumb" class="mb-3">
                <a href="{{ route('home') }}" class="text-decoration-none d-inline-flex align-items-center gap-2" style="font-size:.8rem;color:#64748b">
                    <i class="bi bi-arrow-left"></i> Kembali ke beranda
                </a>
            </nav>

            <div class="public-id-card">
                <div class="public-id-header">
                    <div class="d-flex align-items-start justify-content-between gap-3 flex-wrap position-relative" style="z-index:1">
                        <div>
                            <span class="verify-chip mb-3"><i class="bi bi-shield-check"></i> Data Inventaris Terverifikasi</span>
                            <div class="d-flex align-items-center gap-2 mb-2">
                                <span class="code-chip" style="background:rgba(255,255,255,.14);color:#dbeafe">{{ $item->kode_barang }}</span>
                                <span class="badge-soft" style="background:rgba(255,255,255,.12);color:#e2e8f0;border-color:rgba(255,255,255,.16)">
                                    <i class="bi {{ $item->categoryIcon() }}"></i> {{ $item->category?->nama }}
                                </span>
                            </div>
                            <h1 class="mb-1" style="font-size:clamp(1.35rem,3vw,1.85rem);letter-spacing:-.02em">{{ $item->nama }}</h1>
                            <div style="font-size:.82rem;color:#a9bed9">
                                <i class="bi bi-geo-alt me-1"></i>{{ $item->location?->fullName() ?? 'Lokasi belum diisi' }}
                            </div>
                        </div>

                        <div class="text-lg-end">
                            <span class="badge-soft {{ $item->statusBadge() }}" style="font-size:.78rem;padding:.45rem .8rem">
                                <i class="bi bi-activity"></i> {{ $item->statusLabel() }}
                            </span>
                        </div>
                    </div>
                </div>

                <div class="p-4 p-md-5">
                    <div class="row g-4">
                        <div class="col-lg-5">
                            @if ($item->photoUrl())
                                <img src="{{ $item->photoUrl() }}" alt="Foto {{ $item->nama }}" class="public-photo">
                            @else
                                <div class="public-photo-placeholder">
                                    <div class="text-center">
                                        <i class="bi {{ $item->categoryIcon() }} d-block mb-2"></i>
                                        <span style="font-size:.75rem;color:#94a3b8">Belum ada foto barang</span>
                                    </div>
                                </div>
                            @endif

                            <div class="d-flex align-items-center gap-3 mt-3 p-3" style="background:#f6f9fe;border:1px solid var(--line);border-radius:14px">
                                <span class="stat-icon bg-soft-green mb-0" style="width:42px;height:42px;font-size:1rem">
                                    <i class="bi bi-patch-check"></i>
                                </span>
                                <div style="font-size:.78rem;line-height:1.5">
                                    <div class="fw-bold">Kondisi: {{ $item->kondisiLabel() }}</div>
                                    <div class="text-muted">Diperbarui {{ $item->updated_at?->locale('id')->diffForHumans() ?? '-' }}</div>
                                </div>
                            </div>

                            <div class="d-flex align-items-center gap-2 mt-3">
                                <span class="badge-soft {{ $item->kondisiBadge() }}"><i class="bi bi-clipboard-check"></i> {{ $item->kondisiLabel() }}</span>
                                <span class="badge-soft {{ $item->statusBadge() }}"><i class="bi bi-activity"></i> {{ $item->statusLabel() }}</span>
                            </div>
                        </div>

                        <div class="col-lg-7">
                            <h5 class="fw-bold mb-3" style="font-size:.95rem"><i class="bi bi-info-circle me-1 text-primary"></i> Informasi Barang</h5>

                            <div class="info-list mb-4">
                                <div class="info-row">
                                    <span class="label">Kode Inventaris</span>
                                    <span class="value">{{ $item->kode_barang }}</span>
                                </div>
                                <div class="info-row">
                                    <span class="label">Kategori</span>
                                    <span class="value">{{ $item->category?->nama ?? '-' }}</span>
                                </div>
                                <div class="info-row">
                                    <span class="label">Merk / Model</span>
                                    <span class="value">
                                        {{ $item->merk ?: '-' }}
                                        @if ($item->model) <span class="text-muted fw-normal">/ {{ $item->model }}</span> @endif
                                    </span>
                                </div>
                                <div class="info-row">
                                    <span class="label">Nomor Seri</span>
                                    <span class="value">
                                        @if ($item->serial_number)
                                            {{ \Illuminate\Support\Str::substr($item->serial_number, 0, 4) }}{{ strlen($item->serial_number) > 7 ? '••••'.\Illuminate\Support\Str::substr($item->serial_number, -3) : '' }}
                                        @else
                                            -
                                        @endif
                                    </span>
                                </div>
                                <div class="info-row">
                                    <span class="label">Lokasi / Ruangan</span>
                                    <span class="value">{{ $item->location?->fullName() ?? '-' }}</span>
                                </div>
                                <div class="info-row">
                                    <span class="label">Tahun Pengadaan</span>
                                    <span class="value">{{ $item->tahun_pengadaan ?: '-' }}</span>
                                </div>
                                <div class="info-row">
                                    <span class="label">Penanggung Jawab</span>
                                    <span class="value">{{ $item->penanggung_jawab ?: '-' }}</span>
                                </div>
                            </div>

                            <div class="d-flex flex-wrap align-items-center justify-content-between gap-3 p-3" style="background:#f8fbff;border:1px dashed #cfe0f7;border-radius:14px">
                                <div style="font-size:.76rem;color:#64748b;max-width:330px">
                                    <i class="bi bi-qr-code-scan me-1 text-primary"></i>
                                    Halaman ini terbuka melalui pemindaian QR resmi pada unit barang. Jangan lepas label QR dari barang.
                                </div>
                                <div class="qr-frame p-2">
                                    {!! \SimpleSoftwareIO\QrCode\Facades\QrCode::size(110)->margin(0)->generate(route('public.item', $item->qr_token)) !!}
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="divider mt-4"></div>

                    <div class="row g-4">
                        <div class="col-lg-7">
                            <h5 class="fw-bold mb-3" style="font-size:.95rem"><i class="bi bi-clock-history me-1 text-primary"></i> Riwayat Perawatan &amp; Peminjaman</h5>

                            @if ($item->movements->isEmpty())
                                <div class="empty-state py-4">
                                    <div class="icon"><i class="bi bi-clock-history"></i></div>
                                    <div class="fw-bold" style="font-size:.85rem">Belum ada riwayat</div>
                                    <div class="text-muted" style="font-size:.78rem">Riwayat peminjaman dan perawatan barang akan tampil di sini.</div>
                                </div>
                            @else
                                <div class="timeline">
                                    @foreach ($item->movements as $mv)
                                        <div class="timeline-item is-{{ $mv->tipeBadge() }}">
                                            <span class="timeline-dot"></span>
                                            <div class="d-flex justify-content-between gap-2 flex-wrap">
                                                <span class="fw-bold" style="font-size:.83rem">
                                                    <i class="bi {{ $mv->tipeIcon() }} me-1 text-muted"></i>{{ $mv->tipeLabel() }}
                                                </span>
                                                <span class="text-muted" style="font-size:.73rem">{{ tanggal_id($mv->tanggal, 'd M Y') }}</span>
                                            </div>
                                            @if ($mv->keterangan)
                                                <div class="text-muted mt-1" style="font-size:.77rem;line-height:1.6">{{ $mv->keterangan }}</div>
                                            @endif
                                        </div>
                                    @endforeach
                                </div>
                            @endif
                        </div>

                        <div class="col-lg-5">
                            <div class="p-3" style="background:#f6f9fe;border:1px solid var(--line);border-radius:14px">
                                <div class="fw-bold mb-2" style="font-size:.83rem"><i class="bi bi-shield-check text-success me-1"></i> Catatan Resmi</div>
                                <p class="text-muted mb-2" style="font-size:.76rem;line-height:1.65">
                                    Data pada halaman ini dikelola oleh administrator inventaris. Jika menemukan ketidaksesuaian,
                                    silakan hubungi bagian umum / pengelola aset kantor.
                                </p>
                                <div class="d-flex justify-content-between" style="font-size:.72rem;color:#94a3b8">
                                    <span>Terakhir diperbarui</span>
                                    <span>{{ tanggal_id($item->updated_at, 'd M Y H:i') }}</span>
                                </div>
                            </div>

                            <a href="{{ route('home') }}" class="btn btn-ghost w-100 mt-3">
                                <i class="bi bi-house me-1"></i> Beranda
                            </a>
                        </div>
                    </div>
                </div>
            </div>

            <div class="text-center mt-4" style="font-size:.72rem;color:#94a3b8">
                <i class="bi bi-qr-code me-1"></i> Web Inventaris Tegal · Halaman publik inventaris barang kantor
            </div>
        </div>
    </div>
@endsection
