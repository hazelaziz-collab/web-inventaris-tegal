@extends('layouts.auth')

@section('title', 'Masuk')

@section('content')
<div class="login-shell">
    <div class="login-card">
        <div class="login-aside">
            <div>
                <span class="brand-logo brand-logo-xl mb-4">
                    <img src="{{ asset('images/logo-artega.png') }}" alt="Logo ARTEGA">
                </span>

                <h3 class="login-wordmark mb-2">ARTEGA</h3>
                <p class="login-tagline mb-2">ASSET RESOURCE &amp; TECHNOLOGY OF DIKBUD KAB TEGAL</p>
                <p class="login-desc mb-0">Dinas Kebudayaan dan Pendidikan Kabupaten Tegal.</p>
            </div>

            <div class="login-location">
                <i class="bi bi-geo-alt"></i> Kabupaten Tegal · Jawa Tengah
            </div>
        </div>

        <div class="login-form">
            <div class="d-flex d-lg-none align-items-center gap-2 mb-3">
                <span class="brand-logo"><img src="{{ asset('images/logo-artega.png') }}" alt="Logo ARTEGA"></span>
                <span>
                    <span class="brand-title d-block">ARTEGA</span>
                    <span class="brand-sub">ASSET RESOURCE &amp; TECHNOLOGY OF DIKBUD KAB TEGAL</span>
                </span>
            </div>

            <div class="mb-4">
                <span class="badge-soft primary mb-3"><i class="bi bi-box-arrow-in-right"></i> Login ARTEGA</span>
                <h2>Selamat datang</h2>
                <p class="text-muted mb-0" style="font-size:.85rem">Kelola aset. Optimalkan kinerja. Wujudkan efisiensi.</p>
            </div>

            @if (session('success'))
                <div class="flash-alert success mb-3">
                    <i class="bi bi-check2-circle"></i>
                    <div class="flex-grow-1">{{ session('success') }}</div>
                </div>
            @endif

            @if (session('info'))
                <div class="flash-alert info mb-3">
                    <i class="bi bi-info-circle"></i>
                    <div class="flex-grow-1">{{ session('info') }}</div>
                </div>
            @endif

            @if ($errors->any())
                <div class="flash-alert danger mb-3">
                    <i class="bi bi-exclamation-circle"></i>
                    <div class="flex-grow-1">{{ $errors->first() }}</div>
                </div>
            @endif

            <form method="POST" action="{{ route('login.attempt') }}" class="d-grid gap-3">
                @csrf

                <div>
                    <label class="form-label" for="username">Username ARTEGA</label>
                    <div class="input-group">
                        <span class="input-group-text"><i class="bi bi-person"></i></span>
                        <input type="text" class="form-control @error('username') is-invalid @enderror" id="username" name="username"
                               value="{{ old('username') }}" placeholder="artega.nama.1234" required autofocus autocomplete="username">
                    </div>
                </div>

                <div>
                    <label class="form-label" for="password">Password</label>
                    <div class="input-group">
                        <span class="input-group-text"><i class="bi bi-lock"></i></span>
                        <input type="password" class="form-control @error('password') is-invalid @enderror" id="password" name="password"
                               placeholder="Masukkan password" required autocomplete="current-password">
                        <button class="btn btn-ghost" type="button" id="togglePassword" tabindex="-1"
                                aria-label="Tampilkan password" aria-pressed="false">
                            <i class="bi bi-eye"></i>
                        </button>
                    </div>
                </div>

                <div class="d-flex align-items-center justify-content-between">
                    <div class="form-check">
                        <input class="form-check-input" type="checkbox" name="remember" id="remember" value="1" {{ old('remember') ? 'checked' : '' }}>
                        <label class="form-check-label fs-12" for="remember" title="Anda tidak perlu memasukkan username dan password lagi saat membuka ARTEGA di perangkat ini">
                            Ingat saya di perangkat ini
                        </label>
                    </div>
                    <a href="{{ route('home') }}" class="fs-12 text-decoration-none" style="color:#2563eb">
                        <i class="bi bi-arrow-left"></i> Beranda
                    </a>
                </div>

                <div class="d-flex justify-content-end" style="margin-top:-.35rem">
                    <button type="button" class="btn btn-link p-0 fs-12 text-decoration-none" style="color:#2563eb"
                            data-bs-toggle="modal" data-bs-target="#lupaPasswordModal">
                        Lupa password?
                    </button>
                </div>

                <button type="submit" class="btn btn-brand w-100 py-2">
                    <i class="bi bi-box-arrow-in-right me-1"></i> Masuk
                </button>
            </form>

            @if (app()->environment('local'))
                <div class="demo-account mt-4">
                    <div class="fw-bold mb-2" style="font-size:.75rem;color:#334155"><i class="bi bi-info-circle me-1"></i> Akun demo (hanya lokal)</div>
                    <div class="d-flex justify-content-between gap-2 mb-1">
                        <span>Admin</span>
                        <span><code>artega.admin.4821</code> / <code>admin123</code></span>
                    </div>
                    <div class="d-flex justify-content-between gap-2">
                        <span>Pengguna</span>
                        <span><code>artega.user.4822</code> / <code>user123</code></span>
                    </div>
                </div>
            @endif
        </div>
    </div>

    <p class="login-footer mb-0">Developed for Dinas Kebudayaan dan Pendidikan Kabupaten Tegal.</p>
</div>

{{-- Fitur lupa password --}}
<div class="modal fade auth-modal" id="lupaPasswordModal" tabindex="-1" aria-labelledby="lupaPasswordModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-body text-center">
                <span class="auth-modal-icon"><i class="bi bi-shield-lock"></i></span>
                <h5 class="mb-2" id="lupaPasswordModalLabel">Lupa Password?</h5>
                <p class="text-muted mb-3" style="font-size:.85rem;line-height:1.7">
                    Reset password akun ARTEGA dilakukan oleh administrator. Silakan hubungi
                    <strong>Administrator ARTEGA</strong> Dinas Kebudayaan dan Pendidikan Kabupaten Tegal
                    untuk mengajukan reset password.
                </p>
                <div class="text-start p-3 mb-3" style="background:#f6f9fe;border:1px dashed #d7e4f7;border-radius:12px">
                    <div class="fw-bold mb-2" style="font-size:.75rem;color:#334155">Administrator ARTEGA</div>

                    @if ($kontakAdmin)
                        <div class="d-flex justify-content-between align-items-center gap-2" style="font-size:.78rem">
                            <span class="text-muted">Nama Lengkap</span>
                            <span class="fw-semibold text-end" style="color:#1d4ed8">{{ $kontakAdmin['nama'] ?: 'Administrator ARTEGA' }}</span>
                        </div>
                        <div class="d-flex justify-content-between align-items-center gap-2 mt-2" style="font-size:.78rem">
                            <span class="text-muted">Nomor WhatsApp</span>
                            @if ($kontakAdmin['whatsapp_url'])
                                <a href="{{ $kontakAdmin['whatsapp_url'] }}" target="_blank" rel="noopener noreferrer"
                                   class="fw-semibold text-decoration-none" style="color:#1d4ed8">
                                    <i class="bi bi-whatsapp me-1"></i>{{ $kontakAdmin['telepon'] }}
                                </a>
                            @else
                                <span class="text-muted">Belum diisi</span>
                            @endif
                        </div>
                        <div class="text-muted mt-2" style="font-size:.75rem">
                            Sertakan nama lengkap dan username akun Anda saat menghubungi administrator agar proses
                            verifikasi dan reset password berjalan cepat serta aman.
                        </div>
                        @if ($kontakAdmin['whatsapp_url'])
                            <a href="{{ $kontakAdmin['whatsapp_url'] }}" target="_blank" rel="noopener noreferrer"
                               class="btn btn-brand w-100 mt-3">
                                <i class="bi bi-whatsapp me-1"></i> Hubungi via WhatsApp
                            </a>
                        @endif
                    @else
                        <div class="text-muted" style="font-size:.75rem">
                            Hubungi administrator Dinas Kebudayaan dan Pendidikan Kabupaten Tegal dengan
                            menyertakan nama lengkap dan username akun Anda.
                        </div>
                    @endif
                </div>
                <button type="button" class="btn btn-brand w-100" data-bs-dismiss="modal">Mengerti</button>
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
        this.setAttribute('aria-label', show ? 'Sembunyikan password' : 'Tampilkan password');
        this.setAttribute('aria-pressed', show ? 'true' : 'false');
    });
</script>
@endpush
