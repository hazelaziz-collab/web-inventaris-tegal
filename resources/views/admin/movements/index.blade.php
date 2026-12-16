@extends('layouts.app')

@section('title', 'Riwayat Transaksi')
@section('subtitle', 'Catatan masuk, keluar, peminjaman, dan perawatan barang')

@section('content')
    <div class="row g-3 mb-3">
        <div class="col-6 col-lg-3">
            <div class="stat-card py-3 d-flex align-items-center gap-2">
                <span class="stat-icon bg-soft-blue mb-0" style="width:40px;height:40px;font-size:1rem"><i class="bi bi-journal-text"></i></span>
                <div><div class="stat-value" style="font-size:1.15rem">{{ $ringkasan['total'] }}</div><div class="stat-label">Total Catatan</div></div>
            </div>
        </div>
        <div class="col-6 col-lg-3">
            <div class="stat-card py-3 d-flex align-items-center gap-2">
                <span class="stat-icon bg-soft-green mb-0" style="width:40px;height:40px;font-size:1rem"><i class="bi bi-calendar-check"></i></span>
                <div><div class="stat-value" style="font-size:1.15rem">{{ $ringkasan['bulan_ini'] }}</div><div class="stat-label">Bulan Ini</div></div>
            </div>
        </div>
        <div class="col-6 col-lg-3">
            <div class="stat-card py-3 d-flex align-items-center gap-2">
                <span class="stat-icon bg-soft-amber mb-0" style="width:40px;height:40px;font-size:1rem"><i class="bi bi-tools"></i></span>
                <div><div class="stat-value" style="font-size:1.15rem">{{ $ringkasan['perbaikan'] }}</div><div class="stat-label">Perbaikan</div></div>
            </div>
        </div>
        <div class="col-6 col-lg-3">
            <div class="stat-card py-3 d-flex align-items-center gap-2">
                <span class="stat-icon bg-soft-red mb-0" style="width:40px;height:40px;font-size:1rem"><i class="bi bi-exclamation-triangle"></i></span>
                <div><div class="stat-value" style="font-size:1.15rem">{{ $ringkasan['terlambat'] }}</div><div class="stat-label">Terlambat</div></div>
            </div>
        </div>
    </div>

    @if ($ringkasan['terlambat'] > 0)
        <div class="flash-alert warning mb-3">
            <i class="bi bi-exclamation-triangle"></i>
            <div class="flex-grow-1">
                Ada {{ $ringkasan['terlambat'] }} peminjaman yang melewati jatuh tempo.
                <a href="{{ route('admin.riwayat.index', ['terlambat' => 1]) }}" class="fw-bold ms-1">Lihat daftar</a>.
            </div>
        </div>
    @endif

    <div class="card-soft mb-3">
        <div class="card-body py-3">
            <form method="GET" action="{{ route('admin.riwayat.index') }}" class="row g-2 align-items-end">
                <div class="col-12 col-md-4">
                    <label class="form-label mb-1">Cari barang</label>
                    <div class="input-group">
                        <span class="input-group-text"><i class="bi bi-search"></i></span>
                        <input type="search" name="q" value="{{ request('q') }}" class="form-control" placeholder="Nama / kode barang...">
                    </div>
                </div>
                <div class="col-6 col-md-2">
                    <label class="form-label mb-1">Jenis</label>
                    <select name="tipe" class="form-select">
                        <option value="">Semua</option>
                        @foreach (\App\Enums\MovementType::options() as $key => $label)
                            <option value="{{ $key }}" @selected(request('tipe') === $key)>{{ $label }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-6 col-md-2">
                    <label class="form-label mb-1">Dari tanggal</label>
                    <input type="date" name="dari" value="{{ request('dari') }}" class="form-control">
                </div>
                <div class="col-6 col-md-2">
                    <label class="form-label mb-1">Sampai</label>
                    <input type="date" name="sampai" value="{{ request('sampai') }}" class="form-control">
                </div>
                <div class="col-6 col-md-2 d-flex gap-2">
                    <button class="btn btn-brand flex-grow-1" type="submit"><i class="bi bi-funnel me-1"></i> Filter</button>
                    @if (request()->hasAny(['q', 'tipe', 'dari', 'sampai', 'terlambat']))
                        <a href="{{ route('admin.riwayat.index') }}" class="btn btn-ghost" title="Reset"><i class="bi bi-arrow-counterclockwise"></i></a>
                    @endif
                </div>
            </form>
        </div>
    </div>

    <div class="d-flex justify-content-end mb-3">
        <a href="{{ route('admin.riwayat.create') }}" class="btn btn-brand btn-sm">
            <i class="bi bi-plus-lg me-1"></i> Catat Transaksi
        </a>
    </div>

    <div class="card-soft">
        @if ($movements->isEmpty())
            <div class="empty-state">
                <div class="icon"><i class="bi bi-journal-text"></i></div>
                <div class="fw-bold" style="font-size:.92rem">Belum ada riwayat</div>
                <div class="text-muted mb-3" style="font-size:.8rem">Catat transaksi barang masuk, keluar, atau perbaikan.</div>
                <a href="{{ route('admin.riwayat.create') }}" class="btn btn-brand btn-sm"><i class="bi bi-plus-lg me-1"></i> Catat Transaksi</a>
            </div>
        @else
            <div class="table-responsive">
                <table class="table table-clean align-middle">
                    <thead>
                        <tr>
                            <th style="width:110px">Tanggal</th>
                            <th>Barang</th>
                            <th>Jenis</th>
                            <th>Peminjam / Jatuh Tempo</th>
                            <th>Keterangan</th>
                            <th>Dicatat oleh</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($movements as $movement)
                            <tr>
                                <td class="cell-sub">{{ tanggal_id($movement->tanggal, 'd M Y') }}</td>
                                <td>
                                    @if ($movement->item && ! $movement->item->trashed())
                                        <a href="{{ route('admin.barang.show', $movement->item) }}" class="cell-title d-block text-reset">
                                            {{ \Illuminate\Support\Str::limit($movement->namaBarang(), 38) }}
                                        </a>
                                    @else
                                        <span class="cell-title d-block">
                                            {{ \Illuminate\Support\Str::limit($movement->namaBarang(), 38) }}
                                        </span>
                                        @if ($movement->item_id)
                                            <span class="text-muted" style="font-size:.75rem">Barang ada di sampah</span>
                                        @endif
                                    @endif
                                    <div class="cell-sub mt-1"><span class="code-chip">{{ $movement->kodeBarang() }}</span></div>
                                </td>
                                <td>
                                    <span class="badge-soft {{ $movement->tipeBadge() }}">
                                        <i class="bi {{ $movement->tipeIcon() }}"></i> {{ $movement->tipeLabel() }}
                                    </span>
                                    @if ($movement->isOverdue())
                                        <span class="badge-soft danger d-block mt-1" style="font-size:.75rem">
                                            <i class="bi bi-exclamation-triangle"></i> Terlambat {{ $movement->hariTerlambat() }} hari
                                        </span>
                                    @endif
                                </td>
                                <td class="cell-sub">
                                    @if ($movement->tipe === 'pinjam')
                                        <div class="fw-semibold" style="font-size:.8rem">{{ $movement->peminjam ?: '-' }}</div>
                                        <div style="font-size:.75rem">
                                            @if ($movement->jatuh_tempo)
                                                Jatuh tempo {{ tanggal_id($movement->jatuh_tempo, 'd M Y') }}
                                            @else
                                                Tanpa jatuh tempo
                                            @endif
                                        </div>
                                    @else
                                        -
                                    @endif
                                </td>
                                <td class="cell-sub">{{ \Illuminate\Support\Str::limit($movement->keterangan, 60) ?: '-' }}</td>
                                <td class="cell-sub">{{ $movement->user?->name ?? 'Sistem' }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            <div class="p-3 d-flex justify-content-between align-items-center flex-wrap gap-2 border-top">
                <div class="text-muted" style="font-size:.76rem">{{ $movements->total() }} catatan</div>
                {{ $movements->links() }}
            </div>
        @endif
    </div>
@endsection
