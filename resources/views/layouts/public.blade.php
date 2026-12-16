<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="theme-color" content="#071e3d">
    <meta name="description" content="@yield('description', 'ARTEGA — Asset Resource & Technology of Dikbud Kab Tegal. Sistem inventaris Dinas Kebudayaan dan Pendidikan Kabupaten Tegal. Pindai QR code pada unit barang untuk melihat data resmi inventaris.')">
    <meta property="og:type" content="website">
    <meta property="og:site_name" content="ARTEGA">
    <meta property="og:title" content="@yield('title', 'ARTEGA — Asset Resource & Technology of Dikbud Kab Tegal')">
    <meta property="og:description" content="@yield('description', 'Asset Resource & Technology of Dikbud Kab Tegal — sistem inventaris Dinas Kebudayaan dan Pendidikan Kabupaten Tegal.')">
    <meta property="og:image" content="@yield('og_image', asset('images/logo-artega.png'))">
    <meta property="og:url" content="{{ url()->current() }}">
    <meta name="twitter:card" content="summary">
    <title>@yield('title', 'ARTEGA — Asset Resource & Technology of Dikbud Kab Tegal')</title>
    <link rel="icon" type="image/png" href="{{ asset('favicon.png') }}">
    <link href="{{ asset('vendor/fonts/plus-jakarta-sans.css') }}" rel="stylesheet">
    <link href="{{ asset('vendor/bootstrap/css/bootstrap.min.css') }}" rel="stylesheet">
    <link href="{{ asset('vendor/bootstrap-icons/bootstrap-icons.min.css') }}" rel="stylesheet">
    <link href="{{ asset('css/app.css') }}" rel="stylesheet">
    @stack('styles')
</head>
<body class="pub-page">
    <a class="skip-link" href="#main-content">Lewati ke konten</a>
    <nav class="pub-nav">
        <div class="container d-flex align-items-center justify-content-between gap-3">
            <a class="navbar-brand" href="{{ route('home') }}">
                <span class="brand-logo" style="width:38px;height:38px;flex-basis:38px"><img src="{{ asset('images/logo-artega.png') }}" alt="Logo ARTEGA"></span>
                <span>
                    <span class="d-block" style="font-size:.92rem">ARTEGA</span>
                    <span class="d-block" style="font-size:.7rem;color:#b4c8e0;letter-spacing:.08em;line-height:1.25;font-weight:600">KELOLA ASET, JAGA AMANAH BERSAMA</span>
                </span>
            </a>

            <div class="d-flex align-items-center gap-2">
                <a href="{{ route('home') }}#cek-kode" class="nav-link d-none d-md-inline-flex align-items-center gap-2">
                    <i class="bi bi-upc-scan"></i> Cek QR
                </a>
                <a href="{{ route('home') }}#barang" class="nav-link d-none d-lg-inline-flex">Barang Terbaru</a>
                <a href="{{ route('about') }}" class="nav-link d-none d-lg-inline-flex">Tentang</a>

                @auth
                    <a href="{{ auth()->user()->isAdmin() ? route('admin.dashboard') : route('dashboard') }}" class="btn btn-brand btn-sm d-inline-flex align-items-center gap-2">
                        <i class="bi bi-speedometer2"></i> Dashboard
                    </a>
                @else
                    <a href="{{ route('login') }}" class="btn btn-soft btn-sm d-inline-flex align-items-center gap-2" style="background:rgba(255,255,255,.1);border-color:rgba(255,255,255,.18);color:#e2e8f0">
                        <i class="bi bi-box-arrow-in-right"></i> Masuk
                    </a>
                @endauth
            </div>
        </div>
    </nav>

    <div id="main-content" tabindex="-1">
        @yield('content')

        <div class="container mt-3">
            @include('partials.flash')
        </div>
    </div>

    <footer class="pub-footer">
        <div class="container">
            <div class="row g-4">
                <div class="col-lg-5">
                    <div class="d-flex align-items-center gap-2 mb-3">
                        <span class="brand-logo" style="width:36px;height:36px;flex-basis:36px"><img src="{{ asset('images/logo-artega.png') }}" alt="Logo ARTEGA"></span>
                        <span class="text-white fw-bold">ARTEGA</span>
                    </div>
                    <p class="mb-2" style="max-width:420px">ARTEGA — Asset Resource &amp; Technology of Dikbud Kab Tegal. Sistem inventaris Dinas Kebudayaan dan Pendidikan Kabupaten Tegal. Setiap unit barang memiliki QR code resmi untuk memudahkan verifikasi dan pemantauan.</p>
                    <p class="mb-0 fs-12">&copy; {{ date('Y') }} ARTEGA. Seluruh data inventaris dikelola oleh administrator.</p>
                    <p class="mb-0 fs-12 mt-1">Developed for Dinas Kebudayaan dan Pendidikan Kabupaten Tegal.</p>
                </div>
                <div class="col-6 col-lg-3">
                    <h6 class="text-white fw-bold mb-3" style="font-size:.82rem">Navigasi</h6>
                    <ul class="list-unstyled d-grid gap-2 mb-0">
                        <li><a href="{{ route('home') }}">Beranda</a></li>
                        <li><a href="{{ route('home') }}#fitur">Fitur</a></li>
                        <li><a href="{{ route('home') }}#barang">Barang Terbaru</a></li>
                        <li><a href="{{ route('home') }}#cek-kode">Cek Tautan QR</a></li>
                        <li><a href="{{ route('about') }}">Tentang Instansi</a></li>
                    </ul>
                </div>
                <div class="col-6 col-lg-4">
                    <h6 class="text-white fw-bold mb-3" style="font-size:.82rem">Akses Cepat</h6>
                    <ul class="list-unstyled d-grid gap-2 mb-3">
                        <li><a href="{{ route('login') }}"><i class="bi bi-box-arrow-in-right me-2"></i>Masuk ke sistem</a></li>
                        <li><a href="{{ route('home') }}#cek-kode"><i class="bi bi-upc-scan me-2"></i>Pindai / cek QR</a></li>
                    </ul>
                    <div class="d-inline-flex align-items-center gap-2 px-3 py-2" style="background:rgba(255,255,255,.06);border:1px solid rgba(255,255,255,.1);border-radius:10px">
                        <i class="bi bi-geo-alt text-info"></i>
                        <span class="fs-12">Kabupaten Tegal, Jawa Tengah</span>
                    </div>
                </div>
            </div>
        </div>
    </footer>

    <script src="{{ asset('vendor/bootstrap/js/bootstrap.bundle.min.js') }}"></script>
    <script src="{{ asset('js/app.js') }}"></script>
    @stack('scripts')
</body>
</html>
