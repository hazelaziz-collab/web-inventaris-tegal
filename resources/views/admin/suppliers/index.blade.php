@extends('layouts.app')

@section('title', 'Supplier')
@section('subtitle', 'Data penyedia / vendor pengadaan barang')

@section('content')
    <div class="d-flex align-items-center justify-content-between flex-wrap gap-2 mb-3">
        <form method="GET" action="{{ route('admin.supplier.index') }}" class="d-flex gap-2" style="max-width:360px;width:100%">
            <div class="input-group">
                <span class="input-group-text"><i class="bi bi-search"></i></span>
                <input type="search" name="q" value="{{ request('q') }}" class="form-control" placeholder="Cari supplier...">
            </div>
            <button class="btn btn-soft" type="submit"><i class="bi bi-search"></i></button>
        </form>
        <a href="{{ route('admin.supplier.create') }}" class="btn btn-brand btn-sm">
            <i class="bi bi-plus-lg me-1"></i> Tambah Supplier
        </a>
    </div>

    <div class="card-soft">
        @if ($suppliers->isEmpty())
            <div class="empty-state">
                <div class="icon"><i class="bi bi-truck"></i></div>
                <div class="fw-bold" style="font-size:.92rem">Belum ada supplier</div>
                <div class="text-muted mb-3" style="font-size:.8rem">Tambahkan data vendor atau toko penyedia barang inventaris.</div>
                <a href="{{ route('admin.supplier.create') }}" class="btn btn-brand btn-sm"><i class="bi bi-plus-lg me-1"></i> Tambah Supplier</a>
            </div>
        @else
            <div class="table-responsive">
                <table class="table table-clean align-middle">
                    <thead>
                        <tr>
                            <th>Nama Supplier</th>
                            <th>Kontak</th>
                            <th>Telepon</th>
                            <th>Email</th>
                            <th>Barang</th>
                            <th class="text-end" style="width:110px">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($suppliers as $supplier)
                            <tr>
                                <td><div class="cell-title"><i class="bi bi-truck text-primary me-1"></i>{{ $supplier->nama }}</div></td>
                                <td class="cell-sub">{{ $supplier->kontak ?: '-' }}</td>
                                <td class="cell-sub">{{ $supplier->telepon ?: '-' }}</td>
                                <td class="cell-sub">{{ $supplier->email ?: '-' }}</td>
                                <td><span class="badge-soft {{ $supplier->items_count ? 'primary' : 'secondary' }}">{{ $supplier->items_count }} unit</span></td>
                                <td>
                                    <div class="d-flex gap-1 justify-content-end">
                                        <a href="{{ route('admin.supplier.edit', $supplier) }}" class="btn-icon" title="Edit"><i class="bi bi-pencil"></i></a>
                                        <form method="POST" action="{{ route('admin.supplier.destroy', $supplier) }}">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn-icon danger" title="Hapus"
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
