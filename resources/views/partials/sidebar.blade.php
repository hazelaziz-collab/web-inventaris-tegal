@php
    $currentUser = auth()->user();
    $isAdminShell = $currentUser?->isAdmin();
    $jumlahBarang = \App\Models\Item::count();
    $jumlahSampah = $isAdminShell ? \App\Models\Item::onlyTrashed()->count() : 0;
@endphp
<aside class="sidebar" id="appSidebar">
    <a href="{{ $isAdminShell ? route('admin.dashboard') : route('dashboard') }}" class="sidebar-brand">
        <span class="brand-logo"><i class="bi bi-box-seam-fill"></i></span>
        <span>
            <span class="brand-title d-block">Web Inventaris</span>
            <span class="brand-sub">Kota Tegal</span>
        </span>
    </a>

    <nav class="sidebar-nav">
        <div class="nav-section">Utama</div>
        <a class="nav-link {{ menu_aktif(['dashboard', 'admin.dashboard']) }}" href="{{ $isAdminShell ? route('admin.dashboard') : route('dashboard') }}">
            <i class="bi bi-grid-1x2-fill"></i> Dashboard
        </a>

        @if ($isAdminShell)
            <div class="nav-section">Manajemen Inventaris</div>
            <a class="nav-link {{ menu_aktif(['admin.barang.index', 'admin.barang.create', 'admin.barang.show', 'admin.barang.edit', 'admin.barang.qr']) }}" href="{{ route('admin.barang.index') }}">
                <i class="bi bi-pc-display"></i> Data Barang
                <span class="nav-count">{{ $jumlahBarang }}</span>
            </a>
            <a class="nav-link {{ menu_aktif('admin.pindai.index') }}" href="{{ route('admin.pindai.index') }}">
                <i class="bi bi-qr-code-scan"></i> Scan QR
            </a>
            <a class="nav-link {{ menu_aktif('admin.barang.label') }}" href="{{ route('admin.barang.label') }}">
                <i class="bi bi-printer"></i> Cetak Label QR
            </a>
            <a class="nav-link {{ menu_aktif(['admin.riwayat.index', 'admin.riwayat.create']) }}" href="{{ route('admin.riwayat.index') }}">
                <i class="bi bi-arrow-left-right"></i> Riwayat Transaksi
            </a>
            <a class="nav-link {{ menu_aktif('admin.laporan.*') }}" href="{{ route('admin.laporan.index') }}">
                <i class="bi bi-file-earmark-bar-graph"></i> Laporan
            </a>
            <a class="nav-link {{ menu_aktif('admin.barang.trash') }}" href="{{ route('admin.barang.trash') }}">
                <i class="bi bi-trash3"></i> Sampah
                @if ($jumlahSampah > 0)
                    <span class="nav-count">{{ $jumlahSampah }}</span>
                @endif
            </a>

            <div class="nav-section">Master Data</div>
            <a class="nav-link {{ menu_aktif('admin.kategori.*') }}" href="{{ route('admin.kategori.index') }}">
                <i class="bi bi-tags"></i> Kategori
            </a>
            <a class="nav-link {{ menu_aktif('admin.lokasi.*') }}" href="{{ route('admin.lokasi.index') }}">
                <i class="bi bi-geo-alt"></i> Lokasi
            </a>
            <a class="nav-link {{ menu_aktif('admin.supplier.*') }}" href="{{ route('admin.supplier.index') }}">
                <i class="bi bi-truck"></i> Supplier
            </a>

            <div class="nav-section">Administrasi</div>
            <a class="nav-link {{ menu_aktif('admin.pengguna.*') }}" href="{{ route('admin.pengguna.index') }}">
                <i class="bi bi-people"></i> Manajemen Pengguna
            </a>
        @else
            <div class="nav-section">Inventaris</div>
            <a class="nav-link {{ menu_aktif(['items.index', 'items.show']) }}" href="{{ route('items.index') }}">
                <i class="bi bi-pc-display"></i> Daftar Barang
                <span class="nav-count">{{ $jumlahBarang }}</span>
            </a>
        @endif

        <div class="nav-section">Lainnya</div>
        <a class="nav-link" href="{{ route('home') }}" target="_blank" rel="noopener">
            <i class="bi bi-globe2"></i> Lihat Situs Publik
            <i class="bi bi-box-arrow-up-right ms-auto fs-12 opacity-50"></i>
        </a>
        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit" class="nav-link w-100 border-0 bg-transparent text-start">
                <i class="bi bi-box-arrow-right"></i> Keluar
            </button>
        </form>
    </nav>

    <div class="sidebar-footer">
        <div class="sidebar-user">
            <span class="avatar">{{ $currentUser?->initials() }}</span>
            <div class="flex-grow-1" style="min-width:0">
                <div class="name text-truncate">{{ $currentUser?->name }}</div>
                <small class="d-block text-truncate">{{ $currentUser?->isAdmin() ? 'Administrator' : 'Pengguna' }}</small>
            </div>
            <span class="role-chip {{ $currentUser?->isAdmin() ? 'admin' : 'user' }}">{{ $currentUser?->isAdmin() ? 'ADM' : 'USR' }}</span>
        </div>
    </div>
</aside>
