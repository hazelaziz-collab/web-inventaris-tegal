@extends('layouts.app')

@section('title', 'Cek Fisik Barang')
@section('subtitle', 'Cocokkan keberadaan barang di lapangan dengan catatan sistem melalui pemindaian QR')

@section('content')
    <div class="d-flex align-items-center justify-content-between flex-wrap gap-2 mb-3">
        <form method="GET" action="{{ route('admin.opname.index') }}" class="d-flex gap-2">
            <select name="status" class="form-select form-select-sm" style="min-width:150px">
                <option value="">Semua status</option>
                @foreach (\App\Models\StockOpname::STATUS as $key => $label)
                    <option value="{{ $key }}" @selected(request('status') === $key)>{{ $label }}</option>
                @endforeach
            </select>
            <button class="btn btn-soft btn-sm" type="submit"><i class="bi bi-funnel me-1"></i> Filter</button>
            @if (request()->filled('status'))
                <a href="{{ route('admin.opname.index') }}" class="btn btn-ghost btn-sm" title="Reset"><i class="bi bi-arrow-counterclockwise"></i></a>
            @endif
        </form>

        <a href="{{ route('admin.opname.create') }}" class="btn btn-brand btn-sm">
            <i class="bi bi-plus-lg me-1"></i> Mulai Cek Fisik
        </a>
    </div>

    <div class="card-soft">
        @if ($opnames->isEmpty())
            <div class="empty-state">
                <div class="icon"><i class="bi bi-clipboard-check"></i></div>
                <div class="fw-bold" style="font-size:.92rem">Belum ada kegiatan cek fisik</div>
                <div class="text-muted mb-3" style="font-size:.8rem">Mulai cek fisik untuk mencocokkan keberadaan barang dengan catatan sistem.</div>
                <a href="{{ route('admin.opname.create') }}" class="btn btn-brand btn-sm"><i class="bi bi-plus-lg me-1"></i> Mulai Cek Fisik</a>
            </div>
        @else
            <div class="table-responsive">
                <table class="table table-clean align-middle">
                    <thead>
                        <tr>
                            <th>Kegiatan</th>
                            <th>Tanggal</th>
                            <th>Lokasi</th>
                            <th style="min-width:170px">Progres</th>
                            <th>Status</th>
                            <th class="text-end" style="width:110px">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($opnames as $opname)
                            <tr>
                                <td>
                                    <a href="{{ route('admin.opname.show', $opname) }}" class="cell-title d-block text-reset">
                                        {{ $opname->nama }}
                                    </a>
                                    <div class="cell-sub mt-1">
                                        {{ $opname->creator?->name ?? 'Sistem' }} · {{ $opname->total_item }} barang
                                    </div>
                                </td>
                                <td class="cell-sub">{{ tanggal_id($opname->tanggal, 'd M Y') }}</td>
                                <td class="cell-sub">{{ $opname->location?->nama ?? 'Semua lokasi' }}</td>
                                <td>
                                    @php
                                        $diperiksa = $opname->total_item - $opname->belum;
                                        $persen = $opname->total_item > 0 ? round(($diperiksa / $opname->total_item) * 100) : 0;
                                    @endphp
                                    <div class="d-flex justify-content-between mb-1" style="font-size:.75rem">
                                        <span>{{ $diperiksa }}/{{ $opname->total_item }} diperiksa</span>
                                        <span>{{ $persen }}%</span>
                                    </div>
                                    <div class="progress progress-thin">
                                        <div class="progress-bar" style="width: {{ $persen }}%; background: linear-gradient(90deg,#2563eb,#0ea5e9)"></div>
                                    </div>
                                    @if ($opname->tidak_ditemukan + $opname->selisih > 0)
                                        <div class="mt-1" style="font-size:.75rem;color:#b91c1c">
                                            {{ $opname->tidak_ditemukan }} tidak ditemukan · {{ $opname->selisih }} selisih
                                        </div>
                                    @endif
                                </td>
                                <td>
                                    <span class="badge-soft {{ $opname->isSelesai() ? 'success' : 'info' }}">
                                        {{ $opname->statusLabel() }}
                                    </span>
                                </td>
                                <td class="text-end">
                                    <div class="d-inline-flex gap-1">
                                        <a href="{{ route('admin.opname.show', $opname) }}" class="btn-icon" title="Buka kegiatan">
                                            <i class="bi bi-chevron-right"></i>
                                        </a>
                                        @unless ($opname->isSelesai())
                                            <form method="POST" action="{{ route('admin.opname.destroy', $opname) }}">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn-icon danger" title="Hapus kegiatan" data-confirm="Hapus kegiatan cek fisik ini?">
                                                    <i class="bi bi-trash3"></i>
                                                </button>
                                            </form>
                                        @endunless
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            <div class="p-3 d-flex justify-content-between align-items-center flex-wrap gap-2 border-top">
                <div class="text-muted" style="font-size:.76rem">{{ $opnames->total() }} kegiatan</div>
                {{ $opnames->links() }}
            </div>
        @endif
    </div>
@endsection
