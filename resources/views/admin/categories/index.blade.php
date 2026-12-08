@extends('layouts.app')

@section('title', 'Kategori Barang')
@section('subtitle', 'Kelompokkan barang inventaris berdasarkan jenisnya')

@section('content')
    <div class="d-flex align-items-center justify-content-between flex-wrap gap-2 mb-3">
        <form method="GET" action="{{ route('admin.kategori.index') }}" class="d-flex gap-2" style="max-width:360px;width:100%">
            <div class="input-group">
                <span class="input-group-text"><i class="bi bi-search"></i></span>
                <input type="search" name="q" value="{{ request('q') }}" class="form-control" placeholder="Cari kategori...">
            </div>
            <button class="btn btn-soft" type="submit"><i class="bi bi-search"></i></button>
        </form>
        <a href="{{ route('admin.kategori.create') }}" class="btn btn-brand btn-sm">
            <i class="bi bi-plus-lg me-1"></i> Tambah Kategori
        </a>
    </div>

    <div class="card-soft">
        @if ($categories->isEmpty())
            <div class="empty-state">
                <div class="icon"><i class="bi bi-tags"></i></div>
                <div class="fw-bold" style="font-size:.92rem">Belum ada kategori</div>
                <div class="text-muted mb-3" style="font-size:.8rem">Tambahkan kategori seperti Komputer, Laptop, Printer, atau AC.</div>
                <a href="{{ route('admin.kategori.create') }}" class="btn btn-brand btn-sm"><i class="bi bi-plus-lg me-1"></i> Tambah Kategori</a>
            </div>
        @else
            <div class="table-responsive">
                <table class="table table-clean align-middle">
                    <thead>
                        <tr>
                            <th style="width:60px">Ikon</th>
                            <th>Nama Kategori</th>
                            <th>Kode</th>
                            <th>Jumlah Barang</th>
                            <th>Deskripsi</th>
                            <th class="text-end" style="width:110px">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($categories as $category)
                            <tr>
                                <td><span class="thumb-icon"><i class="bi {{ $category->icon() }}"></i></span></td>
                                <td class="cell-title">{{ $category->nama }}</td>
                                <td><span class="code-chip">{{ $category->kode }}</span></td>
                                <td>
                                    <span class="badge-soft {{ $category->items_count ? 'primary' : 'secondary' }}">
                                        <i class="bi bi-box-seam"></i> {{ $category->items_count }} unit
                                    </span>
                                </td>
                                <td class="cell-sub">{{ \Illuminate\Support\Str::limit($category->deskripsi, 60) ?: '-' }}</td>
                                <td>
                                    <div class="d-flex gap-1 justify-content-end">
                                        <a href="{{ route('admin.kategori.edit', $category) }}" class="btn-icon" title="Edit"><i class="bi bi-pencil"></i></a>
                                        <form method="POST" action="{{ route('admin.kategori.destroy', $category) }}">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn-icon danger" title="Hapus"
                                                    data-confirm="Hapus kategori &quot;{{ $category->nama }}&quot;?">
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
                <div class="text-muted" style="font-size:.76rem">{{ $categories->total() }} kategori</div>
                {{ $categories->links() }}
            </div>
        @endif
    </div>
@endsection
