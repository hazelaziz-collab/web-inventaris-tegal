<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="theme-color" content="#0a2342">
    <title>@yield('title', 'Dashboard') — Web Inventaris Tegal</title>
    <link rel="icon" type="image/svg+xml" href="{{ asset('favicon.svg') }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="{{ asset('css/app.css') }}" rel="stylesheet">
    @stack('styles')
</head>
<body>
    @include('partials.sidebar')

    <div class="app-main">
        @include('partials.topbar')

        <main class="page-body">
            @include('partials.flash')
            @yield('content')
        </main>

        <footer class="app-footer">
            <span>&copy; {{ date('Y') }} Web Inventaris Tegal — Sistem Pendataan Barang Kantor.</span>
            <span class="d-inline-flex align-items-center gap-2">
                <i class="bi bi-shield-check text-success"></i> Laravel {{ app()->version() }} · Bootstrap 5
            </span>
        </footer>
    </div>

    <div class="sidebar-backdrop" id="sidebarBackdrop"></div>

    @stack('modals')

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="{{ asset('js/app.js') }}"></script>
    @stack('scripts')
</body>
</html>
