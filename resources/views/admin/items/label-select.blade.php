@extends('layouts.app')

@section('title', 'Cetak Label QR')
@section('subtitle', 'Pilih barang lalu cetak label QR massal')

@section('content')
    <div class="card-soft mb-3">
        <div class="card-body py-3">
            <div class="d-flex align-items-center justify-content-between gap-2 flex-wrap">
                <form method="GET" action="{{ route('admin.barang.label') }}" class="d-flex gap-2" style="max-width:420px;width:100%">
                    <div class="input-group">
                        <span class="input-group-text"><i class="bi bi-search"></i></span>
                        <input type="search" name="q" value="{{ request('q') }}" class="form-control" placeholder="Cari nama / kode barang...">
                    </div>
                    <button class="btn btn-soft" type="submit"><i class="bi bi-search"></i></button>
                </form>
                <div class="text-muted" style="font-size:.78rem">
                    Pilih barang yang akan dicetak, lalu klik <strong>Cetak Label</strong>.
                </div>
            </div>
        </div>
    </div>

    <form method="GET" action="{{ route('admin.barang.label') }}" id="labelForm">
        <div class="card-soft">
            <div class="card-header">
                <div class="d-flex align-items-center gap-2">
                    <div class="form-check m-0">
                        <input class="form-check-input" type="checkbox" id="checkAll" data-check-all="label">
                    </div>
                    <label class="form-check-label fw-bold" for="checkAll" style="font-size:.84rem">Pilih semua</label>
                    <span class="badge-soft secondary ms-2"><span data-selected-label="label">0</span> dipilih</span>
                </div>
                <div class="d-flex gap-2">
                    <button type="submit" class="btn btn-brand btn-sm">
                        <i class="bi bi-printer me-1"></i> Cetak Label
                    </button>
                </div>
            </div>

            @if ($items->isEmpty())
                <div class="empty-state">
                    <div class="icon"><i class="bi bi-qr-code"></i></div>
                    <div class="fw-bold" style="font-size:.92rem">Tidak ada barang</div>
                    <div class="text-muted" style="font-size:.8rem">Coba ubah kata kunci pencarian.</div>
                </div>
            @else
                <div class="table-responsive">
                    <table class="table table-clean align-middle">
                        <thead>
                            <tr>
                                <th style="width:42px"></th>
                                <th>Barang</th>
                                <th>Kategori</th>
                                <th>Lokasi</th>
                                <th class="text-end">Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($items as $item)
                                <tr>
                                    <td>
                                        <input class="form-check-input" type="checkbox" name="ids[]" value="{{ $item->id }}" data-group="label">
                                    </td>
                                    <td>
                                        <div class="cell-title">{{ $item->nama }}</div>
                                        <div class="cell-sub mt-1"><span class="code-chip">{{ $item->kode_barang }}</span></div>
                                    </td>
                                    <td><span class="badge-soft secondary"><i class="bi {{ $item->categoryIcon() }}"></i> {{ $item->category?->nama }}</span></td>
                                    <td class="cell-sub"><i class="bi bi-geo-alt me-1"></i>{{ $item->location?->nama }}</td>
                                    <td class="text-end"><span class="badge-soft {{ $item->statusBadge() }}">{{ $item->statusLabel() }}</span></td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                <div class="p-3 d-flex justify-content-between align-items-center flex-wrap gap-2 border-top">
                    <div class="text-muted" style="font-size:.76rem">{{ $items->firstItem() }}–{{ $items->lastItem() }} dari {{ $items->total() }}</div>
                    {{ $items->links() }}
                </div>
            @endif
        </div>
    </form>
@endsection
