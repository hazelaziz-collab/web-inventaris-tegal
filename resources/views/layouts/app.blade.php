@php
    $routeName = request()->route()?->getName() ?? '';

    $pageTone = match (true) {
        str_starts_with($routeName, 'admin.barang.trash') => 'trash',
        str_starts_with($routeName, 'admin.barang.label'), str_starts_with($routeName, 'admin.barang.qr') => 'labels',
        str_starts_with($routeName, 'admin.barang') => 'items',
        str_starts_with($routeName, 'admin.pindai') => 'scan',
        str_starts_with($routeName, 'admin.riwayat') => 'movements',
        str_starts_with($routeName, 'admin.opname') => 'movements',
        str_starts_with($routeName, 'admin.laporan-kerusakan') => 'reports',
        str_starts_with($routeName, 'admin.laporan') => 'reports',
        str_starts_with($routeName, 'admin.kategori') => 'categories',
        str_starts_with($routeName, 'admin.lokasi') => 'locations',
        str_starts_with($routeName, 'admin.supplier') => 'suppliers',
        str_starts_with($routeName, 'admin.pengguna') => 'users',
        str_starts_with($routeName, 'profile') => 'users',
        in_array($routeName, ['items.index', 'items.show'], true) => 'items',
        default => 'dashboard',
    };
@endphp
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    @auth
        <meta name="session-lifetime" content="{{ (int) config('session.lifetime', 30) }}">
        <meta name="session-warning" content="5">
        <meta name="session-refresh-url" content="{{ route('sesi.refresh') }}">
        <meta name="session-login-url" content="{{ route('login') }}">
    @endauth
    <meta name="theme-color" content="#0a2342">
    <meta name="description" content="ARTEGA — Asset Resource & Technology of Dikbud Kab Tegal. Sistem inventaris Dinas Kebudayaan dan Pendidikan Kabupaten Tegal.">
    <script>
        (function () {
            var theme = 'light';
            var sidebar = 'full';
            try {
                var savedTheme = localStorage.getItem('artega-theme');
                if (savedTheme === 'dark' || savedTheme === 'light') theme = savedTheme;
                if (localStorage.getItem('artega-sidebar') === 'mini') sidebar = 'mini';
            } catch (e) { /* localStorage tidak tersedia */ }
            document.documentElement.setAttribute('data-theme', theme);
            document.documentElement.setAttribute('data-sidebar', sidebar);
            document.documentElement.style.colorScheme = theme;
        })();
    </script>
    <title>@yield('title', 'Dashboard') — ARTEGA</title>
    <link rel="icon" type="image/png" href="{{ asset('favicon.png') }}">
    <link href="{{ asset('vendor/fonts/plus-jakarta-sans.css') }}" rel="stylesheet">
    <link href="{{ asset('vendor/bootstrap/css/bootstrap.min.css') }}" rel="stylesheet">
    <link href="{{ asset('vendor/bootstrap-icons/bootstrap-icons.min.css') }}" rel="stylesheet">
    <link href="{{ asset('css/app.css') }}" rel="stylesheet">
    @stack('styles')
</head>
<body class="app-page" data-page="{{ $pageTone }}">
    <a class="skip-link" href="#main-content">Lewati ke konten</a>
    @include('partials.sidebar')

    <div class="app-main">
        @include('partials.topbar')

        <main class="page-body" id="main-content" tabindex="-1">
            @include('partials.flash')
            @yield('content')
        </main>

        <footer class="app-footer">
            <span>&copy; {{ date('Y') }} ARTEGA — Asset Resource & Technology of Dikbud Kab Tegal.</span>
            <span class="d-inline-flex align-items-center gap-2">
                <i class="bi bi-shield-check text-success"></i> Developed for Dinas Kebudayaan dan Pendidikan Kabupaten Tegal.
            </span>
        </footer>
    </div>

    <div class="sidebar-backdrop" id="sidebarBackdrop"></div>

    @stack('modals')
    @include('partials.logout-modal')
    @include('partials.confirm-modal')
    @include('partials.session-timeout-modal')

    <script src="{{ asset('vendor/bootstrap/js/bootstrap.bundle.min.js') }}"></script>
    <script src="{{ asset('js/app.js') }}"></script>
    @stack('scripts')
</body>
</html>
