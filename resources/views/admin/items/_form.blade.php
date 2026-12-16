@php
    $isEdit = isset($item) && $item;
@endphp

<form method="POST"
      action="{{ $isEdit ? route('admin.barang.update', $item) : route('admin.barang.store') }}"
      enctype="multipart/form-data"
      id="formBarang">
    @csrf
    @if ($isEdit)
        @method('PUT')
    @endif

    <div class="row g-3">
        <div class="col-lg-8">
            <div class="card-soft mb-3">
                <div class="card-header">
                    <div class="card-title"><i class="bi bi-card-text me-1 text-primary"></i> Identitas Barang</div>
                    <span class="badge-soft secondary">Wajib diisi</span>
                </div>
                <div class="card-body">
                    <div class="row g-3">
                        <div class="col-12">
                            <label class="form-label">Nama Barang <span class="req">*</span></label>
                            <input type="text" name="nama" value="{{ old('nama', $item->nama ?? '') }}"
                                   class="form-control @error('nama') is-invalid @enderror"
                                   placeholder="Contoh: PC Desktop Lenovo ThinkCentre M70q" required>
                            @error('nama')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>

                        <div class="col-md-6">
                            <label class="form-label">Kategori <span class="req">*</span></label>
                            <select name="category_id" id="categorySelect" class="form-select @error('category_id') is-invalid @enderror" required>
                                <option value="">— Pilih kategori —</option>
                                @foreach ($categories as $category)
                                    <option value="{{ $category->id }}" data-kode="{{ $category->kode }}"
                                        @selected(old('category_id', $item->category_id ?? request('category_id')) == $category->id)>
                                        {{ $category->nama }} ({{ $category->kode }})
                                    </option>
                                @endforeach
                            </select>
                            @error('category_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>

                        <div class="col-md-6">
                            <label class="form-label">Kode Barang</label>
                            <div class="input-group">
                                <input type="text" name="kode_barang" id="kodeBarang" value="{{ old('kode_barang', $item->kode_barang ?? '') }}"
                                       class="form-control @error('kode_barang') is-invalid @enderror"
                                       placeholder="Otomatis, mis. PC-0001">
                                <button class="btn btn-ghost" type="button" id="btnGenerateKode" title="Buat kode otomatis">
                                    <i class="bi bi-arrow-repeat"></i>
                                </button>
                            </div>
                            <div class="form-text">Kosongkan agar sistem membuat kode otomatis berdasarkan kategori.</div>
                            @error('kode_barang')<div class="text-danger fs-12 mt-1">{{ $message }}</div>@enderror
                        </div>

                        <div class="col-md-6">
                            <label class="form-label">Lokasi / Ruangan <span class="req">*</span></label>
                            <select name="location_id" class="form-select @error('location_id') is-invalid @enderror" required>
                                <option value="">— Pilih lokasi —</option>
                                @foreach ($locations as $location)
                                    <option value="{{ $location->id }}" @selected(old('location_id', $item->location_id ?? '') == $location->id)>
                                        {{ $location->nama }}{{ $location->gedung ? ' — '.$location->gedung : '' }}
                                    </option>
                                @endforeach
                            </select>
                            @error('location_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>

                        <div class="col-md-6">
                            <label class="form-label">Supplier / Penyedia</label>
                            <select name="supplier_id" class="form-select @error('supplier_id') is-invalid @enderror">
                                <option value="">— Tidak dicantumkan —</option>
                                @foreach ($suppliers as $supplier)
                                    <option value="{{ $supplier->id }}" @selected(old('supplier_id', $item->supplier_id ?? '') == $supplier->id)>{{ $supplier->nama }}</option>
                                @endforeach
                            </select>
                            <div class="form-text">
                                Opsional. <a href="{{ route('admin.supplier.index') }}" target="_blank" rel="noopener">Kelola data supplier</a>
                                atau lihat <a href="{{ route('admin.supplier.index') }}" target="_blank" rel="noopener">rekap per penyedia</a>.
                            </div>
                            @error('supplier_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>

                        <div class="col-md-6">
                            <label class="form-label">Penanggung Jawab</label>
                            <input type="text" name="penanggung_jawab" value="{{ old('penanggung_jawab', $item->penanggung_jawab ?? '') }}"
                                   class="form-control @error('penanggung_jawab') is-invalid @enderror"
                                   placeholder="Nama pegawai / bagian">
                            @error('penanggung_jawab')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>

                        <div class="col-md-6">
                            <label class="form-label">Merk</label>
                            <input type="text" name="merk" value="{{ old('merk', $item->merk ?? '') }}"
                                   class="form-control" placeholder="Contoh: Lenovo, HP, Epson">
                        </div>

                        <div class="col-md-6">
                            <label class="form-label">Model / Tipe</label>
                            <input type="text" name="model" value="{{ old('model', $item->model ?? '') }}"
                                   class="form-control" placeholder="Contoh: ThinkCentre M70q">
                        </div>

                        <div class="col-md-6">
                            <label class="form-label">Nomor Seri</label>
                            <input type="text" name="serial_number" value="{{ old('serial_number', $item->serial_number ?? '') }}"
                                   class="form-control" placeholder="Serial number perangkat">
                        </div>

                        <div class="col-md-3">
                            <label class="form-label">Tahun Pengadaan</label>
                            <input type="number" name="tahun_pengadaan" value="{{ old('tahun_pengadaan', $item->tahun_pengadaan ?? '') }}"
                                   class="form-control" min="1990" max="{{ date('Y') + 1 }}" placeholder="{{ date('Y') }}"
                                   readonly aria-readonly="true" tabindex="-1">
                            <div class="form-text">Otomatis mengikuti tanggal pengadaan.</div>
                        </div>

                        <div class="col-md-3">
                            <label class="form-label">Tanggal Pengadaan</label>
                            <input type="date" name="tanggal_pengadaan"
                                   value="{{ old('tanggal_pengadaan', isset($item->tanggal_pengadaan) ? $item->tanggal_pengadaan?->format('Y-m-d') : '') }}"
                                   class="form-control">
                        </div>

                        <div class="col-md-6">
                            <label class="form-label">Harga Perolehan</label>
                            <div class="input-group">
                                <span class="input-group-text">Rp</span>
                                <input type="number" name="harga" value="{{ old('harga', $item->harga ?? 0) }}"
                                       class="form-control @error('harga') is-invalid @enderror" min="0" step="1000" placeholder="0">
                            </div>
                            @error('harga')<div class="text-danger fs-12 mt-1">{{ $message }}</div>@enderror
                        </div>

                        <div class="col-md-3">
                            <label class="form-label">Kondisi <span class="req">*</span></label>
                            <select name="kondisi" class="form-select" required>
                                @foreach (\App\Enums\ItemKondisi::options() as $key => $label)
                                    <option value="{{ $key }}" @selected(old('kondisi', $item->kondisi ?? 'baik') === $key)>{{ $label }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div class="col-md-3">
                            <label class="form-label">Status <span class="req">*</span></label>
                            <select name="status" class="form-select" required>
                                @foreach (\App\Enums\ItemStatus::options() as $key => $label)
                                    <option value="{{ $key }}" @selected(old('status', $item->status ?? 'aktif') === $key)>{{ $label }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div class="col-12">
                            <label class="form-label">Keterangan Tambahan</label>
                            <textarea name="keterangan" rows="3" class="form-control @error('keterangan') is-invalid @enderror"
                                      placeholder="Catatan kondisi, kelengkapan, atau informasi penting lainnya...">{{ old('keterangan', $item->keterangan ?? '') }}</textarea>
                            @error('keterangan')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-lg-4">
            <div class="card-soft mb-3">
                <div class="card-header">
                    <div class="card-title"><i class="bi bi-image me-1 text-primary"></i> Foto Barang</div>
                </div>
                <div class="card-body">
                    <div class="mb-3">
                        <img id="fotoPreview"
                             src="{{ $isEdit && $item->photoUrl() ? $item->photoUrl() : '' }}"
                             alt="Pratinjau foto"
                             class="public-photo {{ $isEdit && $item->photoUrl() ? '' : 'd-none' }}">
                        <div id="fotoPlaceholder" class="public-photo-placeholder {{ $isEdit && $item->photoUrl() ? 'd-none' : '' }}">
                            <div class="text-center">
                                <i class="bi bi-cloud-arrow-up d-block mb-2"></i>
                                <span style="font-size:.75rem;color:#94a3b8">Belum ada foto</span>
                            </div>
                        </div>
                    </div>

                    <label class="form-label">Unggah foto</label>
                    <input type="file" name="foto" id="fotoInput" accept="image/png,image/jpeg,image/webp"
                           class="form-control @error('foto') is-invalid @enderror" data-preview-target="#fotoPreview">
                    <div class="form-text">JPG, PNG, atau WEBP. Maksimal 2 MB.</div>
                    @error('foto')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror

                    @if ($isEdit && $item->foto)
                        <div class="form-check mt-3">
                            <input class="form-check-input" type="checkbox" name="hapus_foto" id="hapus_foto" value="1">
                            <label class="form-check-label fs-13 text-danger" for="hapus_foto">
                                <i class="bi bi-trash3 me-1"></i> Hapus foto saat ini
                            </label>
                        </div>
                    @endif
                </div>
            </div>

            <div class="card-soft mb-3">
                <div class="card-header">
                    <div class="card-title"><i class="bi bi-qr-code me-1 text-primary"></i> QR Code</div>
                </div>
                <div class="card-body">
                    @if ($isEdit)
                        <p class="text-muted mb-2" style="font-size:.78rem">QR code sudah dibuat otomatis dan tidak perlu diubah.</p>
                        <a href="{{ route('admin.barang.qr', $item) }}" class="btn btn-soft btn-sm w-100">
                            <i class="bi bi-printer me-1"></i> Lihat &amp; Cetak Label
                        </a>
                    @else
                        <p class="text-muted mb-0" style="font-size:.78rem">
                            QR code unik akan dibuat otomatis setelah barang disimpan. Label dapat langsung dicetak dari halaman detail.
                        </p>
                    @endif
                </div>
            </div>

            <div class="card-soft">
                <div class="card-body d-grid gap-2">
                    <button type="submit" class="btn btn-brand">
                        <i class="bi bi-check2-circle me-1"></i> {{ $isEdit ? 'Simpan Perubahan' : 'Simpan Barang' }}
                    </button>
                    <a href="{{ $isEdit ? route('admin.barang.show', $item) : route('admin.barang.index') }}" class="btn btn-ghost">
                        Batal
                    </a>
                </div>
            </div>
        </div>
    </div>
</form>

@push('scripts')
<script>
    (function () {
        const categorySelect = document.getElementById('categorySelect');
        const kodeInput = document.getElementById('kodeBarang');
        const btn = document.getElementById('btnGenerateKode');
        const endpoint = @json(route('admin.barang.kode'));
        const isEdit = @json($isEdit);

        async function requestKode() {
            if (!categorySelect?.value) {
                kodeInput?.focus();
                return;
            }

            try {
                const res = await fetch(endpoint + '?category_id=' + encodeURIComponent(categorySelect.value), {
                    headers: { 'Accept': 'application/json', 'X-Requested-With': 'XMLHttpRequest' }
                });
                const data = await res.json();
                if (data.kode) kodeInput.value = data.kode;
            } catch (e) {
                console.warn('Gagal membuat kode otomatis', e);
            }
        }

        function generateKode() {
            if (!categorySelect?.value) {
                kodeInput?.focus();
                return;
            }

            if (isEdit && kodeInput.value.trim() !== '') {
                const konfirmasi = 'Ganti kode barang dengan kode baru?';

                if (typeof window.artegaConfirm === 'function') {
                    window.artegaConfirm(konfirmasi, requestKode);
                } else if (window.confirm(konfirmasi)) {
                    requestKode();
                }

                return;
            }

            requestKode();
        }

        btn?.addEventListener('click', generateKode);
        categorySelect?.addEventListener('change', () => {
            if (!isEdit && kodeInput.value.trim() === '') generateKode();
        });

        // Sembunyikan placeholder ketika foto dipilih.
        const fotoInput = document.getElementById('fotoInput');
        fotoInput?.addEventListener('change', () => {
            if (fotoInput.files && fotoInput.files.length) {
                document.getElementById('fotoPlaceholder')?.classList.add('d-none');
            }
        });

        // Tahun pengadaan selalu mengikuti tanggal pengadaan.
        const tanggalInput = document.querySelector('input[name="tanggal_pengadaan"]');
        const tahunInput = document.querySelector('input[name="tahun_pengadaan"]');

        function sinkronkanTahun() {
            if (tanggalInput?.value && tahunInput) {
                tahunInput.value = tanggalInput.value.slice(0, 4);
            }
        }

        tanggalInput?.addEventListener('change', sinkronkanTahun);
        sinkronkanTahun();
    })();
</script>
@endpush
