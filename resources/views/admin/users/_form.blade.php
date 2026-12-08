@php
    $isEdit = isset($user) && $user;
    $isSelf = $isEdit && $user->id === auth()->id();
@endphp

<form method="POST" action="{{ $isEdit ? route('admin.pengguna.update', $user) : route('admin.pengguna.store') }}">
    @csrf
    @if ($isEdit)
        @method('PUT')
    @endif

    <div class="row g-3">
        <div class="col-lg-8">
            <div class="card-soft">
                <div class="card-header">
                    <div class="card-title"><i class="bi bi-person-vcard me-1 text-primary"></i> Data Akun</div>
                </div>
                <div class="card-body">
                    <div class="row g-3">
                        <div class="col-md-7">
                            <label class="form-label">Nama Lengkap <span class="req">*</span></label>
                            <input type="text" name="name" value="{{ old('name', $user->name ?? '') }}"
                                   class="form-control @error('name') is-invalid @enderror" placeholder="Nama pegawai" required>
                            @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-md-5">
                            <label class="form-label">Email <span class="req">*</span></label>
                            <input type="email" name="email" value="{{ old('email', $user->email ?? '') }}"
                                   class="form-control @error('email') is-invalid @enderror" placeholder="nama@inventaris.test" required>
                            @error('email')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-md-5">
                            <label class="form-label">Role <span class="req">*</span></label>
                            <select name="role" class="form-select" @disabled($isSelf)>
                                <option value="admin" @selected(old('role', $user->role ?? 'user') === 'admin')>Administrator — kelola penuh</option>
                                <option value="user" @selected(old('role', $user->role ?? 'user') === 'user')>Pengguna — hanya memantau</option>
                            </select>
                            @if ($isSelf)
                                <input type="hidden" name="role" value="admin">
                                <div class="form-text">Role akun Anda sendiri tidak dapat diturunkan.</div>
                            @endif
                        </div>
                        <div class="col-md-7">
                            <label class="form-label">Jabatan / Bagian</label>
                            <input type="text" name="jabatan" value="{{ old('jabatan', $user->jabatan ?? '') }}"
                                   class="form-control" placeholder="Contoh: Staf Bagian Umum">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Nomor Telepon</label>
                            <input type="text" name="telepon" value="{{ old('telepon', $user->telepon ?? '') }}"
                                   class="form-control" placeholder="08xxxxxxxxxx">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Status Akun</label>
                            <div class="form-check form-switch mt-2">
                                <input class="form-check-input" type="checkbox" name="is_active" id="is_active" value="1"
                                       @checked(old('is_active', $user->is_active ?? true)) @disabled($isSelf)>
                                <label class="form-check-label fs-13" for="is_active">Akun aktif (bisa masuk)</label>
                                @if ($isSelf)
                                    <input type="hidden" name="is_active" value="1">
                                @endif
                            </div>
                        </div>

                        <div class="col-12"><div class="divider my-0"></div></div>

                        <div class="col-md-6">
                            <label class="form-label">Password {{ $isEdit ? '' : '*' }}</label>
                            <input type="password" name="password" class="form-control @error('password') is-invalid @enderror"
                                   placeholder="{{ $isEdit ? 'Kosongkan jika tidak diubah' : 'Minimal 8 karakter' }}" {{ $isEdit ? '' : 'required' }}>
                            @error('password')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Konfirmasi Password {{ $isEdit ? '' : '*' }}</label>
                            <input type="password" name="password_confirmation" class="form-control"
                                   placeholder="Ulangi password" {{ $isEdit ? '' : 'required' }}>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-lg-4">
            <div class="card-soft mb-3">
                <div class="card-header"><div class="card-title"><i class="bi bi-info-circle me-1 text-primary"></i> Hak Akses</div></div>
                <div class="card-body">
                    <div class="d-flex gap-2 mb-3">
                        <span class="badge-soft primary"><i class="bi bi-shield-check"></i> Administrator</span>
                    </div>
                    <ul class="ps-3 mb-3" style="font-size:.78rem;color:#475569;line-height:1.9">
                        <li>Tambah, edit, hapus barang</li>
                        <li>Scan &amp; cetak label QR</li>
                        <li>Kelola kategori, lokasi, supplier</li>
                        <li>Akses laporan dan ekspor</li>
                    </ul>
                    <div class="d-flex gap-2 mb-2">
                        <span class="badge-soft secondary"><i class="bi bi-eye"></i> Pengguna</span>
                    </div>
                    <ul class="ps-3 mb-0" style="font-size:.78rem;color:#475569;line-height:1.9">
                        <li>Melihat daftar &amp; detail barang</li>
                        <li>Memantau kondisi dan status</li>
                        <li>Tidak dapat mengubah data</li>
                    </ul>
                </div>
            </div>

            <div class="card-soft">
                <div class="card-body d-grid gap-2">
                    <button type="submit" class="btn btn-brand">
                        <i class="bi bi-check2-circle me-1"></i> {{ $isEdit ? 'Simpan Perubahan' : 'Buat Akun' }}
                    </button>
                    <a href="{{ route('admin.pengguna.index') }}" class="btn btn-ghost">Batal</a>
                </div>
            </div>
        </div>
    </div>
</form>
