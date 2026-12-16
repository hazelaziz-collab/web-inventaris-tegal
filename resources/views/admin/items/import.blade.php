@extends('layouts.app')

@section('title', 'Impor Barang')
@section('subtitle', 'Tambah banyak barang sekaligus dari berkas CSV')

@section('content')
    <div class="mb-3">
        <a href="{{ route('admin.barang.index') }}" class="btn btn-ghost btn-sm">
            <i class="bi bi-arrow-left me-1"></i> Kembali ke data barang
        </a>
    </div>

    <div class="row g-3">
        <div class="col-lg-7">
            <div class="card-soft">
                <div class="card-header">
                    <div class="card-title"><i class="bi bi-file-earmark-arrow-up me-1 text-primary"></i> Unggah Berkas CSV</div>
                </div>
                <div class="card-body">
                    <form method="POST" action="{{ route('admin.barang.import') }}" enctype="multipart/form-data">
                        @csrf

                        <div class="mb-3">
                            <label class="form-label" for="importFile">Berkas CSV <span class="req">*</span></label>
                            <input type="file" name="file" id="importFile" accept=".csv,text/csv,text/plain"
                                   class="form-control @error('file') is-invalid @enderror" required>
                            @error('file')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            <div class="form-text">Format CSV (pemisah koma atau titik koma), maksimal 4 MB.</div>
                        </div>

                        <div class="d-flex flex-wrap gap-2">
                            <button type="submit" class="btn btn-brand">
                                <i class="bi bi-upload me-1"></i> Mulai Impor
                            </button>
                            <a href="{{ route('admin.barang.import.template') }}" class="btn btn-soft">
                                <i class="bi bi-download me-1"></i> Unduh Template
                            </a>
                        </div>
                    </form>

                    @if (session('import_errors'))
                        <div class="divider my-4"></div>
                        <div class="fw-bold mb-2" style="font-size:.84rem"><i class="bi bi-exclamation-triangle text-warning me-1"></i> Baris yang dilewati</div>
                        <div class="d-grid gap-1" style="max-height:240px;overflow:auto">
                            @foreach (session('import_errors') as $error)
                                <div class="p-2" style="background:#fff7ed;border:1px solid #fed7aa;border-radius:8px;font-size:.76rem;color:#9a3412">
                                    {{ $error }}
                                </div>
                            @endforeach
                        </div>
                    @endif
                </div>
            </div>
        </div>

        <div class="col-lg-5">
            <div class="card-soft">
                <div class="card-header"><div class="card-title"><i class="bi bi-info-circle me-1 text-primary"></i> Panduan Impor</div></div>
                <div class="card-body" style="font-size:.8rem;line-height:1.75">
                    <ol class="ps-3 mb-3">
                        <li>Unduh template CSV, lalu buka dengan Excel atau Google Sheets.</li>
                        <li>Isi satu baris untuk satu unit barang. Jangan mengubah nama kolom.</li>
                        <li>Kolom <strong>nama</strong>, <strong>kategori</strong>, dan <strong>lokasi</strong> wajib diisi.</li>
                        <li>Simpan sebagai CSV, lalu unggah kembali di sini.</li>
                    </ol>

                    <div class="p-3 mb-3" style="background:#f6f9fe;border:1px dashed #d7e4f7;border-radius:12px">
                        <div class="fw-bold mb-1" style="font-size:.75rem">Catatan penting</div>
                        <ul class="mb-0 ps-3" style="font-size:.75rem">
                            <li>Kode barang dan QR dibuat otomatis oleh sistem.</li>
                            <li>Kategori atau lokasi baru akan dibuat otomatis bila belum ada.</li>
                            <li>Baris yang bermasalah dilewati; baris lain tetap diimpor.</li>
                            <li>Gunakan unduhan template agar urutan kolom sesuai.</li>
                        </ul>
                    </div>

                    <div class="fw-bold mb-2" style="font-size:.75rem">Nilai kolom yang diterima</div>
                    <div class="d-flex flex-wrap gap-1">
                        <span class="badge-soft success">kondisi: baik</span>
                        <span class="badge-soft warning">rusak_ringan</span>
                        <span class="badge-soft danger">rusak_berat</span>
                        <span class="badge-soft primary">status: aktif</span>
                        <span class="badge-soft info">dipinjam</span>
                        <span class="badge-soft warning">maintenance</span>
                        <span class="badge-soft secondary">tidak_aktif</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
