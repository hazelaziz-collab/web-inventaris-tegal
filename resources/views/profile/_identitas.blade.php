<div class="card-soft">
    <div class="card-header">
        <div>
            <div class="card-title"><i class="bi bi-person-vcard me-1 text-primary"></i> Identitas Pribadi</div>
            <div class="profile-section-sub mt-1">Nama, data kelahiran, dan kontak yang tercatat pada kepegawaian.</div>
        </div>
        <span class="badge-soft primary"><i class="bi bi-lock"></i> Hanya Anda &amp; admin</span>
    </div>
    <div class="card-body">
        <div class="row g-3">
            <div class="col-md-7">
                <label class="form-label" for="profileName">Nama Lengkap <span class="req">*</span></label>
                <input type="text" name="name" id="profileName" value="{{ old('name', $user->name) }}"
                       class="form-control @error('name') is-invalid @enderror" placeholder="Nama pegawai" required>
                @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <div class="col-md-5">
                <label class="form-label" for="profileJenisKelamin">Jenis Kelamin</label>
                <select name="jenis_kelamin" id="profileJenisKelamin" class="form-select @error('jenis_kelamin') is-invalid @enderror">
                    <option value="">Pilih jenis kelamin</option>
                    @foreach ($jenisKelamin as $value => $label)
                        <option value="{{ $value }}" @selected(old('jenis_kelamin', $user->jenis_kelamin) === $value)>{{ $label }}</option>
                    @endforeach
                </select>
                @error('jenis_kelamin')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>

            <div class="col-md-7">
                <label class="form-label" for="profileTempatLahir">Tempat Lahir</label>
                <input type="text" name="tempat_lahir" id="profileTempatLahir"
                       value="{{ old('tempat_lahir', $user->tempat_lahir) }}"
                       class="form-control @error('tempat_lahir') is-invalid @enderror" placeholder="Contoh: Tegal">
                @error('tempat_lahir')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <div class="col-md-5">
                <label class="form-label" for="profileTanggalLahir">Tanggal Lahir</label>
                <input type="date" name="tanggal_lahir" id="profileTanggalLahir"
                       value="{{ old('tanggal_lahir', $user->tanggal_lahir?->format('Y-m-d')) }}"
                       class="form-control @error('tanggal_lahir') is-invalid @enderror">
                @error('tanggal_lahir')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>

            <div class="col-md-6">
                <label class="form-label" for="profileTelepon">Nomor Telepon / WhatsApp</label>
                <div class="input-group has-validation">
                    <span class="input-group-text"><i class="bi bi-telephone"></i></span>
                    <input type="text" name="telepon" id="profileTelepon" value="{{ old('telepon', $user->telepon) }}"
                           class="form-control @error('telepon') is-invalid @enderror" placeholder="08xxxxxxxxxx">
                    @error('telepon')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
            </div>
            <div class="col-md-6">
                <label class="form-label" for="profileAlamat">Alamat Domisili</label>
                <textarea name="alamat" id="profileAlamat" rows="2"
                          class="form-control @error('alamat') is-invalid @enderror"
                          placeholder="Alamat tempat tinggal saat ini">{{ old('alamat', $user->alamat) }}</textarea>
                @error('alamat')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>

            <div class="col-12"><div class="divider my-0"></div></div>

            <div class="col-12">
                <label class="form-label" for="profileFoto">Foto Profil</label>
                <div class="d-flex align-items-center gap-3 flex-wrap">
                    <img id="profilePhotoPreview" src="{{ $avatar ?? '' }}" alt="Foto {{ $user->name }}"
                         class="avatar avatar-lg {{ $avatar ? '' : 'd-none' }}" style="object-fit:cover">
                    <span id="profilePhotoFallback" class="avatar avatar-lg {{ $avatar ? 'd-none' : '' }}">
                        {{ $user->initials() }}
                    </span>
                    <div class="flex-grow-1" style="min-width:220px">
                        <input type="file" name="foto" id="profileFoto" accept="image/jpeg,image/png,image/webp"
                               class="form-control @error('foto') is-invalid @enderror"
                               data-preview-target="#profilePhotoPreview" data-preview-fallback="#profilePhotoFallback">
                        @error('foto')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        <div class="form-text">JPG, PNG, atau WebP. Maksimal 2 MB. Gunakan foto formal untuk keperluan inventaris.</div>
                        @if ($user->foto)
                            <div class="form-check mt-2">
                                <input class="form-check-input" type="checkbox" name="hapus_foto" value="1" id="hapusFotoProfil">
                                <label class="form-check-label fs-13 text-danger" for="hapusFotoProfil">Hapus foto profil saat ini</label>
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
