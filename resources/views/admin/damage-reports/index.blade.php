@extends('layouts.app')

@section('title', 'Laporan Kerusakan')
@section('subtitle', 'Tindak lanjuti laporan kondisi barang dari pengguna dan halaman publik')

@section('content')
    <div class="row g-3 mb-3">
        <div class="col-6 col-lg-3">
            <div class="stat-card py-3 d-flex align-items-center gap-2">
                <span class="stat-icon bg-soft-blue mb-0" style="width:40px;height:40px;font-size:1rem"><i class="bi bi-inbox"></i></span>
                <div><div class="stat-value" style="font-size:1.15rem">{{ $ringkasan['total'] }}</div><div class="stat-label">Total Laporan</div></div>
            </div>
        </div>
        <div class="col-6 col-lg-3">
            <div class="stat-card py-3 d-flex align-items-center gap-2">
                <span class="stat-icon bg-soft-cyan mb-0" style="width:40px;height:40px;font-size:1rem"><i class="bi bi-bell"></i></span>
                <div><div class="stat-value" style="font-size:1.15rem">{{ $ringkasan['baru'] }}</div><div class="stat-label">Baru</div></div>
            </div>
        </div>
        <div class="col-6 col-lg-3">
            <div class="stat-card py-3 d-flex align-items-center gap-2">
                <span class="stat-icon bg-soft-amber mb-0" style="width:40px;height:40px;font-size:1rem"><i class="bi bi-hourglass-split"></i></span>
                <div><div class="stat-value" style="font-size:1.15rem">{{ $ringkasan['diproses'] }}</div><div class="stat-label">Diproses</div></div>
            </div>
        </div>
        <div class="col-6 col-lg-3">
            <div class="stat-card py-3 d-flex align-items-center gap-2">
                <span class="stat-icon bg-soft-green mb-0" style="width:40px;height:40px;font-size:1rem"><i class="bi bi-check2-circle"></i></span>
                <div><div class="stat-value" style="font-size:1.15rem">{{ $ringkasan['selesai'] }}</div><div class="stat-label">Selesai</div></div>
            </div>
        </div>
    </div>

    <div class="card-soft mb-3">
        <div class="card-body py-3">
            <form method="GET" action="{{ route('admin.laporan-kerusakan.index') }}" class="row g-2 align-items-end">
                <div class="col-12 col-md-5">
                    <label class="form-label mb-1">Cari laporan</label>
                    <div class="input-group">
                        <span class="input-group-text"><i class="bi bi-search"></i></span>
                        <input type="search" name="q" value="{{ request('q') }}" class="form-control" placeholder="Pelapor, barang, atau deskripsi...">
                    </div>
                </div>
                <div class="col-6 col-md-3">
                    <label class="form-label mb-1">Status</label>
                    <select name="status" class="form-select">
                        <option value="">Semua</option>
                        @foreach (\App\Models\DamageReport::STATUS as $key => $label)
                            <option value="{{ $key }}" @selected(request('status') === $key)>{{ $label }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-6 col-md-4 d-flex gap-2">
                    <button class="btn btn-brand flex-grow-1" type="submit"><i class="bi bi-funnel me-1"></i> Filter</button>
                    @if (request()->hasAny(['q', 'status']))
                        <a href="{{ route('admin.laporan-kerusakan.index') }}" class="btn btn-ghost"><i class="bi bi-arrow-counterclockwise"></i></a>
                    @endif
                </div>
            </form>
        </div>
    </div>

    <div class="card-soft">
        @if ($reports->isEmpty())
            <div class="empty-state">
                <div class="icon"><i class="bi bi-inbox"></i></div>
                <div class="fw-bold" style="font-size:.92rem">Belum ada laporan</div>
                <div class="text-muted" style="font-size:.8rem">Laporan dari halaman QR publik atau pengguna akan tampil di sini.</div>
            </div>
        @else
            <div class="table-responsive">
                <table class="table table-clean align-middle">
                    <thead>
                        <tr>
                            <th style="width:110px">Tanggal</th>
                            <th>Barang</th>
                            <th>Pelapor &amp; Laporan</th>
                            <th>Status</th>
                            <th style="min-width:260px">Tindak Lanjut</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($reports as $report)
                            <tr>
                                <td class="cell-sub">{{ tanggal_id($report->created_at, 'd M Y H:i') }}</td>
                                <td>
                                    @if ($report->item && ! $report->item->trashed())
                                        <a href="{{ route('admin.barang.show', $report->item) }}" class="cell-title d-block text-reset">
                                            {{ \Illuminate\Support\Str::limit($report->namaBarang(), 38) }}
                                        </a>
                                    @else
                                        <div class="cell-title">{{ \Illuminate\Support\Str::limit($report->namaBarang(), 38) }}</div>
                                        <div class="cell-sub mt-1 text-danger" style="font-size:.75rem">
                                            {{ $report->item ? 'Barang ada di sampah' : 'Barang sudah dihapus' }}
                                        </div>
                                    @endif
                                    <div class="cell-sub mt-1"><span class="code-chip">{{ $report->kodeBarang() }}</span></div>
                                    <div class="cell-sub mt-1">{{ $report->item?->location?->nama }}</div>
                                </td>
                                <td>
                                    <div class="fw-semibold" style="font-size:.82rem">{{ $report->nama_pelapor }}</div>
                                    @if ($report->kontak)
                                        <div class="cell-sub" style="font-size:.75rem"><i class="bi bi-telephone me-1"></i>{{ $report->kontak }}</div>
                                    @endif
                                    <div class="cell-sub mt-1" style="font-size:.76rem">{{ $report->deskripsi }}</div>
                                    @if ($report->catatan_admin)
                                        <div class="mt-1 p-2" style="background:#f6f9fe;border-radius:8px;font-size:.75rem">
                                            <strong>Catatan admin:</strong> {{ $report->catatan_admin }}
                                        </div>
                                    @endif
                                </td>
                                <td>
                                    <span class="badge-soft {{ $report->statusBadge() }}">{{ $report->statusLabel() }}</span>
                                    @if ($report->resolved_at)
                                        <div class="cell-sub mt-1" style="font-size:.75rem">
                                            {{ $report->resolver?->name }} · {{ tanggal_id($report->resolved_at, 'd M Y') }}
                                        </div>
                                    @endif
                                </td>
                                <td>
                                    <form method="POST" action="{{ route('admin.laporan-kerusakan.update', $report) }}" class="d-grid gap-1">
                                        @csrf
                                        @method('PUT')
                                        <div class="d-flex gap-1">
                                            <select name="status" class="form-select form-select-sm">
                                                @foreach (\App\Models\DamageReport::STATUS as $key => $label)
                                                    <option value="{{ $key }}" @selected($report->status === $key)>{{ $label }}</option>
                                                @endforeach
                                            </select>
                                            <button type="submit" class="btn btn-soft btn-sm">Simpan</button>
                                        </div>
                                        <input type="text" name="catatan_admin" value="{{ $report->catatan_admin }}" class="form-control form-control-sm" placeholder="Catatan tindak lanjut">
                                    </form>
                                    <div class="d-flex gap-2 mt-1">
                                        @if ($report->item && ! $report->item->trashed())
                                            <a href="{{ route('admin.riwayat.create', ['item_id' => $report->item_id]) }}" class="btn btn-link p-0 text-decoration-none" style="font-size:.75rem">
                                                <i class="bi bi-tools"></i> Catat perbaikan
                                            </a>
                                        @endif
                                        <form method="POST" action="{{ route('admin.laporan-kerusakan.destroy', $report) }}">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-link p-0 text-danger text-decoration-none" style="font-size:.75rem" data-confirm="Hapus laporan ini?">
                                                <i class="bi bi-trash3"></i> Hapus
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
                <div class="text-muted" style="font-size:.76rem">{{ $reports->total() }} laporan</div>
                {{ $reports->links() }}
            </div>
        @endif
    </div>
@endsection
