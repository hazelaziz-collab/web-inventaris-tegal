@php
    $isEdit = isset($location) && $location;
@endphp

<form method="POST" action="{{ $isEdit ? route('admin.lokasi.update', $location) : route('admin.lokasi.store') }}">
    @csrf
    @if ($isEdit)
        @method('PUT')
    @endif

    <div class="row g-3">
        <div class="col-lg-8">
            <div class="card-soft">
                <div class="card-body">
                    <div class="row g-3">
                        <div class="col-md-7">
                            <label class="form-label">Nama Lokasi / Ruangan <span class="req">*</span></label>
                            <input type="text" name="nama" value="{{ old('nama', $location->nama ?? '') }}"
                                   class="form-control @error('nama') is-invalid @enderror"
                                   placeholder="Contoh: Ruang IT" required>
                            @error('nama')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-md-5">
                            <label class="form-label">Gedung</label>
                            <input type="text" name="gedung" value="{{ old('gedung', $location->gedung ?? '') }}"
                                   class="form-control" placeholder="Contoh: Gedung A">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Lantai</label>
                            <input type="text" name="lantai" value="{{ old('lantai', $location->lantai ?? '') }}"
                                   class="form-control" placeholder="Contoh: 2">
                        </div>
                        <div class="col-12">
                            <label class="form-label">Keterangan</label>
                            <textarea name="keterangan" rows="3" class="form-control" placeholder="Catatan tambahan mengenai lokasi...">{{ old('keterangan', $location->keterangan ?? '') }}</textarea>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-lg-4">
            <div class="card-soft">
                <div class="card-body d-grid gap-2">
                    <button type="submit" class="btn btn-brand">
                        <i class="bi bi-check2-circle me-1"></i> {{ $isEdit ? 'Simpan Perubahan' : 'Simpan Lokasi' }}
                    </button>
                    <a href="{{ route('admin.lokasi.index') }}" class="btn btn-ghost">Batal</a>
                </div>
            </div>
        </div>
    </div>
</form>
