<div class="row g-3">
    <div class="col-lg-7">
        <div class="card-soft">
            <div class="card-header">
                <div>
                    <div class="card-title"><i class="bi bi-person-badge me-1 text-primary"></i> Kredensial Masuk</div>
                    <div class="profile-section-sub mt-1">Identitas yang digunakan untuk masuk ke ARTEGA.</div>
                </div>
                <span class="badge-soft {{ $user->is_active ? 'success' : 'danger' }}">
                    <i class="bi {{ $user->is_active ? 'bi-check2-circle' : 'bi-slash-circle' }}"></i>
                    {{ $user->is_active ? 'Akun Aktif' : 'Nonaktif' }}
                </span>
            </div>
            <div class="card-body">
                <div class="row g-3">
                    <div class="col-md-7">
                        <label class="form-label d-flex align-items-center justify-content-between gap-2" for="profileUsername">
                            <span>Username ARTEGA <span class="req">*</span></span>
                            <button type="button" class="btn btn-link p-0 text-decoration-none" style="font-size:.75rem" data-username-generate>Buat otomatis</button>
                        </label>
                        <div class="input-group has-validation">
                            <span class="input-group-text"><i class="bi bi-at"></i></span>
                            <input type="text" name="username" id="profileUsername"
                                   value="{{ old('username', $user->username) }}"
                                   class="form-control @error('username') is-invalid @enderror"
                                   placeholder="artega.nama.1234" autocomplete="off"
                                   data-username-field data-username-source="#profileName">
                            @error('username')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="form-text">Minimal 10 karakter serta mengandung huruf dan angka. Dipakai untuk login.</div>
                    </div>
                    <div class="col-md-5">
                        <label class="form-label" for="profileEmail">Email Login</label>
                        <input type="email" id="profileEmail" value="{{ $user->email }}" class="form-control" readonly>
                        <div class="form-text">Email mengikuti username secara otomatis.</div>
                    </div>

                    <div class="col-12"><div class="divider my-0"></div></div>

                    <div class="col-md-6">
                        <label class="form-label">Peran Akun</label>
                        <div class="form-control d-flex align-items-center gap-2" style="background:#f8fbff">
                            <i class="bi {{ $user->isAdmin() ? 'bi-shield-check text-primary' : 'bi-eye text-secondary' }}"></i>
                            <span class="fw-semibold">{{ $user->roleLabel() }}</span>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Status Keanggotaan</label>
                        <div class="form-control d-flex align-items-center gap-2" style="background:#f8fbff">
                            <i class="bi bi-calendar-check text-primary"></i>
                            <span class="fw-semibold">Bergabung {{ tanggal_id($user->created_at, 'd M Y') }}</span>
                        </div>
                    </div>
                </div>
                <div class="form-text mt-3">
                    Peran dan status akun hanya dapat diubah oleh administrator.
                </div>
            </div>
        </div>
    </div>

    <div class="col-lg-5">
        <div class="card-soft">
            <div class="card-header">
                <div>
                    <div class="card-title"><i class="bi bi-key me-1 text-primary"></i> Ubah Password</div>
                    <div class="profile-section-sub mt-1">Biarkan kosong jika tidak ingin mengganti password.</div>
                </div>
            </div>
            <div class="card-body">
                <div class="mb-3">
                    <label class="form-label" for="profileCurrentPassword">Password Saat Ini</label>
                    <input type="password" name="current_password" id="profileCurrentPassword"
                           class="form-control @error('current_password') is-invalid @enderror"
                           placeholder="Wajib diisi saat mengganti password" autocomplete="current-password">
                    @error('current_password')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="mb-3">
                    <label class="form-label" for="profilePassword">Password Baru</label>
                    <input type="password" name="password" id="profilePassword"
                           class="form-control @error('password') is-invalid @enderror"
                           placeholder="Minimal 10 karakter" autocomplete="new-password">
                    @error('password')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div>
                    <label class="form-label" for="profilePasswordConfirm">Konfirmasi Password Baru</label>
                    <input type="password" name="password_confirmation" id="profilePasswordConfirm"
                           class="form-control" placeholder="Ulangi password baru" autocomplete="new-password">
                </div>
            </div>
        </div>

        <div class="card-soft mt-3">
            <div class="card-body">
                <div class="d-flex align-items-start gap-2">
                    <i class="bi bi-shield-check text-success" style="font-size:1.1rem"></i>
                    <div style="font-size:.78rem;color:var(--muted);line-height:1.7">
                        <strong class="d-block mb-1" style="color:var(--ink)">Tips keamanan akun</strong>
                        Gunakan password yang unik, jangan bagikan kredensial kepada pegawai lain, dan selalu keluar setelah memakai perangkat bersama.
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
