@extends('layouts.app')

@section('title', 'Laporan Inventaris')
@section('subtitle', 'Rekap dan ekspor data barang berdasarkan filter')

@section('content')
    <div class="card-soft mb-3">
        <div class="card-body py-3">
            <form method="GET" action="{{ route('admin.laporan.index') }}" class="row g-2 align-items-end">
                <div class="col-12 col-md-3">
                    <label class="form-label mb-1">Cari</label>
                    <div class="input-group">
                        <span class="input-group-text"><i class="bi bi-search"></i></span>
                        <input type="search" name="q" value="{{ $filters['q'] ?? '' }}" class="form-control" placeholder="Nama / kode barang...">
                    </div>
                </div>
                <div class="col-6 col-md-2">
                    <label class="form-label mb-1">Kategori</label>
                    <select name="category_id" class="form-select">
                        <option value="">Semua</option>
                        @foreach ($categories as $category)
                            <option value="{{ $category->id }}" @selected(($filters['category_id'] ?? null) == $category->id)>{{ $category->nama }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-6 col-md-2">
                    <label class="form-label mb-1">Lokasi</label>
                    <select name="location_id" class="form-select">
                        <option value="">Semua</option>
                        @foreach ($locations as $location)
                            <option value="{{ $location->id }}" @selected(($filters['location_id'] ?? null) == $location->id)>{{ $location->nama }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-6 col-md-2">
                    <label class="form-label mb-1">Kondisi</label>
                    <select name="kondisi" class="form-select">
                        <option value="">Semua</option>
                        @foreach (\App\Models\Item::KONDISI as $key => $label)
                            <option value="{{ $key }}" @selected(($filters['kondisi'] ?? null) === $key)>{{ $label }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-6 col-md-1">
                    <label class="form-label mb-1">Status</label>
                    <select name="status" class="form-select">
                        <option value="">Semua</option>
                        @foreach (\App\Models\Item::STATUS as $key => $label)
                            <option value="{{ $key }}" @selected(($filters['status'] ?? null) === $key)>{{ $label }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-6 col-md-1">
                    <label class="form-label mb-1">Tahun</label>
                    <select name="tahun" class="form-select">
                        <option value="">Semua</option>
                        @foreach ($tahunList as $tahun)
                            <option value="{{ $tahun }}" @selected(($filters['tahun'] ?? null) == $tahun)>{{ $tahun }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-6 col-md-1 d-flex gap-1">
                    <button class="btn btn-brand flex-grow-1" type="submit" title="Terapkan"><i class="bi bi-funnel"></i></button>
                    @if (collect($filters)->filter()->isNotEmpty())
                        <a href="{{ route('admin.laporan.index') }}" class="btn btn-ghost" title="Reset"><i class="bi bi-arrow-counterclockwise"></i></a>
                    @endif
                </div>
            </form>
        </div>
    </div>

    <div class="d-flex align-items-center justify-content-between flex-wrap gap-2 mb-3">
        <div class="text-muted" style="font-size:.79rem">
            Filter aktif:
            @php $aktif = collect($filters)->filter(); @endphp
            @if ($aktif->isEmpty())
                <span class="badge-soft secondary">Semua data</span>
            @else
                <span class="badge-soft primary">{{ $aktif->count() }} filter</span>
            @endif
        </div>
        <div class="d-flex gap-2">
            <a href="{{ route('admin.laporan.export', request()->query()) }}" class="btn btn-ghost btn-sm">
                <i class="bi bi-filetype-csv me-1"></i> Ekspor CSV
            </a>
            <a href="{{ route('admin.laporan.print', request()->query()) }}" target="_blank" class="btn btn-brand btn-sm">
                <i class="bi bi-printer me-1"></i> Cetak Laporan
            </a>
        </div>
    </div>

    <div class="row g-3 mb-3">
        <div class="col-6 col-xl-3">
            <div class="stat-card py-3 d-flex align-items-center gap-2">
                <span class="stat-icon bg-soft-blue mb-0" style="width:40px;height:40px;font-size:1rem"><i class="bi bi-box-seam"></i></span>
                <div><div class="stat-value" style="font-size:1.2rem">{{ number_format($ringkasan['total'], 0, ',', '.') }}</div><div class="stat-label">Unit Barang</div></div>
            </div>
        </div>
        <div class="col-6 col-xl-3">
            <div class="stat-card py-3 d-flex align-items-center gap-2">
                <span class="stat-icon bg-soft-purple mb-0" style="width:40px;height:40px;font-size:1rem"><i class="bi bi-cash-stack"></i></span>
                <div><div class="stat-value" style="font-size:1.2rem">{{ rupiah_short($ringkasan['nilai']) }}</div><div class="stat-label">Total Nilai</div></div>
            </div>
        </div>
        <div class="col-6 col-xl-3">
            <div class="stat-card py-3 d-flex align-items-center gap-2">
                <span class="stat-icon bg-soft-green mb-0" style="width:40px;height:40px;font-size:1rem"><i class="bi bi-patch-check"></i></span>
                <div><div class="stat-value" style="font-size:1.2rem">{{ number_format($ringkasan['baik'], 0, ',', '.') }}</div><div class="stat-label">Kondisi Baik</div></div>
            </div>
        </div>
        <div class="col-6 col-xl-3">
            <div class="stat-card py-3 d-flex align-items-center gap-2">
                <span class="stat-icon bg-soft-amber mb-0" style="width:40px;height:40px;font-size:1rem"><i class="bi bi-tools"></i></span>
                <div><div class="stat-value" style="font-size:1.2rem">{{ number_format($ringkasan['rusak'], 0, ',', '.') }}</div><div class="stat-label">Perlu Perbaikan</div></div>
            </div>
        </div>
    </div>

    <div class="row g-3 mb-3">
        <div class="col-lg-5">
            <div class="card-soft h-100">
                <div class="card-header"><div class="card-title">Rekap per Kondisi</div></div>
                <div class="card-body">
                    @php $totalKondisi = max(1, $perKondisi->sum('total')); @endphp
                    @forelse ($perKondisi as $row)
                        <div class="mb-3">
                            <div class="d-flex justify-content-between mb-1" style="font-size:.79rem">
                                <span class="fw-semibold">{{ \App\Models\Item::KONDISI[$row->kondisi] ?? $row->kondisi }}</span>
                                <span class="text-muted">{{ $row->total }} unit · {{ rupiah($row->nilai) }}</span>
                            </div>
                            <div class="progress progress-thin">
                                <div class="progress-bar" style="width: {{ round(($row->total / $totalKondisi) * 100) }}%;
                                    background: {{ $row->kondisi === 'baik' ? '#10b981' : ($row->kondisi === 'rusak_ringan' ? '#f59e0b' : '#ef4444') }}"></div>
                            </div>
                        </div>
                    @empty
                        <div class="text-muted" style="font-size:.8rem">Belum ada data.</div>
                    @endforelse
                </div>
            </div>
        </div>

        <div class="col-lg-7">
            <div class="card-soft h-100">
                <div class="card-header"><div class="card-title">Rekap per Kategori</div></div>
                <div class="card-body">
                    @php $totalKategori = max(1, $perKategori->sum('total')); @endphp
                    <div class="row g-2">
                        @forelse ($perKategori as $row)
                            <div class="col-sm-6">
                                <div class="d-flex justify-content-between mb-1" style="font-size:.78rem">
                                    <span class="fw-semibold text-truncate">{{ $row->category?->nama ?? 'Tanpa kategori' }}</span>
                                    <span class="text-muted ms-2">{{ $row->total }}</span>
                                </div>
                                <div class="progress progress-thin mb-2">
                                    <div class="progress-bar" style="width: {{ round(($row->total / $totalKategori) * 100) }}%; background: linear-gradient(90deg,#2563eb,#0ea5e9)"></div>
                                </div>
                                <div class="text-muted" style="font-size:.7rem">{{ rupiah($row->nilai) }}</div>
                            </div>
                        @empty
                            <div class="text-muted" style="font-size:.8rem">Belum ada data.</div>
                        @endforelse
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="card-soft">
        <div class="card-header">
            <div class="card-title"><i class="bi bi-table me-1 text-primary"></i> Rincian Barang</div>
            <span class="badge-soft secondary">{{ $items->total() }} baris</span>
        </div>

        @if ($items->isEmpty())
            <div class="empty-state">
                <div class="icon"><i class="bi bi-file-earmark-x"></i></div>
                <div class="fw-bold" style="font-size:.9rem">Tidak ada data pada filter ini</div>
                <div class="text-muted" style="font-size:.8rem">Coba longgarkan filter laporan.</div>
            </div>
        @else
            <div class="table-responsive">
                <table class="table table-clean align-middle">
                    <thead>
                        <tr>
                            <th>Kode</th>
                            <th>Nama Barang</th>
                            <th>Kategori</th>
                            <th>Lokasi</th>
                            <th>Tahun</th>
                            <th class="text-end">Harga</th>
                            <th>Kondisi</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($items as $item)
                            <tr>
                                <td><span class="code-chip">{{ $item->kode_barang }}</span></td>
                                <td class="cell-title">{{ \Illuminate\Support\Str::limit($item->nama, 36) }}</td>
                                <td class="cell-sub">{{ $item->category?->nama }}</td>
                                <td class="cell-sub">{{ $item->location?->nama }}</td>
                                <td class="cell-sub">{{ $item->tahun_pengadaan ?: '-' }}</td>
                                <td class="text-end" style="font-size:.78rem;white-space:nowrap">{{ rupiah($item->harga) }}</td>
                                <td><span class="badge-soft {{ $item->kondisiBadge() }}">{{ $item->kondisiLabel() }}</span></td>
                                <td><span class="badge-soft {{ $item->statusBadge() }}">{{ $item->statusLabel() }}</span></td>
                            </tr>
                        @endforeach
                    </tbody>
                    <tfoot>
                        <tr style="background:#f8fafc">
                            <td colspan="5" class="fw-bold text-end" style="font-size:.8rem">Total nilai (halaman ini)</td>
                            <td class="fw-bold text-end" style="font-size:.8rem;white-space:nowrap">{{ rupiah($items->sum('harga')) }}</td>
                            <td colspan="2"></td>
                        </tr>
                    </tfoot>
                </table>
            </div>
            <div class="p-3 d-flex justify-content-between align-items-center flex-wrap gap-2 border-top">
                <div class="text-muted" style="font-size:.76rem">{{ $items->firstItem() }}–{{ $items->lastItem() }} dari {{ $items->total() }}</div>
                {{ $items->links() }}
            </div>
        @endif
    </div>
@endsection
