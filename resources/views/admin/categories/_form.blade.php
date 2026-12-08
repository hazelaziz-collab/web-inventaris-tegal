@php
    $isEdit = isset($category) && $category;
@endphp

<form method="POST" action="{{ $isEdit ? route('admin.kategori.update', $category) : route('admin.kategori.store') }}">
    @csrf
    @if ($isEdit)
        @method('PUT')
    @endif

    <div class="row g-3">
        <div class="col-lg-7">
            <div class="card-soft">
                <div class="card-body">
                    <div class="row g-3">
                        <div class="col-12">
                            <label class="form-label">Nama Kategori <span class="req">*</span></label>
                            <input type="text" name="nama" value="{{ old('nama', $category->nama ?? '') }}"
                                   class="form-control @error('nama') is-invalid @enderror"
                                   placeholder="Contoh: Komputer / PC" required>
                            @error('nama')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>

                        <div class="col-md-5">
                            <label class="form-label">Kode <span class="req">*</span></label>
                            <input type="text" name="kode" value="{{ old('kode', $category->kode ?? '') }}"
                                   class="form-control text-uppercase @error('kode') is-invalid @enderror"
                                   placeholder="PC" maxlength="10" required>
                            <div class="form-text">Dipakai sebagai awalan kode barang, mis. <strong>PC-0001</strong>.</div>
                            @error('kode')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>

                        <div class="col-md-7">
                            <label class="form-label">Ikon</label>
                            <div class="input-group">
                                <span class="input-group-text"><i class="bi {{ old('ikon', $category->ikon ?? 'bi-box-seam') }}" id="ikonPreview"></i></span>
                                <input type="text" name="ikon" id="ikonInput" value="{{ old('ikon', $category->ikon ?? 'bi-box-seam') }}"
                                       class="form-control" list="ikonList" placeholder="bi-box-seam">
                            </div>
                            <div class="form-text">Gunakan nama ikon Bootstrap Icons (opsional).</div>
                        </div>

                        <div class="col-12">
                            <label class="form-label">Deskripsi</label>
                            <textarea name="deskripsi" rows="3" class="form-control" placeholder="Keterangan singkat kategori...">{{ old('deskripsi', $category->deskripsi ?? '') }}</textarea>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-lg-5">
            <div class="card-soft mb-3">
                <div class="card-header"><div class="card-title">Pratinjau</div></div>
                <div class="card-body text-center">
                    <span class="thumb-icon mx-auto mb-2" style="width:64px;height:64px;font-size:1.6rem"><i class="bi {{ old('ikon', $category->ikon ?? 'bi-box-seam') }}" id="ikonPreviewBesar"></i></span>
                    <div class="fw-bold mt-2">{{ old('nama', $category->nama ?? 'Nama kategori') }}</div>
                    <div class="text-muted" style="font-size:.76rem">Kode: {{ old('kode', $category->kode ?? '—') }}</div>
                </div>
            </div>

            <div class="card-soft">
                <div class="card-body d-grid gap-2">
                    <button type="submit" class="btn btn-brand">
                        <i class="bi bi-check2-circle me-1"></i> {{ $isEdit ? 'Simpan Perubahan' : 'Simpan Kategori' }}
                    </button>
                    <a href="{{ route('admin.kategori.index') }}" class="btn btn-ghost">Batal</a>
                </div>
            </div>
        </div>
    </div>
</form>

<datalist id="ikonList">
    <option value="bi-pc-display"></option>
    <option value="bi-laptop"></option>
    <option value="bi-printer"></option>
    <option value="bi-snow2"></option>
    <option value="bi-fan"></option>
    <option value="bi-projector"></option>
    <option value="bi-router"></option>
    <option value="bi-hdd-network"></option>
    <option value="bi-phone"></option>
    <option value="bi-camera"></option>
    <option value="bi-easel"></option>
    <option value="bi-box-seam"></option>
    <option value="bi-tools"></option>
    <option value="bi-plug"></option>
</datalist>

@push('scripts')
<script>
    (function () {
        const input = document.getElementById('ikonInput');
        const preview = document.getElementById('ikonPreview');
        const previewBesar = document.getElementById('ikonPreviewBesar');
        input?.addEventListener('input', () => {
            const val = input.value.trim() || 'bi-box-seam';
            if (preview) preview.className = 'bi ' + val;
            if (previewBesar) previewBesar.className = 'bi ' + val;
        });
    })();
</script>
@endpush
