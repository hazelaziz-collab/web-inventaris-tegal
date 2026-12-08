@extends('layouts.auth')

@section('title', 'Masuk')

@section('content')
<div class="login-card">
    <div class="login-aside">
        <div>
            <div class="d-flex align-items-center gap-2 mb-4">
                <span class="brand-logo"><i class="bi bi-box-seam-fill"></i></span>
                <span>
                    <span class="brand-title d-block">Web Inventaris</span>
                    <span class="brand-sub">Kota Tegal</span>
                </span>
            </div>

            <h3 class="mb-2" style="font-size:1.6rem;line-height:1.2">Inventaris rapi,<br>aset kantor terjaga.</h3>
            <p style="color:#a9bed9;font-size:.86rem;line-height:1.7;max-width:320px">
                Kelola data PC, laptop, printer, AC, dan seluruh aset kantor dalam satu sistem terpadu.
                Setiap unit dilengkapi QR code resmi.
            </p>

            <div class="mt-4">
                <div class="login-feature">
                    <span class="ic"><i class="bi bi-qr-code-scan"></i></span>
                    <div>
                        <h6>QR Code per unit</h6>
                        <p>Tempel label QR pada barang, pindai untuk melihat data secara instan.</p>
                    </div>
                </div>
                <div class="login-feature">
                    <span class="ic"><i class="bi bi-shield-lock"></i></span>
                    <div>
                        <h6>Hak akses berlapis</h6>
                        <p>Admin mengelola data, pengguna hanya memantau tanpa bisa mengubah.</p>
                    </div>
                </div>
                <div class="login-feature">
                    <span class="ic"><i class="bi bi-file-earmark-bar-graph"></i></span>
                    <div>
                        <h6>Laporan siap cetak</h6>
                        <p>Rekap per kategori, lokasi, dan kondisi barang dalam sekali klik.</p>
                    </div>
                </div>
            </div>
        </div>

        <div class="d-flex align-items-center gap-2 mt-4" style="font-size:.72rem;color:#8fa6c4">
            <i class="bi bi-geo-alt"></i> Pemerintah Kota Tegal · Jawa Tengah
        </div>
    </div>

    <div class="login-form">
        <div class="mb-4">
            <span class="badge-soft primary mb-3"><i class="bi bi-box-arrow-in-right"></i> Portal Inventaris</span>
            <h2>Selamat datang kembali</h2>
            <p class="text-muted mb-0" style="font-size:.85rem">Masuk menggunakan email dan password akun Anda.</p>
        </div>

        @if ($errors->any())
            <div class="flash-alert danger mb-3">
                <i class="bi bi-exclamation-circle"></i>
                <div class="flex-grow-1">{{ $errors->first() }}</div>
            </div>
        @endif

        <form method="POST" action="{{ route('login.attempt') }}" class="d-grid gap-3">
            @csrf

            <div>
                <label class="form-label" for="email">Alamat Email</label>
                <div class="input-group">
                    <span class="input-group-text"><i class="bi bi-envelope"></i></span>
                    <input type="email" class="form-control @error('email') is-invalid @enderror" id="email" name="email"
                           value="{{ old('email') }}" placeholder="nama@inventaris.test" required autofocus autocomplete="username">
                </div>
            </div>

            <div>
                <div class="d-flex justify-content-between align-items-center">
                    <label class="form-label" for="password">Password</label>
                    <span class="fs-12 text-muted">Minimal 8 karakter</span>
                </div>
                <div class="input-group">
                    <span class="input-group-text"><i class="bi bi-lock"></i></span>
                    <input type="password" class="form-control @error('password') is-invalid @enderror" id="password" name="password"
                           placeholder="Masukkan password" required autocomplete="current-password">
                    <button class="btn btn-ghost" type="button" id="togglePassword" tabindex="-1" aria-label="Tampilkan password">
                        <i class="bi bi-eye"></i>
                    </button>
                </div>
            </div>

            <div class="d-flex align-items-center justify-content-between">
                <div class="form-check">
                    <input class="form-check-input" type="checkbox" name="remember" id="remember" value="1" {{ old('remember') ? 'checked' : '' }}>
                    <label class="form-check-label fs-12" for="remember">Ingat saya</label>
                </div>
                <a href="{{ route('home') }}" class="fs-12 text-decoration-none" style="color:#2563eb">
                    <i class="bi bi-arrow-left"></i> Beranda
                </a>
            </div>

            <button type="submit" class="btn btn-brand w-100 py-2">
                <i class="bi bi-box-arrow-in-right me-1"></i> Masuk ke Sistem
            </button>
        </form>

        <div class="demo-account mt-4">
            <div class="fw-bold mb-2" style="font-size:.74rem;color:#334155"><i class="bi bi-info-circle me-1"></i> Akun demo</div>
            <div class="d-flex justify-content-between gap-2 mb-1">
                <span>Admin</span>
                <span><code>admin@inventaris.test</code> / <code>admin123</code></span>
            </div>
            <div class="d-flex justify-content-between gap-2">
                <span>Pengguna</span>
                <span><code>user@inventaris.test</code> / <code>user123</code></span>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    document.getElementById('togglePassword')?.addEventListener('click', function () {
        const input = document.getElementById('password');
        const icon = this.querySelector('i');
        const show = input.type === 'password';
        input.type = show ? 'text' : 'password';
        icon.className = show ? 'bi bi-eye-slash' : 'bi bi-eye';
    });
</script>
@endpush
