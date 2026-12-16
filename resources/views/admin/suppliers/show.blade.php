@extends('layouts.app')

@section('title', 'Detail Supplier')
@section('subtitle', $supplier->nama)

@section('content')
    <div class="mb-3">
        <a href="{{ route('admin.supplier.index') }}" class="btn btn-ghost btn-sm">
            <i class="bi bi-arrow-left me-1"></i> Kembali ke daftar supplier
        </a>
    </div>

    <div class="row g-3">
        <div class="col-lg-5">
            <div class="card-soft mb-3">
                <div class="card-header">
                    <div class="card-title"><i class="bi bi-truck me-1 text-primary"></i> Identitas Penyedia</div>
                    <a href="{{ route('admin.supplier.edit', $supplier) }}" class="btn btn-soft btn-sm">
                        <i class="bi bi-pencil me-1"></i> Edit
                    </a>
                </div>
                <div class="card-body">
                    <div class="fw-bold mb-1" style="font-size:1.05rem">{{ $supplier->nama }}</div>
                    <div class="text-muted mb-3" style="font-size:.8rem">
                        {{ $supplier->kontak ? 'Kontak: '.$supplier->kontak : 'Nama kontak belum diisi' }}
                    </div>

                    <div class="info-list">
                        <div class="info-row">
                            <span class="label">Telepon</span>
                            <span class="value">
                                @if ($supplier->telepon)
                                    <a href="{{ $supplier->whatsappUrl() }}" target="_blank" rel="noopener" class="text-decoration-none">
                                        <i class="bi bi-whatsapp text-success me-1"></i>{{ $supplier->telepon }}
                                    </a>
                                @else
                                    -
                                @endif
                            </span>
                        </div>
                        <div class="info-row">
                            <span class="label">Email</span>
                            <span class="value">
                                @if ($supplier->email)
                                    <a href="mailto:{{ $supplier->email }}" class="text-decoration-none">{{ $supplier->email }}</a>
                                @else
                                    -
                                @endif
                            </span>
                        </div>
                        <div class="info-row">
                            <span class="label">Alamat</span>
                            <span class="value">{{ $supplier->alamat ?: '-' }}</span>
                        </div>
                    </div>

                    @if ($supplier->telepon || $supplier->email)
                        <div class="d-flex flex-wrap gap-2 mt-3">
                            @if ($supplier->telepon)
                                <a href="{{ $supplier->whatsappUrl('Selamat pagi, kami dari Dinas Pendidikan dan Kebudayaan Kabupaten Tegal ingin menanyakan kembali data pengadaan barang.') }}"
                                   target="_blank" rel="noopener" class="btn btn-soft btn-sm">
                                    <i class="bi bi-whatsapp me-1"></i> Chat WhatsApp
                                </a>
                            @endif
                            @if ($supplier->email)
                                <a href="mailto:{{ $supplier->email }}" class="btn btn-soft btn-sm">
                                    <i class="bi bi-envelope me-1"></i> Kirim Email
                                </a>
                            @endif
                        </div>
                    @endif
                </div>
            </div>

            <div class="card-soft">
                <div class="card-body">
                    <div class="fw-semibold mb-2" style="font-size:.83rem">Ringkasan Pengadaan</div>
                    <div class="info-list">
                        <div class="info-row"><span class="label">Jumlah barang</span><span class="value">{{ $ringkasan['unit'] }} unit</span></div>
                        <div class="info-row"><span class="label">Total nilai</span><span class="value">{{ rupiah($ringkasan['nilai']) }}</span></div>
                        <div class="info-row"><span class="label">Kategori</span><span class="value">{{ $ringkasan['kategori'] }} kategori</span></div>
                        <div class="info-row"><span class="label">Lokasi</span><span class="value">{{ $ringkasan['lokasi'] }} lokasi</span></div>
                    </div>
                    <a href="{{ route('admin.barang.index', ['supplier_id' => $supplier->id]) }}" class="btn btn-brand btn-sm w-100 mt-3">
                        <i class="bi bi-box-seam me-1"></i> Lihat di Data Barang
                    </a>
                </div>
            </div>
        </div>

        <div class="col-lg-7">
            <div class="card-soft">
                <div class="card-header">
                    <div class="card-title"><i class="bi bi-box-seam me-1 text-primary"></i> Barang dari Supplier Ini</div>
                    <span class="badge-soft secondary">{{ $ringkasan['unit'] }} unit</span>
                </div>

                @if ($items->isEmpty())
                    <div class="empty-state">
                        <div class="icon"><i class="bi bi-box"></i></div>
                        <div class="fw-bold" style="font-size:.92rem">Belum ada barang</div>
                        <div class="text-muted mb-0" style="font-size:.8rem">Barang yang dicatat dengan supplier ini akan tampil di sini.</div>
                    </div>
                @else
                    <div class="table-responsive">
                        <table class="table table-clean align-middle">
                            <thead>
                                <tr>
                                    <th>Barang</th>
                                    <th class="d-none d-md-table-cell">Lokasi</th>
                                    <th class="text-end">Harga</th>
                                    <th class="text-center d-none d-md-table-cell">Kondisi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($items as $item)
                                    <tr>
                                        <td>
                                            <a href="{{ route('admin.barang.show', $item) }}" class="cell-title text-decoration-none">{{ $item->nama }}</a>
                                            <div class="cell-sub mt-1">
                                                <span class="code-chip">{{ $item->kode_barang }}</span>
                                                <span class="ms-1">{{ $item->category?->nama }}</span>
                                            </div>
                                        </td>
                                        <td class="cell-sub d-none d-md-table-cell">{{ $item->location?->nama ?? '-' }}</td>
                                        <td class="text-end fw-semibold" style="font-size:.78rem;white-space:nowrap">{{ rupiah($item->harga) }}</td>
                                        <td class="text-center d-none d-md-table-cell">
                                            <span class="badge-soft {{ $item->kondisiBadge() }}">{{ $item->kondisiLabel() }}</span>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                    <div class="p-3 d-flex justify-content-between align-items-center flex-wrap gap-2 border-top">
                        <div class="text-muted" style="font-size:.76rem">{{ $items->total() }} barang</div>
                        {{ $items->links() }}
                    </div>
                @endif
            </div>
        </div>
    </div>
@endsection
