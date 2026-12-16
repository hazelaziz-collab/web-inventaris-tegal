<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="noindex">
    <title>@yield('title') — ARTEGA</title>
    <link rel="icon" type="image/png" href="{{ asset('favicon.png') }}">
    <link href="{{ asset('vendor/fonts/plus-jakarta-sans.css') }}" rel="stylesheet">
    <link href="{{ asset('vendor/bootstrap/css/bootstrap.min.css') }}" rel="stylesheet">
    <link href="{{ asset('vendor/bootstrap-icons/bootstrap-icons.min.css') }}" rel="stylesheet">
    <link href="{{ asset('css/app.css') }}" rel="stylesheet">
</head>
<body class="pub-page">
    <main class="container d-flex align-items-center justify-content-center" style="min-height:100vh;padding:2rem 1rem">
        <div class="card border-0 shadow-lg text-center" style="max-width:560px;width:100%">
            <div class="card-body p-4 p-md-5">
                <div class="mb-3" style="font-size:3rem;line-height:1">
                    <i class="bi @yield('icon', 'bi-exclamation-triangle') text-primary"></i>
                </div>
                <div class="display-5 fw-bold text-primary mb-2">@yield('code')</div>
                <h1 class="h4 fw-bold mb-2">@yield('title')</h1>
                <p class="text-muted mb-4">@yield('message')</p>
                <div class="d-flex flex-wrap justify-content-center gap-2">
                    <a href="{{ url('/') }}" class="btn btn-brand">
                        <i class="bi bi-house-door me-1"></i> Kembali ke Beranda
                    </a>
                    <a href="{{ route('login') }}" class="btn btn-soft">
                        <i class="bi bi-box-arrow-in-right me-1"></i> Masuk
                    </a>
                </div>
            </div>
        </div>
    </main>
</body>
</html>
