@extends('layouts.app')

@section('title', 'Daftar Barang')
@section('subtitle', 'Pantau seluruh data inventaris barang kantor')

@section('content')
    @php $isAdmin = auth()->user()->isAdmin(); @endphp

    <div class="card-soft mb-3">
        <div class="card-body py-3">
            <form method="GET" action="{{ route('items.index') }}" class="row g-2 align-items-end">
                <div class="col-12 col-md-4 col-xl-2">
                    <label class="form-label mb-1">Cari barang</label>
                    <div class="input-group">
                        <span class="input-group-text"><i class="bi bi-search"></i></span>
                        <input type="search" name="q" value="{{ $filters['q'] ?? '' }}" class="form-control" placeholder="Nama, kode, merk, serial...">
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
                <div class="col-12 col-md-4 col-xl-2 d-flex gap-2">
                    <button class="btn btn-brand flex-grow-1" type="submit"><i class="bi bi-funnel me-1"></i> Filter</button>
                    @if (collect($filters)->filter()->isNotEmpty())
                        <a href="{{ route('items.index') }}" class="btn btn-ghost" title="Reset filter"><i class="bi bi-arrow-counterclockwise"></i></a>
                    @endif
                </div>
            </form>
        </div>
    </div>

    <div class="d-flex align-items-center justify-content-between mb-3 flex-wrap gap-2">
        <div class="text-muted" style="font-size:.8rem">
            Menampilkan <strong>{{ $items->firstItem() ?? 0 }}–{{ $items->lastItem() ?? 0 }}</strong> dari <strong>{{ $items->total() }}</strong> barang
        </div>
        @if ($isAdmin)
            <a href="{{ route('admin.barang.create') }}" class="btn btn-brand btn-sm">
                <i class="bi bi-plus-lg me-1"></i> Tambah Barang
            </a>
        @endif
    </div>

    @if ($items->isEmpty())
        <div class="card-soft">
            <div class="empty-state">
                <div class="icon"><i class="bi bi-search"></i></div>
                <div class="fw-bold" style="font-size:.95rem">Barang tidak ditemukan</div>
                <div class="text-muted mb-3" style="font-size:.82rem">Coba ubah kata kunci atau reset filter pencarian.</div>
                <a href="{{ route('items.index') }}" class="btn btn-soft btn-sm"><i class="bi bi-arrow-counterclockwise me-1"></i> Reset Filter</a>
            </div>
        </div>
    @else
        <div class="row g-3">
            @foreach ($items as $item)
                <div class="col-sm-6 col-lg-4 col-xxl-3">
                    <div class="pub-item-card h-100">
                        <div class="pub-item-thumb" style="height:112px">
                            @if ($item->photoUrl())
                                <img src="{{ $item->photoUrl() }}" alt="Foto {{ $item->nama }}">
                            @else
                                <i class="bi {{ $item->categoryIcon() }}"></i>
                            @endif
                        </div>
                        <div class="p-3 d-flex flex-column flex-grow-1">
                            <div class="d-flex align-items-center gap-1 flex-wrap mb-2">
                                <span class="code-chip">{{ $item->kode_barang }}</span>
                                <span class="badge-soft {{ $item->kondisiBadge() }}">{{ $item->kondisiLabel() }}</span>
                            </div>
                            <div class="fw-bold" style="font-size:.88rem;line-height:1.35">{{ $item->nama }}</div>
                            <div class="text-muted mt-1" style="font-size:.75rem">
                                <i class="bi bi-geo-alt me-1"></i>{{ $item->location?->nama ?? '-' }}
                            </div>
                            <div class="text-muted mt-1" style="font-size:.75rem">
                                <i class="bi bi-tag me-1"></i>{{ $item->category?->nama }}
                            </div>
                            <div class="text-muted mt-1" style="font-size:.75rem">
                                <i class="bi bi-truck me-1"></i>{{ $item->supplier?->nama ?? 'Tanpa supplier' }}
                            </div>
                            <div class="d-flex align-items-center justify-content-between mt-3 pt-2" style="border-top:1px solid #eef3f9">
                                <span class="badge-soft {{ $item->statusBadge() }}">{{ $item->statusLabel() }}</span>
                                <a href="{{ $isAdmin ? route('admin.barang.show', $item) : route('items.show', $item) }}" class="btn btn-soft btn-sm">
                                    Detail <i class="bi bi-arrow-right ms-1"></i>
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>

        <div class="mt-4 d-flex justify-content-center">
            {{ $items->links() }}
        </div>
    @endif
@endsection
