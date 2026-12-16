<div class="card-soft">
    <div class="card-header">
        <div>
            <div class="card-title"><i class="bi bi-briefcase me-1 text-primary"></i> Data Kepegawaian</div>
            <div class="profile-section-sub mt-1">Dipakai untuk laporan inventaris, berita acara, dan penelusuran penanggung jawab aset.</div>
        </div>
        <span class="badge-soft info"><i class="bi bi-patch-check"></i> Data PNS</span>
    </div>
    <div class="card-body">
        <div class="row g-4">
            <div class="col-lg-8">
                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="form-label" for="profileNip">NIP</label>
                        <div class="input-group has-validation">
                            <span class="input-group-text"><i class="bi bi-card-text"></i></span>
                            <input type="text" name="nip" id="profileNip" value="{{ old('nip', $user->nip) }}"
                                   class="form-control @error('nip') is-invalid @enderror"
                                   inputmode="numeric" maxlength="18" placeholder="18 digit NIP">
                            @error('nip')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="form-text">Nomor Induk Pegawai, 18 digit tanpa spasi.</div>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label" for="profileStatusPegawai">Status Pegawai</label>
                        <select name="status_pegawai" id="profileStatusPegawai"
                                class="form-select @error('status_pegawai') is-invalid @enderror">
                            <option value="">Pilih status</option>
                            @foreach ($statusPegawai as $value => $label)
                                <option value="{{ $value }}" @selected(old('status_pegawai', $user->status_pegawai) === $value)>{{ $label }}</option>
                            @endforeach
                        </select>
                        @error('status_pegawai')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    <div class="col-md-6">
                        <label class="form-label" for="profileGolongan">Golongan</label>
                        <select name="golongan" id="profileGolongan"
                                class="form-select @error('golongan') is-invalid @enderror"
                                data-golongan-select data-pangkat-target="#profilePangkat"
                                data-pangkat-map='@json($golonganOptions)'>
                            <option value="">Pilih golongan</option>
                            @foreach ($golonganOptions as $golongan => $pangkat)
                                <option value="{{ $golongan }}" @selected(old('golongan', $user->golongan) === $golongan)>{{ $golongan }} — {{ $pangkat }}</option>
                            @endforeach
                        </select>
                        @error('golongan')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-md-6">
                        <label class="form-label" for="profilePangkat">Pangkat</label>
                        <input type="text" id="profilePangkat" class="form-control profile-pangkat-input"
                               value="{{ $user->pangkatLabel() }}" placeholder="Terisi otomatis dari golongan" readonly>
                        <div class="form-text">Pangkat mengikuti golongan yang dipilih.</div>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label" for="profileJabatan">Jabatan</label>
                        <input type="text" name="jabatan" id="profileJabatan" value="{{ old('jabatan', $user->jabatan) }}"
                               class="form-control @error('jabatan') is-invalid @enderror" placeholder="Contoh: Pengelola Aset Bagian Umum">
                        @error('jabatan')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-md-6">
                        <label class="form-label" for="profileUnitKerja">Unit Kerja</label>
                        <input type="text" name="unit_kerja" id="profileUnitKerja" value="{{ old('unit_kerja', $user->unit_kerja) }}"
                               class="form-control @error('unit_kerja') is-invalid @enderror" placeholder="Contoh: Dinas Kebudayaan dan Pendidikan Kab. Tegal">
                        @error('unit_kerja')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    <div class="col-md-6">
                        <label class="form-label" for="profileTmt">TMT (Terhitung Mulai Tanggal)</label>
                        <input type="date" name="tmt" id="profileTmt"
                               value="{{ old('tmt', $user->tmt?->format('Y-m-d')) }}"
                               class="form-control @error('tmt') is-invalid @enderror">
                        @error('tmt')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        <div class="form-text">Tanggal mulai bertugas pada jabatan saat ini.</div>
                    </div>
                </div>
            </div>

            <div class="col-lg-4">
                <div class="panel-soft p-3 h-100">
                    <div class="profile-section-title mb-2"><i class="bi bi-clipboard-data me-1"></i> Ringkasan Kepegawaian</div>
                    <div class="info-row mb-2">
                        <span class="label">NIP</span>
                        <span class="value">{{ $user->nipFormatted() ?: '-' }}</span>
                    </div>
                    <div class="info-row mb-2">
                        <span class="label">Status</span>
                        <span class="value">{{ $user->statusPegawaiLabel() ?: '-' }}</span>
                    </div>
                    <div class="info-row mb-2">
                        <span class="label">Golongan</span>
                        <span class="value">{{ $user->golonganLabel() ?: '-' }}</span>
                    </div>
                    <div class="info-row mb-2">
                        <span class="label">Pangkat</span>
                        <span class="value">{{ $user->pangkatLabel() ?: '-' }}</span>
                    </div>
                    <div class="info-row mb-2">
                        <span class="label">Masa kerja</span>
                        <span class="value">{{ $user->masaKerja() ?: '-' }}</span>
                    </div>
                    <div class="info-row">
                        <span class="label">Usia</span>
                        <span class="value">{{ $user->usia() !== null ? $user->usia().' tahun' : '-' }}</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
