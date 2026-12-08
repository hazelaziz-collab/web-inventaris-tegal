@extends('layouts.app')

@section('title', 'Data Barang')
@section('subtitle', 'Kelola seluruh unit inventaris barang kantor')

@section('content')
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
                        <div class="stat-value" style="font-size:1.2rem">{{ rupiah_short($ringkasan['nilai']) }}</div>
                        <div class="stat-label">Nilai Inventaris</div>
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
                <div class="col-12 col-md-4 col-xl-3">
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
                <div class="col-6 col-md-3 col-xl-1">
                    <label class="form-label mb-1">Kondisi</label>
                    <select name="kondisi" class="form-select">
                        <option value="">Semua</option>
                        @foreach (\App\Models\Item::KONDISI as $key => $label)
                            <option value="{{ $key }}" @selected(($filters['kondisi'] ?? null) === $key)>{{ $label }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-6 col-md-3 col-xl-1">
                    <label class="form-label mb-1">Status</label>
                    <select name="status" class="form-select">
                        <option value="">Semua</option>
                        @foreach (\App\Models\Item::STATUS as $key => $label)
                            <option value="{{ $key }}" @selected(($filters['status'] ?? null) === $key)>{{ $label }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-6 col-md-3 col-xl-2">
                    <label class="form-label mb-1">Urutkan</label>
                    <select name="sort" class="form-select">
                        <option value="">Terbaru</option>
                        <option value="nama" @selected(($filters['sort'] ?? '') === 'nama')>Nama A–Z</option>
                        <option value="kode_barang" @selected(($filters['sort'] ?? '') === 'kode_barang')>Kode Barang</option>
                        <option value="harga" @selected(($filters['sort'] ?? '') === 'harga')>Harga Tertinggi</option>
                        <option value="tahun_pengadaan" @selected(($filters['sort'] ?? '') === 'tahun_pengadaan')>Tahun Pengadaan</option>
                    </select>
                </div>
                <div class="col-12 col-md-12 col-xl-1 d-flex gap-2">
                    <button class="btn btn-brand flex-grow-1" type="submit" title="Terapkan filter"><i class="bi bi-funnel"></i></button>
                    @if (collect($filters)->filter()->isNotEmpty())
                        <a href="{{ route('admin.barang.index') }}" class="btn btn-ghost" title="Reset filter"><i class="bi bi-arrow-counterclockwise"></i></a>
                    @endif
                </div>
            </form>
        </div>
    </div>

    <div class="d-flex align-items-center justify-content-between mb-3 flex-wrap gap-2">
        <div class="text-muted" style="font-size:.79rem">
            <strong>{{ $items->total() }}</strong> barang ditemukan · halaman {{ $items->currentPage() }} dari {{ $items->lastPage() }}
        </div>
        <div class="d-flex gap-2 flex-wrap">
            <a href="{{ route('admin.barang.trash') }}" class="btn btn-ghost btn-sm">
                <i class="bi bi-trash3 me-1"></i> Sampah
            </a>
            <a href="{{ route('admin.barang.label') }}" class="btn btn-soft btn-sm">
                <i class="bi bi-printer me-1"></i> Cetak Label
            </a>
            <a href="{{ route('admin.barang.create') }}" class="btn btn-brand btn-sm">
                <i class="bi bi-plus-lg me-1"></i> Tambah Barang
            </a>
        </div>
    </div>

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
                            <th style="width:52px"></th>
                            <th>Barang</th>
                            <th>Kategori</th>
                            <th>Lokasi</th>
                            <th>Kondisi</th>
                            <th>Status</th>
                            <th class="text-end">Harga</th>
                            <th class="text-end" style="width:150px">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($items as $item)
                            <tr>
                                <td>
                                    @if ($item->photoUrl())
                                        <img src="{{ $item->photoUrl() }}" alt="{{ $item->nama }}" class="thumb">
                                    @else
                                        <span class="thumb-icon"><i class="bi {{ $item->categoryIcon() }}"></i></span>
                                    @endif
                                </td>
                                <td>
                                    <a href="{{ route('admin.barang.show', $item) }}" class="cell-title d-block text-reset">{{ \Illuminate\Support\Str::limit($item->nama, 44) }}</a>
                                    <div class="cell-sub mt-1 d-flex align-items-center gap-1 flex-wrap">
                                        <span class="code-chip">{{ $item->kode_barang }}</span>
                                        @if ($item->merk)
                                            <span>· {{ $item->merk }}</span>
                                        @endif
                                    </div>
                                </td>
                                <td><span class="badge-soft secondary"><i class="bi {{ $item->categoryIcon() }}"></i> {{ $item->category?->nama }}</span></td>
                                <td class="cell-sub"><i class="bi bi-geo-alt me-1"></i>{{ $item->location?->nama }}</td>
                                <td><span class="badge-soft {{ $item->kondisiBadge() }}">{{ $item->kondisiLabel() }}</span></td>
                                <td><span class="badge-soft {{ $item->statusBadge() }}">{{ $item->statusLabel() }}</span></td>
                                <td class="text-end fw-semibold" style="font-size:.79rem;white-space:nowrap">{{ rupiah($item->harga) }}</td>
                                <td>
                                    <div class="d-flex gap-1 justify-content-end">
                                        <a href="{{ route('admin.barang.show', $item) }}" class="btn-icon" title="Detail" data-bs-toggle="tooltip"><i class="bi bi-eye"></i></a>
                                        <a href="{{ route('admin.barang.qr', $item) }}" class="btn-icon" title="Label QR" data-bs-toggle="tooltip"><i class="bi bi-qr-code"></i></a>
                                        <a href="{{ route('admin.barang.edit', $item) }}" class="btn-icon" title="Edit" data-bs-toggle="tooltip"><i class="bi bi-pencil"></i></a>
                                        <form method="POST" action="{{ route('admin.barang.destroy', $item) }}">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn-icon danger" title="Hapus" data-bs-toggle="tooltip"
                                                    data-confirm="Hapus &quot;{{ $item->nama }}&quot;? Barang akan dipindahkan ke sampah.">
                                                <i class="bi bi-trash3"></i>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <div class="p-3 d-flex justify-content-between align-items-center flex-wrap gap-2 border-top">
                <div class="text-muted" style="font-size:.76rem">{{ $items->firstItem() }}–{{ $items->lastItem() }} dari {{ $items->total() }}</div>
                {{ $items->links() }}
            </div>
        @endif
    </div>
@endsection
