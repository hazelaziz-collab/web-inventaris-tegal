@php
    $isEdit = isset($supplier) && $supplier;
@endphp

<form method="POST" action="{{ $isEdit ? route('admin.supplier.update', $supplier) : route('admin.supplier.store') }}">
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
                            <label class="form-label">Nama Supplier <span class="req">*</span></label>
                            <input type="text" name="nama" value="{{ old('nama', $supplier->nama ?? '') }}"
                                   class="form-control @error('nama') is-invalid @enderror"
                                   placeholder="Contoh: PT Sumber Komputer" required>
                            @error('nama')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-md-5">
                            <label class="form-label">Nama Kontak</label>
                            <input type="text" name="kontak" value="{{ old('kontak', $supplier->kontak ?? '') }}"
                                   class="form-control" placeholder="Nama PIC">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Telepon</label>
                            <input type="text" name="telepon" value="{{ old('telepon', $supplier->telepon ?? '') }}"
                                   class="form-control" placeholder="0283-xxxxxx">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Email</label>
                            <input type="email" name="email" value="{{ old('email', $supplier->email ?? '') }}"
                                   class="form-control @error('email') is-invalid @enderror" placeholder="vendor@email.com">
                            @error('email')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-12">
                            <label class="form-label">Alamat</label>
                            <textarea name="alamat" rows="3" class="form-control" placeholder="Alamat lengkap supplier...">{{ old('alamat', $supplier->alamat ?? '') }}</textarea>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-lg-4">
            <div class="card-soft">
                <div class="card-body d-grid gap-2">
                    <button type="submit" class="btn btn-brand">
                        <i class="bi bi-check2-circle me-1"></i> {{ $isEdit ? 'Simpan Perubahan' : 'Simpan Supplier' }}
                    </button>
                    <a href="{{ route('admin.supplier.index') }}" class="btn btn-ghost">Batal</a>
                </div>
            </div>
        </div>
    </div>
</form>
