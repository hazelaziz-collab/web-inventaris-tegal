@extends('layouts.app')

@section('title', 'Sampah Barang')
@section('subtitle', 'Barang terhapus yang masih dapat dipulihkan')

@section('content')
    <div class="d-flex align-items-center justify-content-between flex-wrap gap-2 mb-3">
        <a href="{{ route('admin.barang.index') }}" class="btn btn-ghost btn-sm">
            <i class="bi bi-arrow-left me-1"></i> Data barang
        </a>
        <form method="GET" action="{{ route('admin.barang.trash') }}" class="d-flex gap-2" style="max-width:320px;width:100%">
            <div class="input-group">
                <span class="input-group-text"><i class="bi bi-search"></i></span>
                <input type="search" name="q" value="{{ request('q') }}" class="form-control" placeholder="Cari barang terhapus...">
            </div>
        </form>
    </div>

    <div class="flash-alert info mb-3">
        <i class="bi bi-info-circle"></i>
        <div>Barang di sampah tidak tampil di daftar inventaris, laporan, maupun halaman publik. Pulihkan jika masih dibutuhkan.</div>
    </div>

    <div class="card-soft">
        @if ($items->isEmpty())
            <div class="empty-state">
                <div class="icon"><i class="bi bi-trash3"></i></div>
                <div class="fw-bold" style="font-size:.92rem">Sampah kosong</div>
                <div class="text-muted" style="font-size:.8rem">Tidak ada barang yang dihapus.</div>
            </div>
        @else
            <div class="table-responsive">
                <table class="table table-clean align-middle">
                    <thead>
                        <tr>
                            <th>Barang</th>
                            <th>Kategori</th>
                            <th>Lokasi</th>
                            <th>Dihapus</th>
                            <th class="text-end" style="width:190px">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($items as $item)
                            <tr>
                                <td>
                                    <div class="cell-title">{{ $item->nama }}</div>
                                    <div class="cell-sub mt-1"><span class="code-chip">{{ $item->kode_barang }}</span></div>
                                </td>
                                <td class="cell-sub">{{ $item->category?->nama }}</td>
                                <td class="cell-sub">{{ $item->location?->nama }}</td>
                                <td class="cell-sub">{{ tanggal_id($item->deleted_at, 'd M Y H:i') }}</td>
                                <td>
                                    <div class="d-flex gap-1 justify-content-end">
                                        <form method="POST" action="{{ route('admin.barang.restore', $item->id) }}">
                                            @csrf
                                            <button type="submit" class="btn btn-soft btn-sm">
                                                <i class="bi bi-arrow-counterclockwise me-1"></i> Pulihkan
                                            </button>
                                        </form>
                                        <form method="POST" action="{{ route('admin.barang.force-delete', $item->id) }}">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-ghost btn-sm text-danger"
                                                    data-confirm="Hapus permanen &quot;{{ $item->nama }}&quot;? Tindakan ini tidak dapat dibatalkan.">
                                                <i class="bi bi-x-circle"></i>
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
                <div class="text-muted" style="font-size:.76rem">{{ $items->total() }} barang di sampah</div>
                {{ $items->links() }}
            </div>
        @endif
    </div>
@endsection
