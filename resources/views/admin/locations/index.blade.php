@extends('layouts.app')

@section('title', 'Lokasi Barang')
@section('subtitle', 'Daftar ruangan dan gedung penyimpanan inventaris')

@section('content')
    <div class="d-flex align-items-center justify-content-between flex-wrap gap-2 mb-3">
        <form method="GET" action="{{ route('admin.lokasi.index') }}" class="d-flex gap-2" style="max-width:360px;width:100%">
            <div class="input-group">
                <span class="input-group-text"><i class="bi bi-search"></i></span>
                <input type="search" name="q" value="{{ request('q') }}" class="form-control" placeholder="Cari lokasi / gedung...">
            </div>
            <button class="btn btn-soft" type="submit"><i class="bi bi-search"></i></button>
        </form>
        <a href="{{ route('admin.lokasi.create') }}" class="btn btn-brand btn-sm">
            <i class="bi bi-plus-lg me-1"></i> Tambah Lokasi
        </a>
    </div>

    <div class="card-soft">
        @if ($locations->isEmpty())
            <div class="empty-state">
                <div class="icon"><i class="bi bi-geo-alt"></i></div>
                <div class="fw-bold" style="font-size:.92rem">Belum ada lokasi</div>
                <div class="text-muted mb-3" style="font-size:.8rem">Tambahkan ruangan seperti Ruang IT, Front Office, atau Ruang Rapat.</div>
                <a href="{{ route('admin.lokasi.create') }}" class="btn btn-brand btn-sm"><i class="bi bi-plus-lg me-1"></i> Tambah Lokasi</a>
            </div>
        @else
            <div class="table-responsive">
                <table class="table table-clean align-middle">
                    <thead>
                        <tr>
                            <th>Nama Lokasi</th>
                            <th>Gedung</th>
                            <th>Lantai</th>
                            <th>Jumlah Barang</th>
                            <th>Keterangan</th>
                            <th class="text-end" style="width:110px">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($locations as $location)
                            <tr>
                                <td>
                                    <div class="cell-title"><i class="bi bi-geo-alt text-primary me-1"></i>{{ $location->nama }}</div>
                                </td>
                                <td class="cell-sub">{{ $location->gedung ?: '-' }}</td>
                                <td class="cell-sub">{{ $location->lantai ? 'Lantai '.$location->lantai : '-' }}</td>
                                <td>
                                    <span class="badge-soft {{ $location->items_count ? 'primary' : 'secondary' }}">
                                        <i class="bi bi-box-seam"></i> {{ $location->items_count }} unit
                                    </span>
                                </td>
                                <td class="cell-sub">{{ \Illuminate\Support\Str::limit($location->keterangan, 50) ?: '-' }}</td>
                                <td>
                                    <div class="d-flex gap-1 justify-content-end">
                                        <a href="{{ route('admin.lokasi.edit', $location) }}" class="btn-icon" title="Edit"><i class="bi bi-pencil"></i></a>
                                        <form method="POST" action="{{ route('admin.lokasi.destroy', $location) }}">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn-icon danger" title="Hapus"
                                                    data-confirm="Hapus lokasi &quot;{{ $location->nama }}&quot;?">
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
                <div class="text-muted" style="font-size:.76rem">{{ $locations->total() }} lokasi</div>
                {{ $locations->links() }}
            </div>
        @endif
    </div>
@endsection
