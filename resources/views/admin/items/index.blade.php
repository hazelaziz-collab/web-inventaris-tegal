@extends('layouts.app')

@section('title', 'Data Barang')
@section('subtitle', 'Kelola seluruh unit inventaris barang kantor')

@section('content')
    @php
        $adaFilter = collect(['q', 'category_id', 'location_id', 'supplier_id', 'kondisi', 'status', 'tahun'])
            ->contains(fn (string $key) => filled($filters[$key] ?? null));
    @endphp

    <div class="row g-3 mb-3">
        <div class="col-6 col-xl-3">
            <div class="stat-card py-3">
                <div class="d-flex align-items-center gap-2">
                    <span class="stat-icon bg-soft-blue mb-0" style="width:40px;height:40px;font-size:1rem"><i class="bi bi-box-seam"></i></span>
                    <div>
                        <div class="stat-value" style="font-size:1.2rem">{{ number_format($ringkasan['total'], 0, ',', '.') }}</div>
                        <div class="stat-label">Total Unit</div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-6 col-xl-3">
            <div class="stat-card py-3">
                <div class="d-flex align-items-center gap-2">
                    <span class="stat-icon bg-soft-purple mb-0" style="width:40px;height:40px;font-size:1rem"><i class="bi bi-cash-stack"></i></span>
                    <div>
                        <div class="stat-value" style="font-size:1.2rem">{{ rupiah($ringkasan['nilai']) }}</div>
                        <div class="stat-label">Nilai Inventaris Tercatat</div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-6 col-xl-3">
            <div class="stat-card py-3">
                <div class="d-flex align-items-center gap-2">
                    <span class="stat-icon bg-soft-amber mb-0" style="width:40px;height:40px;font-size:1rem"><i class="bi bi-tools"></i></span>
                    <div>
                        <div class="stat-value" style="font-size:1.2rem">{{ number_format($ringkasan['rusak'], 0, ',', '.') }}</div>
                        <div class="stat-label">Rusak (Ringan/Berat)</div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-6 col-xl-3">
            <div class="stat-card py-3">
                <div class="d-flex align-items-center gap-2">
                    <span class="stat-icon bg-soft-red mb-0" style="width:40px;height:40px;font-size:1rem"><i class="bi bi-wrench-adjustable"></i></span>
                    <div>
                        <div class="stat-value" style="font-size:1.2rem">{{ number_format($ringkasan['maintenance'], 0, ',', '.') }}</div>
                        <div class="stat-label">Dalam Perbaikan</div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="card-soft mb-3">
        <div class="card-body py-3">
            <form method="GET" action="{{ route('admin.barang.index') }}" class="row g-2 align-items-end">
                @if ($modeHapus)
                    <input type="hidden" name="mode" value="hapus">
                @endif
                <div class="col-12 col-md-4 col-xl-2">
                    <label class="form-label mb-1">Cari</label>
                    <div class="input-group">
                        <span class="input-group-text"><i class="bi bi-search"></i></span>
                        <input type="search" name="q" value="{{ $filters['q'] ?? '' }}" class="form-control" placeholder="Nama, kode, serial...">
                    </div>
                </div>
                <div class="col-6 col-md-4 col-xl-2">
                    <label class="form-label mb-1">Kategori</label>
                    <select name="category_id" class="form-select">
                        <option value="">Semua</option>
                        @foreach ($categories as $category)
                            <option value="{{ $category->id }}" @selected(($filters['category_id'] ?? null) == $category->id)>{{ $category->nama }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-6 col-md-4 col-xl-2">
                    <label class="form-label mb-1">Lokasi</label>
                    <select name="location_id" class="form-select">
                        <option value="">Semua</option>
                        @foreach ($locations as $location)
                            <option value="{{ $location->id }}" @selected(($filters['location_id'] ?? null) == $location->id)>{{ $location->nama }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-6 col-md-4 col-xl-2">
                    <label class="form-label mb-1">Supplier</label>
                    <select name="supplier_id" class="form-select">
                        <option value="">Semua</option>
                        @foreach ($suppliers as $supplier)
                            <option value="{{ $supplier->id }}" @selected(($filters['supplier_id'] ?? null) == $supplier->id)>{{ $supplier->nama }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-6 col-md-4 col-xl-2">
                    <label class="form-label mb-1">Kondisi</label>
                    <select name="kondisi" class="form-select">
                        <option value="">Semua</option>
                        @foreach (\App\Enums\ItemKondisi::options() as $key => $label)
                            <option value="{{ $key }}" @selected(($filters['kondisi'] ?? null) === $key)>{{ $label }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-6 col-md-4 col-xl-2">
                    <label class="form-label mb-1">Status</label>
                    <select name="status" class="form-select">
                        <option value="">Semua</option>
                        @foreach (\App\Enums\ItemStatus::options() as $key => $label)
                            <option value="{{ $key }}" @selected(($filters['status'] ?? null) === $key)>{{ $label }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-12 d-flex flex-wrap align-items-end justify-content-between gap-2 pt-1">
                    <div class="d-flex align-items-center gap-2">
                        <label class="form-label mb-0" for="sortBarang">Urutkan</label>
                        <select name="sort" id="sortBarang" class="form-select" style="min-width:190px">
                            <option value="">Terbaru</option>
                            <option value="nama" @selected(($filters['sort'] ?? '') === 'nama')>Nama A–Z</option>
                            <option value="kode_barang" @selected(($filters['sort'] ?? '') === 'kode_barang')>Kode Barang</option>
                            <option value="harga" @selected(($filters['sort'] ?? '') === 'harga')>Harga Tertinggi</option>
                            <option value="tahun_pengadaan" @selected(($filters['sort'] ?? '') === 'tahun_pengadaan')>Tahun Pengadaan</option>
                        </select>
                    </div>
                    <div class="d-flex gap-2">
                        <button class="btn btn-brand" type="submit" title="Terapkan filter"><i class="bi bi-funnel me-1"></i> Terapkan</button>
                        @if (collect($filters)->filter()->isNotEmpty())
                            <a href="{{ route('admin.barang.index') }}" class="btn btn-ghost" title="Reset filter"><i class="bi bi-arrow-counterclockwise"></i></a>
                        @endif
                    </div>
                </div>
            </form>
        </div>
    </div>

    <div class="d-flex align-items-center justify-content-between mb-3 flex-wrap gap-2">
        <div class="text-muted" style="font-size:.79rem">
            <strong>{{ $items->total() }}</strong> barang ditemukan · halaman {{ $items->currentPage() }} dari {{ $items->lastPage() }}
        </div>
        <div class="d-flex gap-2 flex-wrap align-items-center">
            @if ($modeHapus)
                <a href="{{ route('admin.barang.index', request()->except(['mode', 'page'])) }}" class="btn btn-ghost btn-sm">
                    <i class="bi bi-x-lg me-1"></i> Selesai
                </a>
                <button type="submit" form="bulkForm" id="bulkDeleteBtn" class="btn btn-danger btn-sm" disabled
                        data-confirm-selected="Hapus :jumlah barang terpilih? Barang akan dipindahkan ke sampah dan masih bisa dipulihkan."
                        data-confirm-all="Hapus semua :jumlah barang sesuai filter? Barang akan dipindahkan ke sampah dan masih bisa dipulihkan."
                        data-total="{{ $items->total() }}"
                        title="Centang barang yang ingin dihapus terlebih dahulu">
                    <i class="bi bi-trash3 me-1"></i> Hapus Terpilih
                    <span class="badge-soft danger ms-1" id="bulkCount">0</span>
                </button>
            @endif

            @unless ($modeHapus)
                <a href="{{ route('admin.barang.create') }}" class="btn btn-brand btn-sm">
                    <i class="bi bi-plus-lg me-1"></i> Tambah Barang
                </a>

                <div class="dropdown">
                    <button class="btn btn-soft btn-sm dropdown-toggle" type="button" id="aksiLainnyaItems"
                            data-bs-toggle="dropdown" aria-expanded="false">
                        <i class="bi bi-three-dots me-1"></i> Aksi lainnya
                    </button>
                    <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="aksiLainnyaItems">
                        <li>
                            <a href="{{ route('admin.barang.label') }}" class="dropdown-item">
                                <i class="bi bi-printer me-2"></i> Cetak Label
                            </a>
                        </li>
                        <li>
                            <a href="{{ route('admin.barang.import.form') }}" class="dropdown-item">
                                <i class="bi bi-file-earmark-arrow-up me-2"></i> Impor CSV
                            </a>
                        </li>
                        <li><hr class="dropdown-divider"></li>
                        <li>
                            <a href="{{ route('admin.barang.index', array_merge(request()->except(['mode', 'page']), ['mode' => 'hapus'])) }}"
                               class="dropdown-item text-danger">
                                <i class="bi bi-trash3 me-2"></i> Hapus Barang
                            </a>
                        </li>
                    </ul>
                </div>
            @endunless
        </div>
    </div>

    @if ($modeHapus)
        <div class="flash-alert danger mb-3">
            <i class="bi bi-exclamation-triangle"></i>
            <div>
                <strong>Mode hapus aktif.</strong> Centang barang yang akan dihapus, lalu klik <strong>Hapus Terpilih</strong>.
                Barang dipindahkan ke sampah dan masih bisa dipulihkan dari menu Sampah.
                @unless ($adaFilter)
                    <div class="mt-2" style="max-width:360px">
                        <label class="form-label mb-1" for="konfirmasiHapus">
                            Menghapus <strong>seluruh barang</strong> tanpa filter. Ketik <strong>HAPUS</strong> untuk melanjutkan.
                        </label>
                        <input type="text" name="konfirmasi" id="konfirmasiHapus" form="bulkForm"
                               value="" class="form-control form-control-sm" placeholder="HAPUS"
                               autocomplete="off" autocapitalize="characters" spellcheck="false">
                    </div>
                @endunless
            </div>
        </div>

        <form id="bulkForm" method="POST" action="{{ route('admin.barang.bulk-destroy') }}" class="d-none">
            @csrf
            @method('DELETE')
            <input type="hidden" name="semua" id="bulkAll" value="0">
            @foreach (['q', 'category_id', 'location_id', 'supplier_id', 'kondisi', 'status', 'tahun'] as $key)
                <input type="hidden" name="{{ $key }}" value="{{ $filters[$key] ?? '' }}">
            @endforeach
        </form>
    @endif

    <div class="card-soft">
        @if ($items->isEmpty())
            <div class="empty-state">
                <div class="icon"><i class="bi bi-inbox"></i></div>
                <div class="fw-bold" style="font-size:.95rem">Tidak ada barang</div>
                <div class="text-muted mb-3" style="font-size:.82rem">Belum ada data yang cocok dengan filter, atau inventaris masih kosong.</div>
                <a href="{{ route('admin.barang.create') }}" class="btn btn-brand btn-sm"><i class="bi bi-plus-lg me-1"></i> Tambah Barang Pertama</a>
            </div>
        @else
            <div class="table-responsive">
                <table class="table table-clean align-middle">
                    <thead>
                        <tr>
                            @if ($modeHapus)
                                <th style="width:40px" class="text-center">
                                    <input type="checkbox" class="form-check-input m-0" id="selectAllItems"
                                           aria-label="Pilih semua barang pada halaman ini"
                                           title="Pilih semua barang pada halaman ini">
                                </th>
                            @endif
                            <th style="width:52px"></th>
                            <th>Barang</th>
                            <th class="d-none d-md-table-cell">Kategori</th>
                            <th class="d-none d-lg-table-cell">Lokasi</th>
                            <th class="d-none d-md-table-cell">Kondisi</th>
                            <th>Status</th>
                            <th class="text-end d-none d-md-table-cell">Harga</th>
                            <th class="text-end" style="width:150px">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($items as $item)
                            <tr>
                                @if ($modeHapus)
                                    <td class="text-center">
                                        <input type="checkbox" class="form-check-input m-0 js-item-check" form="bulkForm"
                                               name="ids[]" value="{{ $item->id }}" aria-label="Pilih {{ $item->nama }}">
                                    </td>
                                @endif
                                <td>
                                    @if ($item->photoUrl())
                                        <img src="{{ $item->photoUrl() }}" alt="{{ $item->nama }}" class="thumb">
                                    @else
                                        <span class="thumb-icon"><i class="bi {{ $item->categoryIcon() }}"></i></span>
                                    @endif
                                </td>
                                <td>
                                    <a href="{{ route('admin.barang.show', $item) }}" class="cell-title cell-title-clamp d-block text-reset">{{ $item->nama }}</a>
                                    <div class="cell-sub mt-1 d-flex align-items-center gap-1 flex-wrap">
                                        <span class="code-chip">{{ $item->kode_barang }}</span>
                                        @if ($item->merk)
                                            <span>· {{ $item->merk }}</span>
                                        @endif
                                    </div>
                                    <div class="cell-sub mt-1 d-md-none">
                                        {{ $item->location?->nama ?? '-' }} &middot; {{ rupiah($item->harga) }} &middot; {{ $item->kondisiLabel() }}
                                    </div>
                                    <div class="cell-sub mt-1 d-md-none">
                                        <i class="bi bi-truck me-1"></i>{{ $item->supplier?->nama ?? 'Tanpa supplier' }}
                                    </div>
                                </td>
                                <td class="d-none d-md-table-cell">
                                    <span class="badge-soft secondary"><i class="bi {{ $item->categoryIcon() }}"></i> {{ $item->category?->nama }}</span>
                                    <div class="cell-sub mt-1"><i class="bi bi-truck me-1"></i>{{ $item->supplier?->nama ?? 'Tanpa supplier' }}</div>
                                </td>
                                <td class="cell-sub d-none d-lg-table-cell"><i class="bi bi-geo-alt me-1"></i>{{ $item->location?->nama }}</td>
                                <td class="d-none d-md-table-cell"><span class="badge-soft {{ $item->kondisiBadge() }}">{{ $item->kondisiLabel() }}</span></td>
                                <td>
                                    <span class="badge-soft {{ $item->statusBadge() }} text-nowrap" title="{{ $item->statusLabel() }}">
                                        {{ $item->statusShortLabel() }}
                                    </span>
                                </td>
                                <td class="text-end fw-semibold d-none d-md-table-cell" style="font-size:.79rem;white-space:nowrap">{{ rupiah($item->harga) }}</td>
                                <td>
                                    <div class="d-none d-lg-flex gap-1 justify-content-end">
                                        <a href="{{ route('admin.barang.show', $item) }}" class="btn-icon" title="Detail" aria-label="Lihat detail {{ $item->nama }}" data-bs-toggle="tooltip"><i class="bi bi-eye"></i></a>
                                        <a href="{{ route('admin.barang.qr', $item) }}" class="btn-icon" title="Label QR" aria-label="Label QR {{ $item->nama }}" data-bs-toggle="tooltip"><i class="bi bi-qr-code"></i></a>
                                        <a href="{{ route('admin.barang.edit', $item) }}" class="btn-icon" title="Edit" aria-label="Ubah {{ $item->nama }}" data-bs-toggle="tooltip"><i class="bi bi-pencil"></i></a>
                                        <form method="POST" action="{{ route('admin.barang.destroy', $item) }}">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn-icon danger" title="Hapus" aria-label="Hapus {{ $item->nama }}"
                                                    data-confirm="Hapus &quot;{{ $item->nama }}&quot;? Barang akan dipindahkan ke sampah.">
                                                <i class="bi bi-trash3"></i>
                                            </button>
                                        </form>
                                    </div>
                                    <div class="dropdown d-lg-none d-flex justify-content-end">
                                        <button class="btn-icon" type="button" data-bs-toggle="dropdown" data-bs-strategy="fixed" aria-expanded="false"
                                                aria-label="Aksi untuk {{ $item->nama }}">
                                            <i class="bi bi-three-dots-vertical"></i>
                                        </button>
                                        <ul class="dropdown-menu dropdown-menu-end">
                                            <li>
                                                <a href="{{ route('admin.barang.show', $item) }}" class="dropdown-item">
                                                    <i class="bi bi-eye me-2"></i> Lihat detail
                                                </a>
                                            </li>
                                            <li>
                                                <a href="{{ route('admin.barang.qr', $item) }}" class="dropdown-item">
                                                    <i class="bi bi-qr-code me-2"></i> Label QR
                                                </a>
                                            </li>
                                            <li>
                                                <a href="{{ route('admin.barang.edit', $item) }}" class="dropdown-item">
                                                    <i class="bi bi-pencil me-2"></i> Ubah
                                                </a>
                                            </li>
                                            <li><hr class="dropdown-divider"></li>
                                            <li>
                                                <form method="POST" action="{{ route('admin.barang.destroy', $item) }}">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="dropdown-item text-danger"
                                                            data-confirm="Hapus &quot;{{ $item->nama }}&quot;? Barang akan dipindahkan ke sampah.">
                                                        <i class="bi bi-trash3 me-2"></i> Hapus
                                                    </button>
                                                </form>
                                            </li>
                                        </ul>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <div class="p-3 d-flex justify-content-between align-items-center flex-wrap gap-2 border-top">
                <div class="d-flex align-items-center gap-2 flex-wrap">
                    @if ($modeHapus && $items->total() > $items->count())
                        <button type="button" class="btn btn-link p-0 text-decoration-none" style="font-size:.75rem" id="bulkSelectAllFiltered"
                                data-label-select="Pilih semua {{ number_format($items->total(), 0, ',', '.') }} barang sesuai filter"
                                data-label-cancel="Batalkan pilihan semua">
                            Pilih semua {{ number_format($items->total(), 0, ',', '.') }} barang sesuai filter
                        </button>
                    @endif
                </div>
                {{ $items->links() }}
            </div>
        @endif
    </div>
@endsection
