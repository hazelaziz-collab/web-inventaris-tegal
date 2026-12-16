@php
    $isEdit = isset($user) && $user;
    $isSelf = $isEdit && $user->id === auth()->id();
    $currentPhoto = $isEdit ? $user->avatarUrl() : null;
@endphp

<form method="POST" action="{{ $isEdit ? route('admin.pengguna.update', $user) : route('admin.pengguna.store') }}" enctype="multipart/form-data">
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
                            <input type="text" name="name" id="accountName" value="{{ old('name', $user->name ?? '') }}"
                                   class="form-control @error('name') is-invalid @enderror" placeholder="Nama pegawai" required>
                            @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-md-5">
                            <label class="form-label d-flex align-items-center justify-content-between gap-2">
                                <span>Username ARTEGA <span class="req">*</span></span>
                                <button type="button" class="btn btn-link p-0 text-decoration-none" style="font-size:.75rem" data-username-generate>Buat otomatis</button>
                            </label>
                            <input type="text" name="username" id="accountUsername"
                                   value="{{ old('username', $user->username ?? '') }}"
                                   class="form-control @error('username') is-invalid @enderror"
                                   placeholder="artega.nama.1234" autocomplete="off"
                                   data-username-field data-username-source="#accountName">
                            @error('username')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            <div class="form-text">Dipakai untuk login. Kosongkan agar dibuat otomatis dari nama (min. 8 karakter + 2 angka).</div>
                        </div>

                        <div class="col-12">
                            <div class="divider my-0"></div>
                        </div>

                        <div class="col-12">
                            <label class="form-label">Foto Profil</label>
                            <div class="d-flex align-items-center gap-3 flex-wrap">
                                <img id="accountPhotoPreview" src="{{ $currentPhoto ?? '' }}" alt="Foto {{ $isEdit ? $user->name : 'pengguna' }}"
                                     class="avatar avatar-lg {{ $currentPhoto ? '' : 'd-none' }}" style="object-fit:cover">
                                <span id="accountPhotoFallback" class="avatar avatar-lg {{ $currentPhoto ? 'd-none' : '' }}">
                                    {{ $isEdit ? $user->initials() : '?' }}
                                </span>
                                <div class="flex-grow-1">
                                    <input type="file" name="foto" accept="image/jpeg,image/png,image/webp"
                                           class="form-control @error('foto') is-invalid @enderror"
                                           data-preview-target="#accountPhotoPreview" data-preview-fallback="#accountPhotoFallback">
                                    @error('foto')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                    <div class="form-text">JPG, PNG, atau WebP. Maksimal 2 MB.</div>
                                    @if ($isEdit && $user->foto)
                                        <div class="form-check mt-2">
                                            <input class="form-check-input" type="checkbox" name="hapus_foto" value="1" id="hapusFotoAkun">
                                            <label class="form-check-label fs-13 text-danger" for="hapusFotoAkun">Hapus foto profil saat ini</label>
                                        </div>
                                    @endif
                                </div>
                            </div>
                        </div>

                        <div class="col-12"><div class="divider my-0"></div></div>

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
                                   placeholder="{{ $isEdit ? 'Kosongkan jika tidak diubah' : 'Minimal 10 karakter' }}" {{ $isEdit ? '' : 'required' }}>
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

            <div class="card-soft mt-3">
                <div class="card-header">
                    <div class="card-title"><i class="bi bi-briefcase me-1 text-primary"></i> Data Kepegawaian</div>
                    <span class="badge-soft info"><i class="bi bi-patch-check"></i> Data PNS</span>
                </div>
                <div class="card-body">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label">NIP</label>
                            <div class="input-group has-validation">
                                <span class="input-group-text"><i class="bi bi-card-text"></i></span>
                                <input type="text" name="nip" value="{{ old('nip', $isEdit ? $user->nip : '') }}"
                                       class="form-control @error('nip') is-invalid @enderror"
                                       inputmode="numeric" maxlength="18" placeholder="18 digit NIP">
                                @error('nip')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Status Pegawai</label>
                            <select name="status_pegawai" class="form-select @error('status_pegawai') is-invalid @enderror">
                                <option value="">Pilih status</option>
                                @foreach ($statusPegawai as $value => $label)
                                    <option value="{{ $value }}" @selected(old('status_pegawai', $isEdit ? $user->status_pegawai : '') === $value)>{{ $label }}</option>
                                @endforeach
                            </select>
                            @error('status_pegawai')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>

                        <div class="col-md-6">
                            <label class="form-label">Golongan</label>
                            <select name="golongan" class="form-select @error('golongan') is-invalid @enderror"
                                    data-golongan-select data-pangkat-target="#accountPangkat"
                                    data-pangkat-map='@json($golonganOptions)'>
                                <option value="">Pilih golongan</option>
                                @foreach ($golonganOptions as $golongan => $pangkat)
                                    <option value="{{ $golongan }}" @selected(old('golongan', $isEdit ? $user->golongan : '') === $golongan)>{{ $golongan }} — {{ $pangkat }}</option>
                                @endforeach
                            </select>
                            @error('golongan')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Pangkat</label>
                            <input type="text" id="accountPangkat" class="form-control profile-pangkat-input"
                                   value="{{ $isEdit ? $user->pangkatLabel() : '' }}"
                                   placeholder="Terisi otomatis dari golongan" readonly>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label">Unit Kerja</label>
                            <input type="text" name="unit_kerja" value="{{ old('unit_kerja', $isEdit ? $user->unit_kerja : '') }}"
                                   class="form-control @error('unit_kerja') is-invalid @enderror"
                                   placeholder="Contoh: Dinas Kebudayaan dan Pendidikan Kab. Tegal">
                            @error('unit_kerja')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">TMT</label>
                            <input type="date" name="tmt" value="{{ old('tmt', $isEdit ? $user->tmt?->format('Y-m-d') : '') }}"
                                   class="form-control @error('tmt') is-invalid @enderror">
                            @error('tmt')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>

                        <div class="col-md-6">
                            <label class="form-label">Jenis Kelamin</label>
                            <select name="jenis_kelamin" class="form-select @error('jenis_kelamin') is-invalid @enderror">
                                <option value="">Pilih jenis kelamin</option>
                                @foreach ($jenisKelamin as $value => $label)
                                    <option value="{{ $value }}" @selected(old('jenis_kelamin', $isEdit ? $user->jenis_kelamin : '') === $value)>{{ $label }}</option>
                                @endforeach
                            </select>
                            @error('jenis_kelamin')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Tempat Lahir</label>
                            <input type="text" name="tempat_lahir" value="{{ old('tempat_lahir', $isEdit ? $user->tempat_lahir : '') }}"
                                   class="form-control @error('tempat_lahir') is-invalid @enderror" placeholder="Contoh: Tegal">
                            @error('tempat_lahir')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Tanggal Lahir</label>
                            <input type="date" name="tanggal_lahir"
                                   value="{{ old('tanggal_lahir', $isEdit ? $user->tanggal_lahir?->format('Y-m-d') : '') }}"
                                   class="form-control @error('tanggal_lahir') is-invalid @enderror">
                            @error('tanggal_lahir')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Alamat Domisili</label>
                            <input type="text" name="alamat" value="{{ old('alamat', $isEdit ? $user->alamat : '') }}"
                                   class="form-control @error('alamat') is-invalid @enderror" placeholder="Alamat tempat tinggal">
                            @error('alamat')<div class="invalid-feedback">{{ $message }}</div>@enderror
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
