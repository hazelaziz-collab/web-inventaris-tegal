@extends('layouts.app')

@section('title', 'Detail Barang')
@section('subtitle', $item->kode_barang.' · '.$item->nama)

@section('content')
    @php
        $isAdmin = $isAdminView ?? auth()->user()->isAdmin();
        $publicUrl = route('public.item', $item->qr_token);
    @endphp

    <div class="d-flex align-items-center justify-content-between flex-wrap gap-2 mb-3">
        <a href="{{ $isAdmin ? route('admin.barang.index') : route('items.index') }}" class="btn btn-ghost btn-sm">
            <i class="bi bi-arrow-left me-1"></i> Kembali ke daftar
        </a>

        @if ($isAdmin)
            <div class="d-flex flex-wrap gap-2">
                <a href="{{ route('admin.barang.qr', $item) }}" class="btn btn-soft btn-sm">
                    <i class="bi bi-qr-code me-1"></i> Label QR
                </a>
                <a href="{{ route('admin.riwayat.create', ['item_id' => $item->id]) }}" class="btn btn-ghost btn-sm">
                    <i class="bi bi-plus-circle me-1"></i> Catat Riwayat
                </a>
                <a href="{{ route('admin.barang.edit', $item) }}" class="btn btn-brand btn-sm">
                    <i class="bi bi-pencil-square me-1"></i> Edit Barang
                </a>
            </div>
        @else
            <a href="{{ route('public.item', $item->qr_token) }}" class="btn btn-soft btn-sm">
                <i class="bi bi-exclamation-triangle me-1"></i> Laporkan Kerusakan
            </a>
        @endif
    </div>

    {{-- Header kartu barang --}}
    <div class="card-soft mb-3 overflow-hidden">
        <div class="p-4" style="background:linear-gradient(120deg,#0a2342,#0d3b66 55%,#0b5a6e);color:#fff">
            <div class="d-flex align-items-start justify-content-between gap-3 flex-wrap">
                <div class="d-flex align-items-start gap-3">
                    <span style="width:58px;height:58px;border-radius:16px;display:grid;place-items:center;background:rgba(255,255,255,.12);font-size:1.5rem;color:#bae6fd;flex:0 0 58px">
                        <i class="bi {{ $item->categoryIcon() }}"></i>
                    </span>
                    <div>
                        <div class="d-flex align-items-center gap-2 flex-wrap mb-2">
                            <span class="code-chip" style="background:rgba(255,255,255,.14);color:#dbeafe">{{ $item->kode_barang }}</span>
                            <span class="badge-soft" style="background:rgba(255,255,255,.1);color:#e2e8f0;border-color:rgba(255,255,255,.16)">
                                <i class="bi bi-tag"></i> {{ $item->category?->nama }}
                            </span>
                        </div>
                        <h4 class="mb-1" style="font-size:1.25rem">{{ $item->nama }}</h4>
                        <div style="font-size:.8rem;color:#a9bed9">
                            <i class="bi bi-geo-alt me-1"></i>{{ $item->location?->fullName() ?? '-' }}
                            @if ($item->trashed())
                                <span class="badge-soft danger ms-2"><i class="bi bi-trash3"></i> Di sampah</span>
                            @endif
                        </div>
                    </div>
                </div>
                <div class="d-flex flex-column align-items-start align-items-lg-end gap-2">
                    <span class="badge-soft {{ $item->statusBadge() }}" style="padding:.4rem .7rem">
                        <i class="bi bi-activity"></i> {{ $item->statusLabel() }}
                    </span>
                    <span class="badge-soft {{ $item->kondisiBadge() }}" style="padding:.4rem .7rem">
                        <i class="bi bi-clipboard-check"></i> {{ $item->kondisiLabel() }}
                    </span>
                </div>
            </div>
        </div>
    </div>

    <div class="row g-3">
        {{-- Foto & QR --}}
        <div class="col-lg-4">
            <div class="card-soft mb-3">
                <div class="card-body">
                    @if ($item->photoUrl())
                        <img src="{{ $item->photoUrl() }}" alt="Foto {{ $item->nama }}" class="public-photo">
                    @else
                        <div class="public-photo-placeholder">
                            <div class="text-center">
                                <i class="bi {{ $item->categoryIcon() }} d-block mb-2"></i>
                                <span style="font-size:.75rem;color:#94a3b8">Belum ada foto</span>
                            </div>
                        </div>
                    @endif

                    <div class="info-list mt-3">
                        <div class="info-row">
                            <span class="label">Ditambahkan</span>
                            <span class="value">{{ tanggal_id($item->created_at, 'd M Y') }}</span>
                        </div>
                        <div class="info-row">
                            <span class="label">Terakhir diperbarui</span>
                            <span class="value">{{ tanggal_id($item->updated_at, 'd M Y H:i') }}</span>
                        </div>
                        <div class="info-row">
                            <span class="label">Diinput oleh</span>
                            <span class="value">{{ $item->creator?->name ?? 'Sistem' }}</span>
                        </div>
                    </div>
                </div>
            </div>

            <div class="card-soft">
                <div class="card-header">
                    <div class="card-title"><i class="bi bi-qr-code me-1 text-primary"></i> QR Code Barang</div>
                    <span class="badge-soft success"><i class="bi bi-shield-check"></i> Aktif</span>
                </div>
                <div class="card-body text-center">
                    <div class="qr-frame mb-3">
                        {!! \SimpleSoftwareIO\QrCode\Facades\QrCode::size(190)->margin(1)->generate($publicUrl) !!}
                    </div>
                    <div class="code-chip mb-3">{{ $item->kode_barang }}</div>
                    <p class="text-muted mb-3" style="font-size:.75rem;line-height:1.6">
                        Scan QR ini untuk membuka halaman data barang versi publik.
                    </p>
                    <div class="d-flex gap-2 justify-content-center flex-wrap">
                        <a href="{{ $publicUrl }}" target="_blank" rel="noopener" class="btn btn-soft btn-sm">
                            <i class="bi bi-box-arrow-up-right me-1"></i> Buka
                        </a>
                        <button type="button" class="btn btn-ghost btn-sm" data-copy="{{ $publicUrl }}">
                            <i class="bi bi-clipboard"></i> Salin
                        </button>
                        @if ($isAdmin)
                            <a href="{{ route('admin.barang.qr', $item) }}" class="btn btn-ghost btn-sm">
                                <i class="bi bi-printer"></i> Cetak
                            </a>
                        @endif
                    </div>
                </div>
            </div>
        </div>

        {{-- Detail & riwayat --}}
        <div class="col-lg-8">
            <div class="card-soft mb-3">
                <div class="card-header">
                    <div class="card-title"><i class="bi bi-info-circle me-1 text-primary"></i> Informasi Lengkap</div>
                </div>
                <div class="card-body">
                    <div class="row g-3">
                        <div class="col-sm-6">
                            <div class="info-list">
                                <div class="info-row"><span class="label">Merk</span><span class="value">{{ $item->merk ?: '-' }}</span></div>
                                <div class="info-row"><span class="label">Model</span><span class="value">{{ $item->model ?: '-' }}</span></div>
                                <div class="info-row"><span class="label">Nomor Seri</span><span class="value">{{ $item->serial_number ?: '-' }}</span></div>
                                <div class="info-row"><span class="label">Tahun Pengadaan</span><span class="value">{{ $item->tahun_pengadaan ?: '-' }}</span></div>
                                <div class="info-row"><span class="label">Tanggal Pengadaan</span><span class="value">{{ $item->tanggal_pengadaan ? tanggal_id($item->tanggal_pengadaan, 'd M Y') : '-' }}</span></div>
                            </div>
                        </div>
                        <div class="col-sm-6">
                            <div class="info-list">
                                <div class="info-row"><span class="label">Kategori</span><span class="value">{{ $item->category?->nama ?? '-' }}</span></div>
                                <div class="info-row"><span class="label">Lokasi</span><span class="value">{{ $item->location?->nama ?? '-' }}</span></div>
                                <div class="info-row"><span class="label">Supplier</span><span class="value">{{ $item->supplier?->nama ?? '-' }}</span></div>
                                <div class="info-row"><span class="label">Penanggung Jawab</span><span class="value">{{ $item->penanggung_jawab ?: '-' }}</span></div>
                                @if ($isAdmin)
                                    <div class="info-row"><span class="label">Harga Perolehan</span><span class="value">{{ rupiah($item->harga) }}</span></div>
                                @else
                                    <div class="info-row"><span class="label">Status</span><span class="value">{{ $item->statusLabel() }}</span></div>
                                @endif
                            </div>
                        </div>
                        @if ($item->keterangan)
                            <div class="col-12">
                                <div class="p-3 panel-soft">
                                    <div class="text-muted mb-1" style="font-size:.75rem;font-weight:700;text-transform:uppercase;letter-spacing:.06em">Keterangan</div>
                                    <div style="font-size:.83rem;line-height:1.7">{{ $item->keterangan }}</div>
                                </div>
                            </div>
                        @endif
                    </div>

                    @if ($isAdmin)
                        <div class="divider mt-4 mb-3"></div>
                        <div class="d-flex flex-wrap gap-2">
                            <a href="{{ route('admin.barang.edit', $item) }}" class="btn btn-soft btn-sm">
                                <i class="bi bi-pencil-square me-1"></i> Edit Data
                            </a>
                            <form method="POST" action="{{ route('admin.barang.destroy', $item) }}">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-ghost btn-sm text-danger" data-confirm="Hapus &quot;{{ $item->nama }}&quot;? Barang akan dipindahkan ke sampah dan masih bisa dipulihkan.">
                                    <i class="bi bi-trash3 me-1"></i> Hapus Barang
                                </button>
                            </form>
                        </div>
                    @endif
                </div>
            </div>

            <div class="card-soft">
                <div class="card-header">
                    <div class="card-title"><i class="bi bi-clock-history me-1 text-primary"></i> Riwayat Transaksi</div>
                    @if ($isAdmin)
                        <a href="{{ route('admin.riwayat.create', ['item_id' => $item->id]) }}" class="btn btn-soft btn-sm">
                            <i class="bi bi-plus-lg me-1"></i> Tambah
                        </a>
                    @endif
                </div>
                <div class="card-body">
                    @if ($movements->isEmpty())
                        <div class="empty-state py-4">
                            <div class="icon"><i class="bi bi-clock-history"></i></div>
                            <div class="fw-bold" style="font-size:.85rem">Belum ada riwayat</div>
                            <div class="text-muted" style="font-size:.78rem">Catat peminjaman, perbaikan, atau perpindahan barang di sini.</div>
                        </div>
                    @else
                        <div class="timeline">
                            @foreach ($movements as $mv)
                                <div class="timeline-item is-{{ $mv->tipeBadge() }}">
                                    <span class="timeline-dot"></span>
                                    <div class="d-flex justify-content-between gap-2 flex-wrap">
                                        <span class="fw-bold" style="font-size:.84rem">
                                            <i class="bi {{ $mv->tipeIcon() }} me-1"></i>{{ $mv->tipeLabel() }}
                                            <span class="badge-soft {{ $mv->tipeBadge() }} ms-1">{{ $mv->tanggal?->format('d/m/Y') }}</span>
                                        </span>
                                        <span class="text-muted" style="font-size:.75rem">{{ $mv->user?->name ?? 'Sistem' }}</span>
                                    </div>
                                    @if ($mv->tipe === 'pinjam' && $mv->peminjam)
                                        <div class="text-muted mt-1" style="font-size:.78rem">
                                            <i class="bi bi-person me-1"></i>{{ $mv->peminjam }}
                                            @if ($mv->jatuh_tempo)
                                                · jatuh tempo {{ tanggal_id($mv->jatuh_tempo, 'd M Y') }}
                                            @endif
                                            @if ($mv->isOverdue($item->status))
                                                <span class="badge-soft danger ms-1">Terlambat {{ $mv->hariTerlambat() }} hari</span>
                                            @endif
                                        </div>
                                    @endif

                                    @if ($mv->keterangan)
                                        <div class="text-muted mt-1" style="font-size:.78rem;line-height:1.6">{{ $mv->keterangan }}</div>
                                    @endif
                                </div>
                            @endforeach
                        </div>

                        <div class="mt-3">
                            {{ $movements->links() }}
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
@endsection
