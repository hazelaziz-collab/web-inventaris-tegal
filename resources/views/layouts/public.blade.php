<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="theme-color" content="#071e3d">
    <meta name="description" content="@yield('description', 'Sistem inventaris barang kantor Kota Tegal. Pindai QR code pada unit barang untuk melihat data resmi inventaris.')">
    <title>@yield('title', 'Web Inventaris Tegal')</title>
    <link rel="icon" type="image/svg+xml" href="{{ asset('favicon.svg') }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="{{ asset('css/app.css') }}" rel="stylesheet">
    @stack('styles')
</head>
<body class="pub-page">
    <nav class="pub-nav">
        <div class="container d-flex align-items-center justify-content-between gap-3">
            <a class="navbar-brand" href="{{ route('home') }}">
                <span class="brand-logo" style="width:38px;height:38px;flex-basis:38px;font-size:1.05rem"><i class="bi bi-box-seam-fill"></i></span>
                <span>
                    <span class="d-block" style="font-size:.92rem">Web Inventaris</span>
                    <span class="d-block" style="font-size:.63rem;color:#8fa6c4;letter-spacing:.14em;font-weight:600">KOTA TEGAL</span>
                </span>
            </a>

            <div class="d-flex align-items-center gap-2">
                <a href="{{ route('home') }}#cek-kode" class="nav-link d-none d-md-inline-flex align-items-center gap-2">
                    <i class="bi bi-upc-scan"></i> Cek Kode
                </a>
                <a href="{{ route('home') }}#barang" class="nav-link d-none d-lg-inline-flex">Barang Terbaru</a>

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

    @yield('content')

    <footer class="pub-footer">
        <div class="container">
            <div class="row g-4">
                <div class="col-lg-5">
                    <div class="d-flex align-items-center gap-2 mb-3">
                        <span class="brand-logo" style="width:36px;height:36px;flex-basis:36px;font-size:1rem"><i class="bi bi-box-seam-fill"></i></span>
                        <span class="text-white fw-bold">Web Inventaris Tegal</span>
                    </div>
                    <p class="mb-2" style="max-width:420px">Sistem pendataan barang milik kantor Pemerintah Kota Tegal. Setiap unit barang memiliki QR code resmi untuk memudahkan verifikasi dan pemantauan.</p>
                    <p class="mb-0 fs-12">&copy; {{ date('Y') }} Web Inventaris Tegal. Seluruh data inventaris dikelola oleh administrator.</p>
                </div>
                <div class="col-6 col-lg-3">
                    <h6 class="text-white fw-bold mb-3" style="font-size:.82rem">Navigasi</h6>
                    <ul class="list-unstyled d-grid gap-2 mb-0">
                        <li><a href="{{ route('home') }}">Beranda</a></li>
                        <li><a href="{{ route('home') }}#fitur">Fitur</a></li>
                        <li><a href="{{ route('home') }}#barang">Barang Terbaru</a></li>
                        <li><a href="{{ route('home') }}#cek-kode">Cek Kode Barang</a></li>
                    </ul>
                </div>
                <div class="col-6 col-lg-4">
                    <h6 class="text-white fw-bold mb-3" style="font-size:.82rem">Akses Cepat</h6>
                    <ul class="list-unstyled d-grid gap-2 mb-3">
                        <li><a href="{{ route('login') }}"><i class="bi bi-box-arrow-in-right me-2"></i>Masuk ke sistem</a></li>
                        <li><a href="{{ route('home') }}#cek-kode"><i class="bi bi-upc-scan me-2"></i>Pindai / cek kode</a></li>
                    </ul>
                    <div class="d-inline-flex align-items-center gap-2 px-3 py-2" style="background:rgba(255,255,255,.06);border:1px solid rgba(255,255,255,.1);border-radius:10px">
                        <i class="bi bi-geo-alt text-info"></i>
                        <span class="fs-12">Kota Tegal, Jawa Tengah</span>
                    </div>
                </div>
            </div>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="{{ asset('js/app.js') }}"></script>
    @stack('scripts')
</body>
</html>
