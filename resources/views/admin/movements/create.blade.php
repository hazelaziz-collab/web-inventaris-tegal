@extends('layouts.app')

@section('title', 'Catat Transaksi')
@section('subtitle', 'Tambahkan riwayat untuk sebuah barang inventaris')

@section('content')
    <div class="mb-3">
        <a href="{{ route('admin.riwayat.index') }}" class="btn btn-ghost btn-sm">
            <i class="bi bi-arrow-left me-1"></i> Kembali
        </a>
    </div>

    <div class="row g-3">
        <div class="col-lg-7">
            <div class="card-soft">
                <div class="card-header">
                    <div class="card-title"><i class="bi bi-journal-plus me-1 text-primary"></i> Form Transaksi</div>
                </div>
                <div class="card-body">
                    <form method="POST" action="{{ route('admin.riwayat.store') }}">
                        @csrf
                        <div class="row g-3">
                            <div class="col-12">
                                <label class="form-label">Barang <span class="req">*</span></label>
                                <select name="item_id" id="itemSelect" class="form-select @error('item_id') is-invalid @enderror" required>
                                    <option value="">— Pilih barang —</option>
                                    @foreach ($items as $item)
                                        <option value="{{ $item->id }}" @selected(old('item_id', $itemTerpilih) == $item->id)>
                                            {{ $item->kode_barang }} — {{ $item->nama }}
                                        </option>
                                    @endforeach
                                </select>
                                @error('item_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>

                            <div class="col-md-6">
                                <label class="form-label">Jenis Transaksi <span class="req">*</span></label>
                                <select name="tipe" class="form-select" required>
                                    <option value="">— Pilih jenis —</option>
                                    @foreach (\App\Enums\MovementType::options() as $key => $label)
                                        <option value="{{ $key }}" @selected(old('tipe') === $key)>{{ $label }}</option>
                                    @endforeach
                                </select>
                            </div>

                            <div class="col-md-6">
                                <label class="form-label">Tanggal <span class="req">*</span></label>
                                <input type="date" name="tanggal" value="{{ old('tanggal', now()->toDateString()) }}" class="form-control" required>
                            </div>

                            <div class="col-md-6" data-movement-field="peminjam">
                                <label class="form-label">Nama Peminjam <span class="req">*</span></label>
                                <input type="text" name="peminjam" value="{{ old('peminjam') }}"
                                       class="form-control @error('peminjam') is-invalid @enderror"
                                       placeholder="Contoh: Bidang Keuangan / Nama pegawai">
                                @error('peminjam')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>

                            <div class="col-md-6" data-movement-field="jatuh_tempo">
                                <label class="form-label">Jatuh Tempo</label>
                                <input type="date" name="jatuh_tempo" value="{{ old('jatuh_tempo') }}"
                                       class="form-control @error('jatuh_tempo') is-invalid @enderror">
                                @error('jatuh_tempo')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                <div class="form-text">Kosongkan bila tidak ada batas waktu pengembalian.</div>
                            </div>

                            <div class="col-12" data-movement-field="location_id">
                                <label class="form-label">Lokasi Tujuan <span class="req">*</span></label>
                                <select name="location_id" class="form-select @error('location_id') is-invalid @enderror">
                                    <option value="">— Pilih lokasi tujuan —</option>
                                    @foreach ($locations as $location)
                                        <option value="{{ $location->id }}" @selected(old('location_id') == $location->id)>
                                            {{ $location->fullName() }}
                                        </option>
                                    @endforeach
                                </select>
                                @error('location_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>

                            <div class="col-12">
                                <label class="form-label">Keterangan</label>
                                <textarea name="keterangan" rows="4" class="form-control"
                                          placeholder="Contoh: Dipinjam oleh Bidang Keuangan untuk rapat evaluasi.">{{ old('keterangan') }}</textarea>
                            </div>

                            <div class="col-12 d-flex gap-2">
                                <button type="submit" class="btn btn-brand">
                                    <i class="bi bi-check2-circle me-1"></i> Simpan Transaksi
                                </button>
                                <a href="{{ route('admin.riwayat.index') }}" class="btn btn-ghost">Batal</a>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <div class="col-lg-5">
            <div class="card-soft">
                <div class="card-header"><div class="card-title"><i class="bi bi-lightbulb me-1 text-warning"></i> Panduan Singkat</div></div>
                <div class="card-body" style="font-size:.8rem;line-height:1.8">
                    <div class="mb-2"><span class="badge-soft success"><i class="bi bi-box-arrow-in-down"></i> Masuk</span> — barang baru diterima / tersedia kembali (status: aktif).</div>
                    <div class="mb-2"><span class="badge-soft danger"><i class="bi bi-box-arrow-up"></i> Keluar</span> — barang dikeluarkan dari inventaris (status: tidak aktif).</div>
                    <div class="mb-2"><span class="badge-soft info"><i class="bi bi-arrow-left-right"></i> Peminjaman</span> — barang dipinjam pegawai / unit lain (status: dipinjam).</div>
                    <div class="mb-2"><span class="badge-soft primary"><i class="bi bi-arrow-counterclockwise"></i> Pengembalian</span> — barang kembali setelah dipinjam (status: aktif).</div>
                    <div class="mb-2"><span class="badge-soft warning"><i class="bi bi-tools"></i> Perbaikan</span> — barang sedang diperbaiki (status: dalam perbaikan).</div>
                    <div><span class="badge-soft secondary"><i class="bi bi-geo-alt"></i> Pemindahan</span> — barang dipindahkan ke lokasi lain (lokasi barang diperbarui).</div>
                    <div class="mt-3 p-2" style="background:#f6f9fe;border:1px dashed #d7e4f7;border-radius:10px;font-size:.75rem">
                        <i class="bi bi-magic text-primary me-1"></i> Status dan lokasi barang ikut diperbarui otomatis agar data tidak berbeda dengan riwayat.
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('styles')
<link href="{{ asset('vendor/select2/css/select2.min.css') }}" rel="stylesheet">
<style>
    .select2-container--default .select2-selection--single {
        height: auto; padding: .45rem .2rem; border: 1px solid #dbe4f0; border-radius: 11px;
    }
    .select2-container--default .select2-selection--single .select2-selection__rendered { line-height: 1.5; color: #0f172a; font-size: .87rem; }
    .select2-container--default .select2-selection--single .select2-selection__arrow { top: 9px; }
    .select2-dropdown { border-color: #dbe4f0; border-radius: 10px; }
</style>
@endpush

@push('scripts')
<script src="{{ asset('vendor/jquery/jquery.min.js') }}"></script>
<script src="{{ asset('vendor/select2/js/select2.min.js') }}"></script>
<script>
    $(function () {
        $('#itemSelect').select2({
            placeholder: 'Cari kode atau nama barang...',
            width: '100%',
            language: {
                noResults: function () { return 'Barang tidak ditemukan'; },
                searching: function () { return 'Mencari...'; }
            }
        });
    });

    (function () {
        const tipe = document.querySelector('select[name="tipe"]');
        if (!tipe) return;

        const fields = {
            peminjam: document.querySelector('[data-movement-field="peminjam"]'),
            jatuh_tempo: document.querySelector('[data-movement-field="jatuh_tempo"]'),
            location_id: document.querySelector('[data-movement-field="location_id"]'),
        };

        function sync() {
            const value = tipe.value;
            const isPinjam = value === 'pinjam';
            const isPindah = value === 'pindah';

            if (fields.peminjam) fields.peminjam.hidden = !isPinjam;
            if (fields.jatuh_tempo) fields.jatuh_tempo.hidden = !isPinjam;
            if (fields.location_id) fields.location_id.hidden = !isPindah;

            if (fields.peminjam) fields.peminjam.querySelector('input')?.toggleAttribute('required', isPinjam);
            if (fields.location_id) fields.location_id.querySelector('select')?.toggleAttribute('required', isPindah);
        }

        tipe.addEventListener('change', sync);
        sync();
    })();
</script>
@endpush
