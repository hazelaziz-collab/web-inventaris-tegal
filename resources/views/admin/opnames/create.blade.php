@extends('layouts.app')

@section('title', 'Mulai Cek Fisik')
@section('subtitle', 'Tentukan nama dan cakupan barang yang akan dicek keberadaannya')

@section('content')
    <div class="mb-3">
        <a href="{{ route('admin.opname.index') }}" class="btn btn-ghost btn-sm">
            <i class="bi bi-arrow-left me-1"></i> Kembali
        </a>
    </div>

    <div class="row g-3">
        <div class="col-lg-7">
            <div class="card-soft">
                <div class="card-header"><div class="card-title"><i class="bi bi-clipboard-plus me-1 text-primary"></i> Informasi Kegiatan</div></div>
                <div class="card-body">
                    <form method="POST" action="{{ route('admin.opname.store') }}">
                        @csrf
                        <div class="row g-3">
                            <div class="col-12">
                                <label class="form-label" for="opnameNama">Nama Kegiatan <span class="req">*</span></label>
                                <input type="text" name="nama" id="opnameNama" value="{{ old('nama') }}"
                                       class="form-control @error('nama') is-invalid @enderror"
                                       placeholder="Contoh: Cek Fisik Ruang Tata Usaha Agustus 2026" required>
                                @error('nama')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>

                            <div class="col-md-6">
                                <label class="form-label" for="opnameTanggal">Tanggal <span class="req">*</span></label>
                                <input type="date" name="tanggal" id="opnameTanggal" value="{{ old('tanggal', now()->toDateString()) }}"
                                       class="form-control @error('tanggal') is-invalid @enderror" required>
                                @error('tanggal')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>

                            <div class="col-md-6">
                                <label class="form-label" for="opnameLokasi">Lokasi</label>
                                <select name="location_id" id="opnameLokasi" class="form-select @error('location_id') is-invalid @enderror">
                                    <option value="">Semua lokasi</option>
                                    @foreach ($locations as $location)
                                        <option value="{{ $location->id }}" @selected(old('location_id') == $location->id)>
                                            {{ $location->fullName() }}
                                        </option>
                                    @endforeach
                                </select>
                                @error('location_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                <div class="form-text">Kosongkan untuk memeriksa seluruh barang.</div>
                            </div>

                            <div class="col-12">
                                <label class="form-label" for="opnameCatatan">Catatan</label>
                                <textarea name="catatan" id="opnameCatatan" rows="3" class="form-control"
                                          placeholder="Tujuan atau catatan pelaksanaan opname...">{{ old('catatan') }}</textarea>
                            </div>

                            <div class="col-12 d-flex gap-2">
                                <button type="submit" class="btn btn-brand">
                                    <i class="bi bi-check2-circle me-1"></i> Mulai Cek Fisik
                                </button>
                                <a href="{{ route('admin.opname.index') }}" class="btn btn-ghost">Batal</a>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <div class="col-lg-5">
            <div class="card-soft">
                <div class="card-header"><div class="card-title"><i class="bi bi-lightbulb me-1 text-warning"></i> Cara Kerja</div></div>
                <div class="card-body" style="font-size:.8rem;line-height:1.8">
                    <ol class="ps-3 mb-0">
                        <li>Tentukan nama kegiatan dan cakupan lokasi.</li>
                        <li>Petugas memindai QR setiap unit barang.</li>
                        <li>Barang yang tidak ditemukan ditandai manual.</li>
                        <li>Akhiri kegiatan untuk mengunci hasil pemeriksaan.</li>
                    </ol>
                    <div class="mt-3 p-3" style="background:#f6f9fe;border:1px dashed #d7e4f7;border-radius:12px;font-size:.76rem">
                        <i class="bi bi-info-circle text-primary me-1"></i>
                        Barang yang belum diperiksa saat kegiatan diakhiri akan otomatis ditandai <strong>Tidak Ditemukan</strong>.
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
