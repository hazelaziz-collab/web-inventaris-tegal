@extends('layouts.app')

@section('title', 'Cek Fisik Barang')
@section('subtitle', $opname->nama.' · '.tanggal_id($opname->tanggal, 'd F Y'))

@section('content')
    <div class="d-flex align-items-center justify-content-between flex-wrap gap-2 mb-3">
        <a href="{{ route('admin.opname.index') }}" class="btn btn-ghost btn-sm">
            <i class="bi bi-arrow-left me-1"></i> Kembali
        </a>

        <div class="d-flex flex-wrap gap-2">
            <span class="badge-soft secondary"><i class="bi bi-clipboard-check"></i> Sesi Opname</span>
            <span class="badge-soft {{ $opname->isSelesai() ? 'success' : 'info' }}">
                <i class="bi {{ $opname->isSelesai() ? 'bi-check2-circle' : 'bi-hourglass-split' }}"></i>
                {{ $opname->statusLabel() }}
            </span>
            @unless ($opname->isSelesai())
                <form method="POST" action="{{ route('admin.opname.finalize', $opname) }}">
                    @csrf
                    <button type="submit" class="btn btn-brand btn-sm" data-confirm="Akhiri kegiatan cek fisik? Barang yang belum diperiksa akan ditandai tidak ditemukan.">
                        <i class="bi bi-flag me-1"></i> Akhiri Cek Fisik
                    </button>
                </form>
            @endunless
        </div>
    </div>

    <div class="row g-3 mb-3">
        <div class="col-6 col-lg-3">
            <div class="stat-card py-3 d-flex align-items-center gap-2">
                <span class="stat-icon bg-soft-blue mb-0" style="width:40px;height:40px;font-size:1rem"><i class="bi bi-box-seam"></i></span>
                <div><div class="stat-value" style="font-size:1.15rem">{{ $ringkasan['total'] }}</div><div class="stat-label">Total Barang</div></div>
            </div>
        </div>
        <div class="col-6 col-lg-3">
            <div class="stat-card py-3 d-flex align-items-center gap-2">
                <span class="stat-icon bg-soft-green mb-0" style="width:40px;height:40px;font-size:1rem"><i class="bi bi-check2-circle"></i></span>
                <div><div class="stat-value" style="font-size:1.15rem">{{ $ringkasan['ditemukan'] }}</div><div class="stat-label">Ditemukan</div></div>
            </div>
        </div>
        <div class="col-6 col-lg-3">
            <div class="stat-card py-3 d-flex align-items-center gap-2">
                <span class="stat-icon bg-soft-red mb-0" style="width:40px;height:40px;font-size:1rem"><i class="bi bi-x-circle"></i></span>
                <div><div class="stat-value" style="font-size:1.15rem">{{ $ringkasan['tidak_ditemukan'] }}</div><div class="stat-label">Tidak Ditemukan</div></div>
            </div>
        </div>
        <div class="col-6 col-lg-3">
            <div class="stat-card py-3 d-flex align-items-center gap-2">
                <span class="stat-icon bg-soft-amber mb-0" style="width:40px;height:40px;font-size:1rem"><i class="bi bi-question-circle"></i></span>
                <div><div class="stat-value" style="font-size:1.15rem">{{ $ringkasan['belum'] }}</div><div class="stat-label">Belum Diperiksa</div></div>
            </div>
        </div>
    </div>

    <div class="row g-3 mb-3">
        <div class="col-lg-7">
            <div class="card-soft h-100">
                <div class="card-header">
                    <div class="card-title"><i class="bi bi-qr-code-scan me-1 text-primary"></i> Pindai Barang</div>
                    <span class="badge-soft secondary">{{ $ringkasan['selisih'] }} selisih</span>
                </div>
                <div class="card-body">
                    @unless ($opname->isSelesai())
                        <div id="qr-reader" class="d-none mb-3"></div>
                        <div class="d-flex flex-wrap gap-2 mb-3">
                            <button type="button" id="btnStartScan" class="btn btn-brand btn-sm">
                                <i class="bi bi-camera-video me-1"></i> Mulai Kamera
                            </button>
                            <button type="button" id="btnStopScan" class="btn btn-ghost btn-sm d-none">
                                <i class="bi bi-stop-circle me-1"></i> Hentikan
                            </button>
                            <span class="align-self-center text-muted" style="font-size:.75rem">
                                <i class="bi bi-info-circle me-1"></i> Kamera butuh HTTPS / localhost, atau gunakan pemindai QR USB.
                            </span>
                        </div>
                    @endunless

                    <form method="POST" action="{{ route('admin.opname.scan', $opname) }}" id="opnameScanForm">
                        @csrf
                        <label class="form-label" for="opnameKode">Kode barang / URL QR</label>
                        <div class="input-group">
                            <span class="input-group-text"><i class="bi bi-upc-scan"></i></span>
                            <input type="text" name="kode" id="opnameKode" class="form-control"
                                   placeholder="Contoh: PC-0001 atau tempel URL /p/..." required
                                   {{ $opname->isSelesai() ? 'disabled' : '' }}>
                            <button type="submit" class="btn btn-brand" {{ $opname->isSelesai() ? 'disabled' : '' }}>
                                <i class="bi bi-check2 me-1"></i> Tandai
                            </button>
                        </div>
                        <div class="form-text">Setiap kode yang dipindai akan ditandai sebagai <strong>Ditemukan</strong>.</div>
                    </form>
                </div>
            </div>
        </div>

        <div class="col-lg-5">
            <div class="card-soft h-100">
                <div class="card-header"><div class="card-title"><i class="bi bi-info-circle me-1 text-primary"></i> Informasi Kegiatan</div></div>
                <div class="card-body" style="font-size:.8rem;line-height:1.8">
                    <div class="d-flex justify-content-between mb-1"><span class="text-muted">Lokasi</span><strong>{{ $opname->location?->fullName() ?? 'Semua lokasi' }}</strong></div>
                    <div class="d-flex justify-content-between mb-1"><span class="text-muted">Dibuat oleh</span><strong>{{ $opname->creator?->name ?? 'Sistem' }}</strong></div>
                    <div class="d-flex justify-content-between mb-1"><span class="text-muted">Tanggal</span><strong>{{ tanggal_id($opname->tanggal, 'd M Y') }}</strong></div>
                    @if ($opname->completed_at)
                        <div class="d-flex justify-content-between mb-1"><span class="text-muted">Diselesaikan</span><strong>{{ tanggal_id($opname->completed_at, 'd M Y H:i') }}</strong></div>
                    @endif
                    @if ($opname->catatan)
                        <div class="divider my-2"></div>
                        <div class="text-muted mb-1" style="font-size:.75rem;font-weight:700;text-transform:uppercase;letter-spacing:.06em">Catatan</div>
                        <div>{{ $opname->catatan }}</div>
                    @endif

                    @php
                        $diperiksa = $ringkasan['total'] - $ringkasan['belum'];
                        $persen = $ringkasan['total'] > 0 ? round(($diperiksa / $ringkasan['total']) * 100) : 0;
                    @endphp
                    <div class="divider my-2"></div>
                    <div class="d-flex justify-content-between mb-1" style="font-size:.75rem">
                        <span>Progres pemeriksaan</span><span class="fw-bold">{{ $persen }}%</span>
                    </div>
                    <div class="progress progress-thin">
                        <div class="progress-bar" style="width: {{ $persen }}%; background: linear-gradient(90deg,#2563eb,#0ea5e9)"></div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="card-soft">
        <div class="card-body py-3">
            <form method="GET" action="{{ route('admin.opname.show', $opname) }}" class="row g-2 align-items-end">
                <div class="col-12 col-md-5">
                    <label class="form-label mb-1">Cari barang</label>
                    <div class="input-group">
                        <span class="input-group-text"><i class="bi bi-search"></i></span>
                        <input type="search" name="q" value="{{ request('q') }}" class="form-control" placeholder="Nama / kode barang...">
                    </div>
                </div>
                <div class="col-6 col-md-3">
                    <label class="form-label mb-1">Status</label>
                    <select name="status" class="form-select">
                        <option value="">Semua</option>
                        @foreach (\App\Models\StockOpname::STATUS_ITEM as $key => $label)
                            <option value="{{ $key }}" @selected(request('status') === $key)>{{ $label }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-6 col-md-4 d-flex gap-2">
                    <button class="btn btn-brand flex-grow-1" type="submit"><i class="bi bi-funnel me-1"></i> Filter</button>
                    @if (request()->hasAny(['q', 'status']))
                        <a href="{{ route('admin.opname.show', $opname) }}" class="btn btn-ghost"><i class="bi bi-arrow-counterclockwise"></i></a>
                    @endif
                </div>
            </form>
        </div>
    </div>

    <div class="card-soft mt-3">
        @if ($items->isEmpty())
            <div class="empty-state">
                <div class="icon"><i class="bi bi-inbox"></i></div>
                <div class="fw-bold" style="font-size:.9rem">Tidak ada barang pada filter ini</div>
                <div class="text-muted" style="font-size:.8rem">Ubah filter atau tambahkan barang ke kegiatan cek fisik.</div>
            </div>
        @else
            <div class="table-responsive">
                <table class="table table-clean align-middle">
                    <thead>
                        <tr>
                            <th>Barang</th>
                            <th>Lokasi</th>
                            <th>Status</th>
                            <th>Diperiksa</th>
                            <th style="min-width:280px">Tindakan</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($items as $baris)
                            <tr>
                                <td>
                                    <div class="cell-title">{{ \Illuminate\Support\Str::limit($baris->namaBarang(), 40) }}</div>
                                    <div class="cell-sub mt-1">
                                        <span class="code-chip">{{ $baris->kodeBarang() }}</span>
                                        @if (! $baris->item)
                                            <span class="text-danger ms-1" style="font-size:.75rem">Barang sudah dihapus</span>
                                        @elseif ($baris->item->trashed())
                                            <span class="text-warning ms-1" style="font-size:.75rem">Barang ada di sampah</span>
                                        @endif
                                    </div>
                                </td>
                                <td class="cell-sub">{{ $baris->item?->location?->nama ?? '-' }}</td>
                                <td>
                                    <span class="badge-soft {{ $baris->statusBadge() }}">{{ $baris->statusLabel() }}</span>
                                    @if ($baris->catatan)
                                        <div class="cell-sub mt-1" style="font-size:.75rem">{{ \Illuminate\Support\Str::limit($baris->catatan, 40) }}</div>
                                    @endif
                                </td>
                                <td class="cell-sub" style="font-size:.75rem">
                                    @if ($baris->checked_at)
                                        {{ $baris->checker?->name ?? 'Sistem' }}<br>{{ tanggal_id($baris->checked_at, 'd M Y H:i') }}
                                    @else
                                        -
                                    @endif
                                </td>
                                <td>
                                    @if ($opname->isSelesai())
                                        <span class="text-muted" style="font-size:.75rem">Kegiatan sudah ditutup</span>
                                    @elseif (! $baris->item || $baris->item->trashed())
                                        <span class="text-muted" style="font-size:.75rem">Barang tidak tersedia</span>
                                    @else
                                        <form method="POST" action="{{ route('admin.opname.item', [$opname, $baris->item_id]) }}" class="d-flex gap-1 align-items-center flex-wrap">
                                            @csrf
                                            <select name="status" class="form-select form-select-sm" style="width:145px">
                                                @foreach (\App\Models\StockOpname::STATUS_ITEM as $key => $label)
                                                    <option value="{{ $key }}" @selected($baris->status === $key)>{{ $label }}</option>
                                                @endforeach
                                            </select>
                                            <input type="text" name="catatan" value="{{ $baris->catatan }}" class="form-control form-control-sm" style="width:120px" placeholder="Catatan">
                                            <button type="submit" class="btn btn-soft btn-sm">Simpan</button>
                                        </form>
                                    @endif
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
@endsection

@push('scripts')
<script src="{{ asset('vendor/html5-qrcode/html5-qrcode.min.js') }}"></script>
<script>
    (function () {
        const startBtn = document.getElementById('btnStartScan');
        const stopBtn = document.getElementById('btnStopScan');
        const reader = document.getElementById('qr-reader');
        const form = document.getElementById('opnameScanForm');
        const input = document.getElementById('opnameKode');

        if (!startBtn || !form) return;

        let scanner = null;

        async function start() {
            if (typeof Html5Qrcode === 'undefined') {
                alert('Pustaka pemindai gagal dimuat. Periksa koneksi internet Anda.');
                return;
            }

            try {
                scanner = new Html5Qrcode('qr-reader');
                reader.classList.remove('d-none');

                await scanner.start(
                    { facingMode: 'environment' },
                    { fps: 10, qrbox: { width: 240, height: 240 }, aspectRatio: 1.0 },
                    (decodedText) => {
                        input.value = decodedText;
                        try { sessionStorage.setItem('artega-opname-scan', '1'); } catch (e) {}
                        scanner.stop().catch(() => {}).finally(() => form.submit());
                    },
                    () => {}
                );

                startBtn.classList.add('d-none');
                stopBtn.classList.remove('d-none');
                try { sessionStorage.setItem('artega-opname-scan', '1'); } catch (e) {}
            } catch (err) {
                reader.classList.add('d-none');
                alert('Tidak dapat mengakses kamera: ' + (err && err.message ? err.message : err) +
                    '. Pastikan izin kamera diberikan dan situs diakses melalui localhost / HTTPS.');
            }
        }

        async function stop() {
            if (scanner) {
                try { await scanner.stop(); } catch (e) {}
                try { await scanner.clear(); } catch (e) {}
                scanner = null;
            }
            reader?.classList.add('d-none');
            startBtn.classList.remove('d-none');
            stopBtn.classList.add('d-none');
            try { sessionStorage.removeItem('artega-opname-scan'); } catch (e) {}
        }

        startBtn.addEventListener('click', start);
        stopBtn?.addEventListener('click', stop);

        // Lanjutkan kamera otomatis setelah halaman dimuat ulang oleh hasil pindai.
        try {
            if (sessionStorage.getItem('artega-opname-scan') === '1') {
                setTimeout(start, 350);
            }
        } catch (e) {}
    })();
</script>
@endpush
