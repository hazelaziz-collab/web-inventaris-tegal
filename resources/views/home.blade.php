@extends('layouts.public')

@section('title', 'ARTEGA — Asset Resource & Technology of Dikbud Kab Tegal')
@section('description', 'ARTEGA — Asset Resource & Technology of Dikbud Kab Tegal. Sistem inventaris Dinas Kebudayaan dan Pendidikan Kabupaten Tegal. Pindai QR code pada unit barang untuk melihat data inventaris secara langsung.')

@section('content')
    <section class="pub-hero">
        <div class="container">
            <div class="row align-items-center g-5">
                <div class="col-lg-6">
                    <span class="hero-eyebrow"><i class="bi bi-patch-check-fill"></i> ARTEGA · Asset Resource & Technology of Dikbud Kab Tegal</span>
                    <h1 class="hero-title mt-3 mb-3">
                        Kelola aset kantor,<br>
                        <span style="background:linear-gradient(90deg,#7dd3fc,#5eead4);-webkit-background-clip:text;background-clip:text;color:transparent">lebih rapi &amp; terverifikasi.</span>
                    </h1>
                    <p class="hero-desc mb-4">
                        Pendataan terpusat aset Dinas Kebudayaan dan Pendidikan Kabupaten Tegal.
                        Setiap unit memiliki QR code resmi — pindai dan data barang langsung tampil.
                    </p>

                    <div class="d-flex flex-wrap gap-2 mb-4">
                        <a href="#cek-kode" class="btn btn-brand px-3 py-2">
                            <i class="bi bi-upc-scan me-1"></i> Cek Tautan QR
                        </a>
                        @auth
                            <a href="{{ auth()->user()->isAdmin() ? route('admin.dashboard') : route('dashboard') }}" class="btn px-3 py-2" style="background:rgba(255,255,255,.1);border:1px solid rgba(255,255,255,.2);color:#e2e8f0">
                                <i class="bi bi-speedometer2 me-1"></i> Buka Dashboard
                            </a>
                        @else
                            <a href="{{ route('login') }}" class="btn px-3 py-2" style="background:rgba(255,255,255,.1);border:1px solid rgba(255,255,255,.2);color:#e2e8f0">
                                <i class="bi bi-box-arrow-in-right me-1"></i> Masuk Admin / Pengguna
                            </a>
                        @endauth
                    </div>

                    <div class="d-flex flex-wrap gap-3" style="font-size:.75rem;color:#9fb6d4">
                        <span><i class="bi bi-qr-code text-info me-1"></i> QR per unit</span>
                        <span><i class="bi bi-people text-info me-1"></i> Admin &amp; pengguna</span>
                        <span><i class="bi bi-file-earmark-text text-info me-1"></i> Laporan siap cetak</span>
                    </div>
                </div>

                <div class="col-lg-6">
                    <div class="hero-art">
                        <div class="floating-card p-4">
                            <div class="d-flex align-items-center justify-content-between mb-3">
                                <span class="scan-badge" style="background:rgba(255,255,255,.08);border-color:rgba(255,255,255,.14);color:#bae6fd">
                                    <i class="bi bi-qr-code"></i> Kartu Inventaris Digital
                                </span>
                                <span class="verify-chip"><i class="bi bi-shield-check"></i> Terverifikasi</span>
                            </div>

                            @php $contoh = $latest->first(); @endphp
                            <div class="d-flex align-items-center gap-3 p-3 mb-3" style="background:rgba(255,255,255,.06);border:1px solid rgba(255,255,255,.12);border-radius:14px">
                                <span style="width:52px;height:52px;border-radius:13px;display:grid;place-items:center;background:linear-gradient(135deg,#0ea5e9,#2563eb);font-size:1.35rem;color:#fff;flex:0 0 52px">
                                    <i class="bi {{ $contoh?->categoryIcon() ?? 'bi-pc-display' }}"></i>
                                </span>
                                <div class="flex-grow-1">
                                    <div class="text-white fw-bold" style="font-size:.9rem">{{ $contoh?->nama ?? 'Belum ada data barang' }}</div>
                                    <div style="font-size:.75rem;color:#9fb6d4">
                                        {{ $contoh?->kode_barang ?? 'TGL-0000' }}
                                        @if ($contoh?->location) · {{ $contoh->location->nama }} @endif
                                    </div>
                                </div>
                                @if ($contoh)
                                    <a href="{{ route('public.item', $contoh->qr_token) }}" class="btn btn-sm" style="background:rgba(255,255,255,.12);color:#fff" aria-label="Lihat detail">
                                        <i class="bi bi-arrow-up-right"></i>
                                    </a>
                                @endif
                            </div>

                            <div class="row g-2">
                                <div class="col-6">
                                    <div class="p-3" style="background:rgba(255,255,255,.05);border:1px solid rgba(255,255,255,.1);border-radius:13px">
                                        <div style="font-size:.75rem;letter-spacing:.08em;text-transform:uppercase;color:#b4c8e0">Total Barang</div>
                                        <div class="text-white fw-bold" style="font-size:1.25rem">{{ number_format($stats['items'], 0, ',', '.') }}</div>
                                    </div>
                                </div>
                                <div class="col-6">
                                    <div class="p-3" style="background:rgba(255,255,255,.05);border:1px solid rgba(255,255,255,.1);border-radius:13px">
                                        <div style="font-size:.75rem;letter-spacing:.08em;text-transform:uppercase;color:#b4c8e0">Kondisi Baik</div>
                                        <div class="text-white fw-bold" style="font-size:1.25rem">{{ number_format($stats['baik'], 0, ',', '.') }}</div>
                                    </div>
                                </div>
                            </div>

                            @if ($movements->isNotEmpty())
                                <div class="mt-3 pt-3" style="border-top:1px solid rgba(255,255,255,.1)">
                                    <div style="font-size:.75rem;letter-spacing:.08em;text-transform:uppercase;color:#b4c8e0" class="mb-2">Aktivitas terbaru</div>
                                    @foreach ($movements->take(2) as $mv)
                                        <div class="d-flex align-items-start gap-2 mb-2" style="font-size:.75rem;color:#c7d5e8">
                                            <i class="bi {{ $mv->tipeIcon() }} text-info mt-1"></i>
                                            <span class="flex-grow-1">{{ $mv->tipeLabel() }} — {{ \Illuminate\Support\Str::limit($mv->namaBarang(), 34) }}</span>
                                            <span style="color:#7f97b6;font-size:.75rem">{{ $mv->tanggal?->format('d/m') }}</span>
                                        </div>
                                    @endforeach
                                </div>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- Statistik ringkas --}}
    <div class="container" style="margin-top:-2.6rem;position:relative;z-index:2">
        <div class="card-soft p-3 p-md-4">
            <div class="row g-3">
                <div class="col-6 col-lg-3">
                    <div class="d-flex align-items-center gap-3 p-2">
                        <span class="stat-icon bg-soft-blue mb-0"><i class="bi bi-pc-display"></i></span>
                        <div>
                            <div class="stat-value">{{ number_format($stats['items'], 0, ',', '.') }}</div>
                            <div class="stat-label">Unit Barang Terdata</div>
                        </div>
                    </div>
                </div>
                <div class="col-6 col-lg-3">
                    <div class="d-flex align-items-center gap-3 p-2">
                        <span class="stat-icon bg-soft-green mb-0"><i class="bi bi-patch-check"></i></span>
                        <div>
                            <div class="stat-value">{{ number_format($stats['baik'], 0, ',', '.') }}</div>
                            <div class="stat-label">Kondisi Baik</div>
                        </div>
                    </div>
                </div>
                <div class="col-6 col-lg-3">
                    <div class="d-flex align-items-center gap-3 p-2">
                        <span class="stat-icon bg-soft-purple mb-0"><i class="bi bi-tags"></i></span>
                        <div>
                            <div class="stat-value">{{ number_format($stats['categories'], 0, ',', '.') }}</div>
                            <div class="stat-label">Kategori Barang</div>
                        </div>
                    </div>
                </div>
                <div class="col-6 col-lg-3">
                    <div class="d-flex align-items-center gap-3 p-2">
                        <span class="stat-icon bg-soft-cyan mb-0"><i class="bi bi-geo-alt"></i></span>
                        <div>
                            <div class="stat-value">{{ number_format($stats['locations'], 0, ',', '.') }}</div>
                            <div class="stat-label">Lokasi / Ruangan</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Fitur --}}
    <section class="pub-section" id="fitur">
        <div class="container">
            <div class="row align-items-end mb-4 g-3">
                <div class="col-lg-7">
                    <div class="section-eyebrow">Kenapa memakai sistem ini?</div>
                    <h2 class="section-title">Semua data aset, dalam satu genggaman</h2>
                    <p class="section-desc mb-0">Dirancang untuk kebutuhan inventaris kantor pemerintah: mudah dipakai, aman, dan transparan.</p>
                </div>
                <div class="col-lg-5 text-lg-end">
                    <a href="{{ route('login') }}" class="btn btn-soft">
                        <i class="bi bi-box-arrow-in-right me-1"></i> Masuk ke sistem
                    </a>
                </div>
            </div>

            <div class="row g-3">
                <div class="col-md-6 col-xl-3">
                    <div class="feature-card">
                        <div class="feature-icon bg-soft-blue"><i class="bi bi-qr-code-scan"></i></div>
                        <h5 style="font-size:.98rem">QR Code per Unit</h5>
                        <p class="text-muted mb-0" style="font-size:.83rem;line-height:1.7">
                            Setiap barang mendapat label QR unik. Tempel di unit, pindai dengan HP untuk membuka data resminya.
                        </p>
                    </div>
                </div>
                <div class="col-md-6 col-xl-3">
                    <div class="feature-card">
                        <div class="feature-icon bg-soft-green"><i class="bi bi-shield-lock"></i></div>
                        <h5 style="font-size:.98rem">Dua Level Akses</h5>
                        <p class="text-muted mb-0" style="font-size:.83rem;line-height:1.7">
                            Administrator mengelola penuh data barang. Pengguna hanya memantau, tanpa bisa mengubah apa pun.
                        </p>
                    </div>
                </div>
                <div class="col-md-6 col-xl-3">
                    <div class="feature-card">
                        <div class="feature-icon bg-soft-amber"><i class="bi bi-arrow-left-right"></i></div>
                        <h5 style="font-size:.98rem">Riwayat &amp; Kondisi</h5>
                        <p class="text-muted mb-0" style="font-size:.83rem;line-height:1.7">
                            Catat barang masuk, keluar, peminjaman, dan perbaikan. Pantau kondisi setiap aset secara berkala.
                        </p>
                    </div>
                </div>
                <div class="col-md-6 col-xl-3">
                    <div class="feature-card">
                        <div class="feature-icon bg-soft-purple"><i class="bi bi-file-earmark-bar-graph"></i></div>
                        <h5 style="font-size:.98rem">Laporan Instan</h5>
                        <p class="text-muted mb-0" style="font-size:.83rem;line-height:1.7">
                            Rekap nilai aset, kondisi, dan sebaran lokasi. Ekspor ke CSV atau cetak langsung dari browser.
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- Kategori --}}
    @if ($categories->isNotEmpty())
        <section class="pb-2">
            <div class="container">
                <div class="d-flex align-items-end justify-content-between gap-3 mb-3">
                    <div>
                        <div class="section-eyebrow">Kategori</div>
                        <h2 class="section-title mb-0" style="font-size:1.3rem">Jenis barang yang terdata</h2>
                    </div>
                </div>
                <div class="row g-3">
                    @foreach ($categories as $category)
                        <div class="col-6 col-md-4 col-xl-3">
                            <div class="feature-card py-3 px-3 d-flex align-items-center gap-3">
                                <span class="feature-icon mb-0 bg-soft-blue" style="width:42px;height:42px;font-size:1.05rem;border-radius:12px">
                                    <i class="bi {{ $category->icon() }}"></i>
                                </span>
                                <div class="min-w-0">
                                    <div class="fw-bold text-truncate" style="font-size:.86rem">{{ $category->nama }}</div>
                                    <div class="text-muted" style="font-size:.75rem">{{ $category->items_count }} unit</div>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </section>
    @endif

    {{-- Barang terbaru --}}
    @if ($latest->isNotEmpty())
        <section class="pub-section" id="barang">
            <div class="container">
                <div class="d-flex align-items-end justify-content-between gap-3 mb-4">
                    <div>
                        <div class="section-eyebrow">Inventaris Terbaru</div>
                        <h2 class="section-title mb-0">Barang yang baru tercatat</h2>
                    </div>
                    <a href="{{ route('login') }}" class="btn btn-ghost btn-sm d-none d-md-inline-flex">
                        Lihat semua <i class="bi bi-arrow-right ms-1"></i>
                    </a>
                </div>

                <div class="row g-3">
                    @foreach ($latest as $item)
                        <div class="col-sm-6 col-lg-4">
                            <a href="{{ route('public.item', $item->qr_token) }}" class="pub-item-card text-reset">
                                <div class="pub-item-thumb">
                                    @if ($item->photoUrl())
                                        <img src="{{ $item->photoUrl() }}" alt="Foto {{ $item->nama }}">
                                    @else
                                        <i class="bi {{ $item->categoryIcon() }}"></i>
                                    @endif
                                </div>
                                <div class="p-3 d-flex flex-column flex-grow-1">
                                    <div class="d-flex align-items-center gap-2 mb-2">
                                        <span class="code-chip">{{ $item->kode_barang }}</span>
                                        <span class="badge-soft {{ $item->kondisiBadge() }}">{{ $item->kondisiLabel() }}</span>
                                    </div>
                                    <div class="fw-bold" style="font-size:.9rem;line-height:1.35">{{ $item->nama }}</div>
                                    <div class="text-muted mt-1" style="font-size:.75rem">
                                        <i class="bi bi-geo-alt me-1"></i>{{ $item->location?->nama ?? '-' }}
                                    </div>
                                    <div class="d-flex align-items-center justify-content-between mt-3 pt-2" style="border-top:1px solid #eef3f9">
                                        <span class="text-muted" style="font-size:.75rem">{{ $item->category?->nama }}</span>
                                        <span style="font-size:.75rem;color:#2563eb;font-weight:700">Lihat data <i class="bi bi-arrow-right"></i></span>
                                    </div>
                                </div>
                            </a>
                        </div>
                    @endforeach
                </div>
            </div>
        </section>
    @endif

    {{-- Cek kode --}}
    <section class="pb-5" id="cek-kode">
        <div class="container">
            <div class="hero-gradient p-4 p-md-5">
                <div class="row g-4 align-items-center">
                    <div class="col-lg-6">
                        <span class="badge-soft primary mb-3"><i class="bi bi-upc-scan"></i> Verifikasi Cepat</span>
                        <h2 class="section-title" style="font-size:1.45rem">Punya tautan hasil pindai? Periksa di sini.</h2>
                        <p class="text-muted mb-4" style="font-size:.87rem;line-height:1.7">
                            Tempel tautan halaman yang terbuka setelah memindai QR resmi pada unit barang
                            (contoh: <span class="code-chip">/p/xxxxxxxx-...</span>) untuk membuka data resminya kembali.
                            Demi keamanan aset, pencarian dengan kode barang tidak tersedia untuk publik.
                        </p>

                        <form method="GET" action="{{ route('public.lookup') }}" class="row g-2">
                            <div class="col-sm-8">
                                <div class="input-group">
                                    <span class="input-group-text"><i class="bi bi-search"></i></span>
                                    <input type="text" name="kode" value="{{ old('kode') }}" class="form-control"
                                           placeholder="Tempel tautan hasil pindai QR..." required>
                                </div>
                            </div>
                            <div class="col-sm-4">
                                <button class="btn btn-brand w-100" type="submit">
                                    <i class="bi bi-arrow-right me-1"></i> Cek Data
                                </button>
                            </div>
                        </form>

                        <div class="d-flex align-items-center gap-2 mt-3" style="font-size:.75rem;color:#64748b">
                            <i class="bi bi-shield-check text-success"></i>
                            Data ditampilkan langsung dari database inventaris resmi.
                        </div>
                    </div>

                    <div class="col-lg-6">
                        <div class="card-soft p-4">
                            <h6 class="fw-bold mb-3" style="font-size:.85rem">Cara kerja QR inventaris</h6>
                            <div class="d-flex gap-3 mb-3">
                                <span class="stat-icon bg-soft-blue mb-0" style="width:38px;height:38px;font-size:.9rem;flex:0 0 38px">1</span>
                                <div>
                                    <div class="fw-bold" style="font-size:.83rem">Pindai QR pada unit barang</div>
                                    <div class="text-muted" style="font-size:.76rem">Gunakan kamera HP — tidak perlu aplikasi tambahan.</div>
                                </div>
                            </div>
                            <div class="d-flex gap-3 mb-3">
                                <span class="stat-icon bg-soft-green mb-0" style="width:38px;height:38px;font-size:.9rem;flex:0 0 38px">2</span>
                                <div>
                                    <div class="fw-bold" style="font-size:.83rem">Halaman data barang terbuka</div>
                                    <div class="text-muted" style="font-size:.76rem">Menampilkan kode, kategori, lokasi, kondisi, dan status terkini.</div>
                                </div>
                            </div>
                            <div class="d-flex gap-3">
                                <span class="stat-icon bg-soft-purple mb-0" style="width:38px;height:38px;font-size:.9rem;flex:0 0 38px">3</span>
                                <div>
                                    <div class="fw-bold" style="font-size:.83rem">Verifikasi keaslian data</div>
                                    <div class="text-muted" style="font-size:.76rem">Halaman publik hanya menampilkan informasi yang aman dibagikan.</div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- CTA --}}
    <section class="pb-5">
        <div class="container">
            <div class="p-4 p-md-5 text-white" style="border-radius:22px;background:radial-gradient(600px 300px at 85% 0%,rgba(14,165,233,.35),transparent 60%),linear-gradient(120deg,#071e3d,#0b2a53 55%,#0b4a63);position:relative;overflow:hidden">
                <div class="row align-items-center g-4 position-relative" style="z-index:1">
                    <div class="col-lg-8">
                        <h3 class="mb-2" style="font-size:1.5rem">Siap mengelola inventaris kantor dengan lebih baik?</h3>
                        <p class="mb-0" style="color:#b7cae3;font-size:.88rem">
                            Masuk sebagai administrator untuk menambah barang, mencetak label QR, dan membuat laporan inventaris.
                        </p>
                    </div>
                    <div class="col-lg-4 text-lg-end">
                        @auth
                            <a href="{{ auth()->user()->isAdmin() ? route('admin.dashboard') : route('dashboard') }}" class="btn btn-brand px-4 py-2">
                                <i class="bi bi-speedometer2 me-1"></i> Buka Dashboard
                            </a>
                        @else
                            <a href="{{ route('login') }}" class="btn btn-brand px-4 py-2">
                                <i class="bi bi-box-arrow-in-right me-1"></i> Masuk Sekarang
                            </a>
                        @endauth
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection
