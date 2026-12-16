@extends('layouts.app')

@section('title', 'Dashboard')
@section('subtitle', $isAdmin ? 'Ringkasan dan kendali inventaris barang kantor' : 'Pantau data inventaris barang kantor')

@section('content')
    {{-- Sambutan --}}
    <div class="hero-gradient p-4 p-lg-4 mb-4">
        <div class="row align-items-center g-3">
            <div class="col-lg-8">
                <div class="d-flex align-items-center gap-3">
                    @if ($user->avatarUrl())
                        <img src="{{ $user->avatarUrl() }}" alt="Foto {{ $user->name }}" class="avatar avatar-lg" style="object-fit:cover">
                    @else
                        <span class="avatar avatar-lg">{{ $user->initials() }}</span>
                    @endif
                    <div>
                        <div class="d-flex align-items-center gap-2 mb-1 flex-wrap">
                            <h4 class="mb-0" style="font-size:1.15rem">Halo, {{ $user->name }} 👋</h4>
                            <span class="badge-soft {{ $isAdmin ? 'primary' : 'secondary' }}">
                                <i class="bi {{ $isAdmin ? 'bi-shield-check' : 'bi-eye' }}"></i>
                                {{ $isAdmin ? 'Administrator' : 'Pengguna' }}
                            </span>
                        </div>
                        <p class="text-muted mb-0" style="font-size:.84rem">
                            Kelola dan pantau data inventaris dengan lebih mudah, terstruktur, dan efisien.
                            Mari wujudkan pengelolaan aset yang optimal melalui satu platform digital.
                        </p>
                    </div>
                </div>
            </div>
            <div class="col-lg-4">
                <div class="d-flex flex-wrap gap-2 justify-content-lg-end">
                    @if ($isAdmin)
                        <a href="{{ route('admin.barang.create') }}" class="btn btn-brand btn-sm">
                            <i class="bi bi-plus-lg me-1"></i> Tambah Barang
                        </a>
                        <a href="{{ route('admin.pindai.index') }}" class="btn btn-soft btn-sm">
                            <i class="bi bi-qr-code-scan me-1"></i> Scan QR
                        </a>
                        <span class="date-chip" title="Tanggal hari ini">
                            <i class="bi bi-calendar3"></i> {{ tanggal_id(now(), 'j F Y') }}
                        </span>
                    @else
                        <a href="{{ route('items.index') }}" class="btn btn-brand btn-sm">
                            <i class="bi bi-pc-display me-1"></i> Daftar Barang
                        </a>
                        <a href="{{ route('home') }}" class="btn btn-ghost btn-sm">
                            <i class="bi bi-globe2 me-1"></i> Situs Publik
                        </a>
                    @endif
                </div>
            </div>
        </div>
    </div>

    {{-- Peringatan peminjaman terlambat --}}
    @if ($ringkasan['terlambat'] > 0)
        <div class="flash-alert warning mb-4">
            <i class="bi bi-exclamation-triangle"></i>
            <div class="flex-grow-1">
                <div class="fw-bold" style="font-size:.84rem">{{ $ringkasan['terlambat'] }} peminjaman melewati jatuh tempo</div>
                <div style="font-size:.78rem">
                    @foreach ($terlambat as $mv)
                        <span class="d-inline-block me-2">{{ $mv->namaBarang() }} ({{ $mv->peminjam ?: 'tanpa nama' }})</span>
                    @endforeach
                </div>
            </div>
            @if ($isAdmin)
                <a href="{{ route('admin.riwayat.index', ['terlambat' => 1]) }}" class="btn btn-ghost btn-sm align-self-center">Lihat</a>
            @endif
        </div>
    @endif

    @if ($isAdmin && $ringkasan['laporan_baru'] > 0)
        <div class="flash-alert info mb-4">
            <i class="bi bi-exclamation-octagon"></i>
            <div class="flex-grow-1">
                <div class="fw-bold" style="font-size:.84rem">{{ $ringkasan['laporan_baru'] }} laporan kerusakan baru</div>
                <div style="font-size:.78rem">Laporan dari pengguna atau halaman QR publik menunggu tindak lanjut.</div>
            </div>
            <a href="{{ route('admin.laporan-kerusakan.index', ['status' => 'baru']) }}" class="btn btn-ghost btn-sm align-self-center">Lihat</a>
        </div>
    @endif

    {{-- Statistik --}}
    <div class="row g-3 mb-4">
        <div class="col-6 col-xl-3">
            <a href="{{ $isAdmin ? route('admin.barang.index') : route('items.index') }}" class="text-reset">
                <div class="stat-card">
                    <div class="d-flex justify-content-between align-items-start">
                        <span class="stat-icon bg-soft-blue"><i class="bi bi-pc-display"></i></span>
                        <span class="badge-soft primary">{{ $ringkasan['kategori'] }} kategori</span>
                    </div>
                    <div class="stat-value">{{ number_format($ringkasan['items'], 0, ',', '.') }}</div>
                    <div class="stat-label">Total Unit Barang</div>
                </div>
            </a>
        </div>

        <div class="col-6 col-xl-3">
            <div class="stat-card">
                <div class="d-flex justify-content-between align-items-start">
                    <span class="stat-icon bg-soft-purple"><i class="bi bi-cash-stack"></i></span>
                    <span class="badge-soft purple">{{ $ringkasan['lokasi'] }} lokasi</span>
                </div>
                <div class="stat-value" style="font-size:1.15rem">{{ rupiah($ringkasan['value']) }}</div>
                <div class="stat-label">Nilai Aset Tercatat</div>
            </div>
        </div>

        <div class="col-6 col-xl-3">
            <div class="stat-card">
                <div class="d-flex justify-content-between align-items-start">
                    <span class="stat-icon bg-soft-green"><i class="bi bi-patch-check"></i></span>
                    <span class="badge-soft success">{{ $ringkasan['items'] > 0 ? round(($ringkasan['baik'] / $ringkasan['items']) * 100) : 0 }}%</span>
                </div>
                <div class="stat-value">{{ number_format($ringkasan['baik'], 0, ',', '.') }}</div>
                <div class="stat-label">Barang Kondisi Baik</div>
            </div>
        </div>

        <div class="col-6 col-xl-3">
            <a href="{{ $isAdmin ? route('admin.laporan.index') : route('items.index', ['kondisi' => 'rusak_ringan']) }}" class="text-reset">
                <div class="stat-card">
                    <div class="d-flex justify-content-between align-items-start">
                        <span class="stat-icon bg-soft-amber"><i class="bi bi-tools"></i></span>
                        <span class="badge-soft warning">{{ $ringkasan['maintenance'] }} perbaikan</span>
                    </div>
                    <div class="stat-value">{{ number_format($ringkasan['perlu_perhatian'], 0, ',', '.') }}</div>
                    <div class="stat-label">Perlu Perhatian</div>
                </div>
            </a>
        </div>
    </div>

    {{-- Grafik --}}
    <div class="row g-3 mb-4">
        <div class="col-lg-7">
            <div class="card-soft h-100">
                <div class="card-header">
                    <div>
                        <div class="card-title">Sebaran Barang per Kategori</div>
                        <div class="text-muted mt-1" style="font-size:.75rem">6 kategori teratas; sisanya digabung sebagai “Lainnya”</div>
                    </div>
                    <span class="badge-soft secondary" title="Jumlah unit pada kategori yang ditampilkan">
                        <i class="bi bi-bar-chart"></i> {{ $perKategori->sum('items_count') }} dari {{ $ringkasan['items'] }} unit
                    </span>
                </div>
                <div class="card-body">
                    @if ($perKategori->isEmpty() || $perKategori->sum('items_count') === 0)
                        <div class="empty-state">
                            <div class="icon"><i class="bi bi-bar-chart"></i></div>
                            <div class="fw-bold" style="font-size:.85rem">Belum ada data untuk ditampilkan</div>
                            <div class="text-muted" style="font-size:.78rem">Tambahkan barang terlebih dahulu.</div>
                        </div>
                    @else
                        <div class="row g-3 align-items-center">
                            <div class="col-md-5">
                                <div class="chart-wrap-sm"><canvas id="chartKategori"></canvas></div>
                            </div>
                            <div class="col-md-7">
                                @php $totalKat = max(1, $ringkasan['items']); @endphp
                                @foreach ($perKategori as $category)
                                    <div class="mb-3">
                                        <div class="d-flex justify-content-between mb-1" style="font-size:.79rem">
                                            <span class="fw-semibold"><i class="bi {{ $category->icon() }} me-1 text-primary"></i>{{ $category->nama }}</span>
                                            <span class="text-muted">{{ $category->items_count }} unit</span>
                                        </div>
                                        <div class="progress progress-thin">
                                            <div class="progress-bar" style="width: {{ round(($category->items_count / $totalKat) * 100) }}%; background: linear-gradient(90deg,#2563eb,#0ea5e9)"></div>
                                        </div>
                                    </div>
                                @endforeach
                                @if ($sisaKategori > 0)
                                    <div class="mb-3">
                                        <div class="d-flex justify-content-between mb-1" style="font-size:.79rem">
                                            <span class="fw-semibold"><i class="bi bi-three-dots me-1 text-muted"></i>Lainnya</span>
                                            <span class="text-muted">{{ $sisaKategori }} unit</span>
                                        </div>
                                        <div class="progress progress-thin">
                                            <div class="progress-bar" style="width: {{ round(($sisaKategori / $totalKat) * 100) }}%; background:#94a3b8"></div>
                                        </div>
                                    </div>
                                @endif
                            </div>
                        </div>
                    @endif
                </div>
            </div>
        </div>

        <div class="col-lg-5">
            <div class="card-soft h-100">
                <div class="card-header">
                    <div>
                        <div class="card-title">Kondisi Barang</div>
                        <div class="text-muted mt-1" style="font-size:.75rem">Kualitas fisik unit inventaris saat ini</div>
                    </div>
                    <span class="badge-soft success">{{ $ringkasan['items'] > 0 ? round(($ringkasan['baik'] / $ringkasan['items']) * 100) : 0 }}% baik</span>
                </div>
                <div class="card-body">
                    <div class="chart-wrap"><canvas id="chartKondisi"></canvas></div>
                </div>
            </div>
        </div>
    </div>

    {{-- Grafik Status Barang --}}
    <div class="card-soft mb-4">
        <div class="card-header">
            <div>
                <div class="card-title"><i class="bi bi-pie-chart me-1 text-primary"></i> Status Barang</div>
                <div class="text-muted mt-1" style="font-size:.75rem">Distribusi unit inventaris berdasarkan status penggunaan saat ini</div>
            </div>
            <span class="badge-soft success">
                <i class="bi bi-check2-circle"></i>
                {{ $ringkasan['items'] > 0 ? round(($ringkasan['aktif'] / $ringkasan['items']) * 100) : 0 }}% aktif digunakan
            </span>
        </div>
        <div class="card-body">
            @if ($ringkasan['items'] === 0)
                <div class="empty-state py-4">
                    <div class="icon"><i class="bi bi-pie-chart"></i></div>
                    <div class="fw-bold" style="font-size:.85rem">Belum ada data status</div>
                    <div class="text-muted" style="font-size:.78rem">Grafik status akan muncul setelah barang ditambahkan.</div>
                </div>
            @else
                @php
                    $totalStatus = max(1, array_sum($chart['status_data']));
                    $statusMeta = [
                        'aktif' => ['icon' => 'bi-check2-circle', 'color' => '#10b981', 'bg' => 'green', 'desc' => 'Siap digunakan'],
                        'dipinjam' => ['icon' => 'bi-box-arrow-right', 'color' => '#2563eb', 'bg' => 'blue', 'desc' => 'Sedang dipinjam'],
                        'maintenance' => ['icon' => 'bi-tools', 'color' => '#f59e0b', 'bg' => 'amber', 'desc' => 'Dalam perbaikan'],
                        'tidak_aktif' => ['icon' => 'bi-slash-circle', 'color' => '#94a3b8', 'bg' => 'slate', 'desc' => 'Tidak digunakan'],
                    ];
                @endphp
                <div class="row g-4 align-items-center">
                    <div class="col-md-4 col-lg-3">
                        <div class="chart-wrap-sm">
                            <canvas id="chartStatus"></canvas>
                            <div class="chart-center">
                                <span class="chart-center-value">{{ number_format($ringkasan['items'], 0, ',', '.') }}</span>
                                <span class="chart-center-label">Total Unit</span>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-8 col-lg-9">
                        <div class="row g-3">
                            @foreach ($chart['status_keys'] as $index => $statusKey)
                                @php
                                    $meta = $statusMeta[$statusKey] ?? ['icon' => 'bi-circle', 'color' => '#94a3b8', 'bg' => 'slate', 'desc' => ''];
                                    $jumlahStatus = $chart['status_data'][$index];
                                    $persenStatus = round($jumlahStatus / $totalStatus * 100);
                                @endphp
                                <div class="col-sm-6 col-xl-3">
                                    <a href="{{ route($isAdmin ? 'admin.barang.index' : 'items.index', ['status' => $statusKey]) }}"
                                       class="status-tile text-reset" aria-label="Lihat barang berstatus {{ $chart['status_labels'][$index] }}">
                                        <div class="d-flex justify-content-between align-items-start">
                                            <span class="stat-icon bg-soft-{{ $meta['bg'] }} mb-0" style="width:38px;height:38px;font-size:.95rem">
                                                <i class="bi {{ $meta['icon'] }}"></i>
                                            </span>
                                            <span class="status-persen">{{ $persenStatus }}%</span>
                                        </div>
                                        <div class="status-count">{{ number_format($jumlahStatus, 0, ',', '.') }}</div>
                                        <div class="status-label">{{ $chart['status_labels'][$index] }}</div>
                                        <div class="text-muted mt-1" style="font-size:.75rem">{{ $meta['desc'] }}</div>
                                        <div class="progress progress-thin mt-2">
                                            <div class="progress-bar" style="width: {{ $persenStatus }}%; background: {{ $meta['color'] }}"></div>
                                        </div>
                                    </a>
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>
            @endif
        </div>
    </div>

    {{-- Barang terbaru & aktivitas --}}
    <div class="row g-3 mb-4">
        <div class="col-xl-7">
            <div class="card-soft h-100">
                <div class="card-header">
                    <div class="card-title"><i class="bi bi-clock-history me-1 text-primary"></i> Barang Terbaru</div>
                    <a href="{{ $isAdmin ? route('admin.barang.index') : route('items.index') }}" class="btn btn-ghost btn-sm">
                        Lihat semua <i class="bi bi-arrow-right ms-1"></i>
                    </a>
                </div>
                <div class="table-responsive">
                    @if ($itemsTerbaru->isEmpty())
                        <div class="empty-state">
                            <div class="icon"><i class="bi bi-box"></i></div>
                            <div class="fw-bold" style="font-size:.85rem">Belum ada barang</div>
                            <div class="text-muted" style="font-size:.78rem">Data barang akan muncul di sini setelah ditambahkan.</div>
                        </div>
                    @else
                        <table class="table table-clean">
                            <tbody>
                                @foreach ($itemsTerbaru as $item)
                                    <tr>
                                        <td style="width:56px">
                                            @if ($item->photoUrl())
                                                <img src="{{ $item->photoUrl() }}" alt="{{ $item->nama }}" class="thumb">
                                            @else
                                                <span class="thumb-icon"><i class="bi {{ $item->categoryIcon() }}"></i></span>
                                            @endif
                                        </td>
                                        <td>
                                            <div class="cell-title">{{ \Illuminate\Support\Str::limit($item->nama, 42) }}</div>
                                            <div class="cell-sub mt-1">
                                                <span class="code-chip">{{ $item->kode_barang }}</span>
                                                <span class="ms-1">{{ $item->category?->nama }}</span>
                                            </div>
                                        </td>
                                        <td class="d-none d-md-table-cell">
                                            <div class="cell-sub"><i class="bi bi-geo-alt me-1"></i>{{ $item->location?->nama }}</div>
                                        </td>
                                        <td class="text-end">
                                            <span class="badge-soft {{ $item->kondisiBadge() }}">{{ $item->kondisiLabel() }}</span>
                                        </td>
                                        <td class="text-end" style="width:46px">
                                            <a href="{{ $isAdmin ? route('admin.barang.show', $item) : route('items.show', $item) }}" class="btn-icon" aria-label="Detail">
                                                <i class="bi bi-chevron-right"></i>
                                            </a>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    @endif
                </div>
            </div>
        </div>

        <div class="col-xl-5">
            <div class="card-soft h-100">
                <div class="card-header">
                    <div class="card-title"><i class="bi bi-activity me-1 text-primary"></i> Aktivitas Terakhir</div>
                    @if ($isAdmin)
                        <a href="{{ route('admin.riwayat.index') }}" class="btn btn-ghost btn-sm">Riwayat</a>
                    @endif
                </div>
                <div class="card-body">
                    @if ($aktivitas->isEmpty())
                        <div class="empty-state py-4">
                            <div class="icon"><i class="bi bi-activity"></i></div>
                            <div class="fw-bold" style="font-size:.85rem">Belum ada aktivitas</div>
                            <div class="text-muted" style="font-size:.78rem">Setiap perubahan inventaris akan tercatat di sini.</div>
                        </div>
                    @else
                        <div class="timeline">
                            @foreach ($aktivitas as $mv)
                                <div class="timeline-item is-{{ $mv->tipeBadge() }}">
                                    <span class="timeline-dot"></span>
                                    <div class="d-flex justify-content-between gap-2">
                                        <span class="fw-bold" style="font-size:.82rem">{{ $mv->tipeLabel() }}</span>
                                        <span class="text-muted" style="font-size:.75rem">{{ $mv->tanggal?->format('d/m/Y') }}</span>
                                    </div>
                                    <div class="text-muted text-truncate" style="font-size:.76rem">{{ $mv->namaBarang() }}</div>
                                    <div class="text-muted" style="font-size:.75rem">
                                        <span class="code-chip" style="font-size:.75rem">{{ $mv->kodeBarang() }}</span>
                                        · {{ $mv->user?->name ?? 'Sistem' }}
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>

    {{-- Perhatian & lokasi --}}
    <div class="row g-3">
        <div class="col-lg-7">
            <div class="card-soft h-100">
                <div class="card-header">
                    <div class="card-title"><i class="bi bi-exclamation-triangle me-1 text-warning"></i> Perlu Perhatian</div>
                    <span class="badge-soft warning">{{ $perhatian->count() }} item</span>
                </div>
                <div class="card-body">
                    @if ($perhatian->isEmpty())
                        <div class="d-flex align-items-center gap-3 p-3 panel-tint">
                            <span class="stat-icon bg-soft-green mb-0"><i class="bi bi-check2-circle"></i></span>
                            <div>
                                <div class="fw-bold" style="font-size:.84rem">Semua barang dalam kondisi baik</div>
                                <div class="text-muted" style="font-size:.76rem">Tidak ada barang rusak atau dalam perbaikan saat ini.</div>
                            </div>
                        </div>
                    @else
                        <div class="d-grid gap-2">
                            @foreach ($perhatian as $item)
                                <div class="d-flex align-items-center gap-2 p-2 panel-soft-sm">
                                    <span class="thumb-icon" style="width:38px;height:38px;font-size:.95rem"><i class="bi {{ $item->categoryIcon() }}"></i></span>
                                    <div class="flex-grow-1 min-w-0">
                                        <div class="fw-semibold text-truncate" style="font-size:.81rem">{{ $item->nama }}</div>
                                        <div class="text-muted" style="font-size:.75rem">{{ $item->kode_barang }} · {{ $item->location?->nama }}</div>
                                    </div>
                                    <span class="badge-soft {{ $item->kondisiBadge() }}">{{ $item->kondisiLabel() }}</span>
                                    <a href="{{ $isAdmin ? route('admin.barang.show', $item) : route('items.show', $item) }}" class="btn-icon" style="width:30px;height:30px">
                                        <i class="bi bi-chevron-right"></i>
                                    </a>
                                </div>
                            @endforeach
                        </div>
                    @endif
                </div>
            </div>
        </div>

        <div class="col-lg-5">
            <div class="card-soft h-100">
                <div class="card-header">
                    <div class="card-title"><i class="bi bi-geo-alt me-1 text-primary"></i> Sebaran Lokasi</div>
                </div>
                <div class="card-body">
                    @if ($perLokasi->isEmpty())
                        <div class="text-muted" style="font-size:.8rem">Belum ada data lokasi.</div>
                    @else
                        @php $totalLok = max(1, $perLokasi->sum('items_count')); @endphp
                        @foreach ($perLokasi as $loc)
                            <div class="mb-3">
                                <div class="d-flex justify-content-between mb-1" style="font-size:.79rem">
                                    <span class="fw-semibold">{{ $loc->nama }}</span>
                                    <span class="text-muted">{{ $loc->items_count }} unit</span>
                                </div>
                                <div class="progress progress-thin">
                                    <div class="progress-bar" style="width: {{ round(($loc->items_count / $totalLok) * 100) }}%; background: linear-gradient(90deg,#14b8a6,#0ea5e9)"></div>
                                </div>
                            </div>
                        @endforeach
                    @endif

                    @unless ($isAdmin)
                        <div class="flash-alert info mt-3 mb-0" style="font-size:.76rem">
                            <i class="bi bi-info-circle"></i>
                            <div>Anda masuk sebagai pengguna. Perubahan data hanya dapat dilakukan administrator.</div>
                        </div>
                    @endunless
                </div>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
<script src="{{ asset('vendor/chartjs/chart.umd.min.js') }}"></script>
<script>
    (function () {
        if (!window.Chart) return;

        Chart.defaults.font.family = "'Plus Jakarta Sans', 'Segoe UI', sans-serif";
        Chart.defaults.font.size = 11;
        const isDark = document.documentElement.getAttribute('data-theme') === 'dark';
        Chart.defaults.color = isDark ? '#93a5be' : '#64748b';

        const kategoriEl = document.getElementById('chartKategori');
        if (kategoriEl) {
            new Chart(kategoriEl, {
                type: 'doughnut',
                data: {
                    labels: @json($chart['kategori_labels']),
                    datasets: [{
                        data: @json($chart['kategori_data']),
                        backgroundColor: ['#2563eb', '#0ea5e9', '#14b8a6', '#8b5cf6', '#f59e0b', '#ef4444'],
                        borderWidth: 0,
                        hoverOffset: 6
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    cutout: '62%',
                    plugins: { legend: { display: false } }
                }
            });
        }

        const kondisiEl = document.getElementById('chartKondisi');
        if (kondisiEl) {
            new Chart(kondisiEl, {
                type: 'bar',
                data: {
                    labels: ['Baik', 'Rusak Ringan', 'Rusak Berat'],
                    datasets: [{
                        label: 'Jumlah unit',
                        data: @json($chart['kondisi_data']),
                        backgroundColor: ['#10b981', '#f59e0b', '#ef4444'],
                        borderRadius: 8,
                        barThickness: 34
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: { legend: { display: false } },
                    scales: {
                        y: { beginAtZero: true, ticks: { precision: 0 }, grid: { color: isDark ? '#243449' : '#eef3f9' }, border: { display: false } },
                        x: { grid: { display: false }, border: { display: false } }
                    }
                }
            });
        }

        const statusEl = document.getElementById('chartStatus');
        if (statusEl) {
            new Chart(statusEl, {
                type: 'doughnut',
                data: {
                    labels: @json($chart['status_labels']),
                    datasets: [{
                        data: @json($chart['status_data']),
                        backgroundColor: ['#10b981', '#2563eb', '#f59e0b', '#94a3b8'],
                        borderWidth: 0,
                        hoverOffset: 8,
                        spacing: 3
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    cutout: '66%',
                    plugins: {
                        legend: { display: false },
                        tooltip: {
                            callbacks: {
                                label: (ctx) => {
                                    const total = ctx.dataset.data.reduce((a, b) => a + b, 0) || 1;
                                    const value = Number(ctx.parsed) || 0;
                                    const persen = Math.round((value / total) * 100);
                                    return ` ${ctx.label}: ${value} unit (${persen}%)`;
                                }
                            }
                        }
                    }
                }
            });
        }
    })();
</script>
@endpush
