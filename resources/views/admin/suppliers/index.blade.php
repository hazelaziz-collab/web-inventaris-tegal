@extends('layouts.app')

@section('title', 'Supplier')
@section('subtitle', 'Data penyedia barang, kontak cepat, dan rekap pengadaan')

@section('content')
    <div class="row g-3 mb-3">
        <div class="col-6 col-lg-4">
            <div class="card-soft h-100">
                <div class="card-body py-3">
                    <div class="text-muted" style="font-size:.75rem">Total Penyedia</div>
                    <div class="fw-bold" style="font-size:1.25rem">{{ $ringkasan['total'] }}</div>
                    <div class="text-muted" style="font-size:.75rem">{{ $ringkasan['dipakai'] }} dipakai barang</div>
                </div>
            </div>
        </div>
        <div class="col-6 col-lg-4">
            <div class="card-soft h-100">
                <div class="card-body py-3">
                    <div class="text-muted" style="font-size:.75rem">Penyedia Tanpa Barang</div>
                    <div class="fw-bold" style="font-size:1.25rem">{{ max(0, $ringkasan['total'] - $ringkasan['dipakai']) }}</div>
                    <div class="text-muted" style="font-size:.75rem">data kontak saja</div>
                </div>
            </div>
        </div>
        <div class="col-12 col-lg-4">
            <div class="card-soft h-100">
                <div class="card-body py-3">
                    <div class="text-muted" style="font-size:.75rem">Nilai Aset via Supplier</div>
                    <div class="fw-bold" style="font-size:1.25rem">{{ rupiah_short($ringkasan['nilai']) }}</div>
                    <div class="text-muted" style="font-size:.75rem">{{ rupiah($ringkasan['nilai']) }}</div>
                </div>
            </div>
        </div>
    </div>

    <div class="d-flex align-items-center justify-content-between flex-wrap gap-2 mb-3">
        <form method="GET" action="{{ route('admin.supplier.index') }}" class="d-flex gap-2 flex-wrap" style="max-width:520px;width:100%">
            <div class="input-group" style="min-width:220px;flex:1">
                <span class="input-group-text"><i class="bi bi-search"></i></span>
                <input type="search" name="q" value="{{ request('q') }}" class="form-control" placeholder="Nama, kontak, telepon, email...">
            </div>
            <select name="status" class="form-select" style="max-width:170px" aria-label="Status pemakaian">
                <option value="">Semua status</option>
                <option value="dipakai" @selected(request('status') === 'dipakai')>Dipakai barang</option>
                <option value="kosong" @selected(request('status') === 'kosong')>Belum dipakai</option>
            </select>
            <button class="btn btn-soft" type="submit" aria-label="Cari supplier"><i class="bi bi-search"></i></button>
            @if (request()->filled('q') || request()->filled('status'))
                <a href="{{ route('admin.supplier.index') }}" class="btn btn-ghost" title="Reset filter"><i class="bi bi-arrow-counterclockwise"></i></a>
            @endif
        </form>
        <a href="{{ route('admin.supplier.create') }}" class="btn btn-brand btn-sm">
            <i class="bi bi-plus-lg me-1"></i> Tambah Supplier
        </a>
    </div>

    <div class="card-soft">
        @if ($suppliers->isEmpty())
            <div class="empty-state">
                <div class="icon"><i class="bi bi-truck"></i></div>
                <div class="fw-bold" style="font-size:.92rem">Supplier tidak ditemukan</div>
                <div class="text-muted mb-3" style="font-size:.8rem">
                    {{ request()->filled('q') || request()->filled('status') ? 'Coba ubah kata kunci atau reset filter.' : 'Tambahkan data vendor atau toko penyedia barang inventaris.' }}
                </div>
                @if (request()->filled('q') || request()->filled('status'))
                    <a href="{{ route('admin.supplier.index') }}" class="btn btn-soft btn-sm"><i class="bi bi-arrow-counterclockwise me-1"></i> Reset Filter</a>
                @else
                    <a href="{{ route('admin.supplier.create') }}" class="btn btn-brand btn-sm"><i class="bi bi-plus-lg me-1"></i> Tambah Supplier</a>
                @endif
            </div>
        @else
            <div class="table-responsive">
                <table class="table table-clean align-middle">
                    <thead>
                        <tr>
                            <th>Supplier</th>
                            <th class="d-none d-md-table-cell">Kontak</th>
                            <th class="text-center">Barang</th>
                            <th class="text-end d-none d-md-table-cell">Nilai Aset</th>
                            <th class="text-end" style="width:150px">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($suppliers as $supplier)
                            <tr>
                                <td>
                                    <a href="{{ route('admin.supplier.show', $supplier) }}" class="cell-title text-decoration-none">
                                        <i class="bi bi-truck text-primary me-1"></i>{{ $supplier->nama }}
                                    </a>
                                    <div class="cell-sub mt-1">
                                        {{ $supplier->kontak ?: 'Tanpa nama kontak' }}
                                        @if ($supplier->alamat)
                                            &middot; {{ \Illuminate\Support\Str::limit($supplier->alamat, 40) }}
                                        @endif
                                    </div>
                                </td>
                                <td class="d-none d-md-table-cell">
                                    @if ($supplier->telepon)
                                        <a href="{{ $supplier->whatsappUrl() }}" target="_blank" rel="noopener"
                                           class="badge-soft success text-decoration-none" title="Chat WhatsApp">
                                            <i class="bi bi-whatsapp"></i> {{ $supplier->telepon }}
                                        </a>
                                    @else
                                        <span class="cell-sub">-</span>
                                    @endif
                                    @if ($supplier->email)
                                        <div class="mt-1">
                                            <a href="mailto:{{ $supplier->email }}" class="cell-sub text-decoration-none">
                                                <i class="bi bi-envelope me-1"></i>{{ $supplier->email }}
                                            </a>
                                        </div>
                                    @endif
                                </td>
                                <td class="text-center">
                                    <span class="badge-soft {{ $supplier->items_count ? 'primary' : 'secondary' }}">{{ $supplier->items_count }} unit</span>
                                </td>
                                <td class="text-end fw-semibold d-none d-md-table-cell" style="font-size:.79rem;white-space:nowrap">
                                    {{ rupiah($supplier->items_sum_harga ?? 0) }}
                                </td>
                                <td>
                                    <div class="d-flex gap-1 justify-content-end">
                                        <a href="{{ route('admin.supplier.show', $supplier) }}" class="btn-icon" title="Detail" aria-label="Detail {{ $supplier->nama }}">
                                            <i class="bi bi-eye"></i>
                                        </a>
                                        <a href="{{ route('admin.supplier.edit', $supplier) }}" class="btn-icon" title="Edit" aria-label="Ubah {{ $supplier->nama }}">
                                            <i class="bi bi-pencil"></i>
                                        </a>
                                        <form method="POST" action="{{ route('admin.supplier.destroy', $supplier) }}">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn-icon danger" title="Hapus" aria-label="Hapus {{ $supplier->nama }}"
                                                    data-confirm="Hapus supplier &quot;{{ $supplier->nama }}&quot;? Barang terkait tetap tersimpan.">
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
                <div class="text-muted" style="font-size:.76rem">{{ $suppliers->total() }} supplier</div>
                {{ $suppliers->links() }}
            </div>
        @endif
    </div>
@endsection
