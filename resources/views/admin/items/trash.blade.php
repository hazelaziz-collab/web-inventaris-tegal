@extends('layouts.app')

@section('title', 'Sampah Barang')
@section('subtitle', 'Barang terhapus yang masih dapat dipulihkan')

@section('content')
    @php
        $modeAktif = $modeHapus || $modePulihkan;
        $modeSekarang = $modeHapus ? 'hapus' : ($modePulihkan ? 'pulihkan' : null);
    @endphp

    <div class="d-flex align-items-center justify-content-between flex-wrap gap-2 mb-3">
        <div class="d-flex gap-2 flex-wrap">
            <a href="{{ route('admin.barang.index') }}" class="btn btn-ghost btn-sm">
                <i class="bi bi-arrow-left me-1"></i> Data barang
            </a>

            @if ($modeHapus)
                <a href="{{ route('admin.barang.trash', request()->except(['mode', 'page'])) }}" class="btn btn-ghost btn-sm">
                    <i class="bi bi-x-lg me-1"></i> Selesai
                </a>
                <button type="submit" form="bulkTrashForm" id="bulkTrashActionBtn" class="btn btn-danger btn-sm" disabled
                        data-confirm-selected="Hapus permanen :jumlah barang terpilih? Tindakan ini tidak dapat dibatalkan."
                        data-confirm-all="Hapus permanen semua :jumlah barang di sampah? Tindakan ini tidak dapat dibatalkan."
                        data-total="{{ $items->total() }}"
                        title="Centang barang yang ingin dihapus permanen">
                    <i class="bi bi-trash3 me-1"></i> Hapus Permanen
                    <span class="badge-soft danger ms-1" id="bulkTrashCount">0</span>
                </button>
            @elseif ($modePulihkan)
                <a href="{{ route('admin.barang.trash', request()->except(['mode', 'page'])) }}" class="btn btn-ghost btn-sm">
                    <i class="bi bi-x-lg me-1"></i> Selesai
                </a>
                <button type="submit" form="bulkTrashForm" id="bulkTrashActionBtn" class="btn btn-brand btn-sm" disabled
                        data-confirm-selected="Pulihkan :jumlah barang terpilih ke daftar inventaris?"
                        data-confirm-all="Pulihkan semua :jumlah barang di sampah ke daftar inventaris?"
                        data-total="{{ $items->total() }}"
                        title="Centang barang yang ingin dipulihkan">
                    <i class="bi bi-arrow-counterclockwise me-1"></i> Pulihkan Terpilih
                    <span class="badge-soft success ms-1" id="bulkTrashCount">0</span>
                </button>
            @else
                <a href="{{ route('admin.barang.trash', array_merge(request()->except(['mode', 'page']), ['mode' => 'pulihkan'])) }}" class="btn btn-ghost btn-sm">
                    <i class="bi bi-arrow-counterclockwise me-1"></i> Pulihkan Barang
                </a>
                <a href="{{ route('admin.barang.trash', array_merge(request()->except(['mode', 'page']), ['mode' => 'hapus'])) }}" class="btn btn-ghost btn-sm text-danger">
                    <i class="bi bi-trash3 me-1"></i> Hapus Barang
                </a>
            @endif
        </div>

        <form method="GET" action="{{ route('admin.barang.trash') }}" class="d-flex gap-2" style="max-width:320px;width:100%">
            @if ($modeSekarang)
                <input type="hidden" name="mode" value="{{ $modeSekarang }}">
            @endif
            <div class="input-group">
                <span class="input-group-text"><i class="bi bi-search"></i></span>
                <input type="search" name="q" value="{{ request('q') }}" class="form-control" placeholder="Cari barang terhapus...">
            </div>
        </form>
    </div>

    @if ($modeHapus)
        <div class="flash-alert danger mb-3">
            <i class="bi bi-exclamation-triangle"></i>
            <div>
                <strong>Mode hapus permanen aktif.</strong> Centang barang yang akan dihapus, lalu klik <strong>Hapus Permanen</strong>.
                Tindakan ini <strong>tidak dapat dibatalkan</strong>.
            </div>
        </div>
    @elseif ($modePulihkan)
        <div class="flash-alert success mb-3">
            <i class="bi bi-arrow-counterclockwise"></i>
            <div>
                <strong>Mode pulihkan aktif.</strong> Centang barang yang akan dipulihkan, lalu klik <strong>Pulihkan Terpilih</strong>.
                Barang akan kembali tampil di daftar inventaris dan halaman publik.
            </div>
        </div>
    @endif

    @if ($modeAktif)
        <form id="bulkTrashForm" method="POST"
              action="{{ $modeHapus ? route('admin.barang.bulk-force-delete') : route('admin.barang.bulk-restore') }}"
              class="d-none">
            @csrf
            @if ($modeHapus)
                @method('DELETE')
            @endif
            <input type="hidden" name="semua" id="bulkTrashAll" value="0">
            <input type="hidden" name="q" value="{{ request('q') }}">
        </form>
    @endif

    <div class="flash-alert info mb-3">
        <i class="bi bi-info-circle"></i>
        <div>Barang di sampah tidak tampil di daftar inventaris, laporan, maupun halaman publik. Barang yang sudah lebih dari {{ \App\Models\Item::TRASH_RETENTION_DAYS }} hari akan <strong>dihapus permanen otomatis</strong>. Pulihkan jika masih dibutuhkan.</div>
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
                            @if ($modeAktif)
                                <th style="width:40px" class="text-center">
                                    <input type="checkbox" class="form-check-input m-0" id="selectAllTrash"
                                           aria-label="Pilih semua barang di halaman ini"
                                           title="Pilih semua barang di halaman ini">
                                </th>
                            @endif
                            <th>Barang</th>
                            <th class="d-none d-md-table-cell">Kategori</th>
                            <th class="d-none d-lg-table-cell">Lokasi</th>
                            <th class="d-none d-md-table-cell">Dihapus</th>
                            <th>Sisa Waktu</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($items as $item)
                            <tr>
                                @if ($modeAktif)
                                    <td class="text-center">
                                        <input type="checkbox" class="form-check-input m-0" form="bulkTrashForm"
                                               name="ids[]" value="{{ $item->id }}" aria-label="Pilih {{ $item->nama }}">
                                    </td>
                                @endif
                                <td>
                                    <div class="cell-title">{{ $item->nama }}</div>
                                    <div class="cell-sub mt-1"><span class="code-chip">{{ $item->kode_barang }}</span></div>
                                    <div class="cell-sub mt-1 d-md-none">
                                        {{ $item->category?->nama ?? '-' }} &middot; {{ $item->location?->nama ?? '-' }}
                                    </div>
                                </td>
                                <td class="cell-sub d-none d-md-table-cell">{{ $item->category?->nama }}</td>
                                <td class="cell-sub d-none d-lg-table-cell">{{ $item->location?->nama }}</td>
                                <td class="cell-sub d-none d-md-table-cell">{{ tanggal_id($item->deleted_at, 'd M Y H:i') }}</td>
                                @php
                                    $sisaHari = max(0, (int) ceil(now()->diffInDays($item->deleted_at->copy()->addDays(\App\Models\Item::TRASH_RETENTION_DAYS), false)));
                                @endphp
                                <td>
                                    <span class="badge-soft {{ $sisaHari <= 2 ? 'danger' : ($sisaHari <= 4 ? 'warning' : 'secondary') }}"
                                          title="Dihapus permanen pada {{ tanggal_id($item->deleted_at->copy()->addDays(\App\Models\Item::TRASH_RETENTION_DAYS), 'd M Y H:i') }}">
                                        {{ $sisaHari > 0 ? $sisaHari.' hari lagi' : 'Hari ini' }}
                                    </span>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <div class="p-3 d-flex justify-content-between align-items-center flex-wrap gap-2 border-top">
                <div class="d-flex align-items-center gap-2 flex-wrap">
                    <div class="text-muted" style="font-size:.76rem">{{ $items->total() }} barang di sampah</div>
                    @if ($modeAktif && $items->total() > $items->count())
                        <button type="button" class="btn btn-link p-0 text-decoration-none" style="font-size:.75rem" id="bulkTrashSelectAllFiltered"
                                data-label-select="Pilih semua {{ number_format($items->total(), 0, ',', '.') }} barang di sampah"
                                data-label-cancel="Batalkan pilihan semua">
                            Pilih semua {{ number_format($items->total(), 0, ',', '.') }} barang di sampah
                        </button>
                    @endif
                </div>
                {{ $items->links() }}
            </div>
        @endif
    </div>
@endsection
