@php
    $currentUser = auth()->user();
    $isAdminShell = $currentUser?->isAdmin();
    $jumlahBarang = \App\Models\Item::count();
    $jumlahSampah = $isAdminShell ? \App\Models\Item::onlyTrashed()->count() : 0;
@endphp
<aside class="sidebar" id="appSidebar">
    <a href="{{ $isAdminShell ? route('admin.dashboard') : route('dashboard') }}" class="sidebar-brand" title="ARTEGA — Kelola Aset, Jaga Amanah Bersama">
        <span class="brand-logo"><img src="{{ asset('images/logo-artega.png') }}" alt="Logo ARTEGA"></span>
        <span class="brand-text">
            <span class="brand-title d-block">ARTEGA</span>
            <span class="brand-sub">Kelola Aset, Jaga Amanah Bersama</span>
        </span>
    </a>

    <nav class="sidebar-nav">
        <div class="nav-section">Utama</div>
        <a class="nav-link {{ menu_aktif(['dashboard', 'admin.dashboard']) }}" href="{{ $isAdminShell ? route('admin.dashboard') : route('dashboard') }}" title="Dashboard">
            <i class="bi bi-grid-1x2-fill"></i> <span class="nav-text">Dashboard</span>
        </a>

        @if ($isAdminShell)
            <div class="nav-section">Management</div>
            <a class="nav-link {{ menu_aktif(['admin.barang.index', 'admin.barang.create', 'admin.barang.show', 'admin.barang.edit', 'admin.barang.qr', 'admin.barang.import*']) }}" href="{{ route('admin.barang.index') }}" title="Data Barang">
                <i class="bi bi-pc-display"></i> <span class="nav-text">Data Barang</span>
                <span class="nav-count">{{ $jumlahBarang }}</span>
            </a>
            <a class="nav-link {{ menu_aktif(['admin.riwayat.index', 'admin.riwayat.create']) }}" href="{{ route('admin.riwayat.index') }}" title="Riwayat Transaksi">
                <i class="bi bi-arrow-left-right"></i> <span class="nav-text">Riwayat Transaksi</span>
            </a>
            <a class="nav-link {{ menu_aktif('admin.opname.*') }}" href="{{ route('admin.opname.index') }}" title="Cek Fisik Barang">
                <i class="bi bi-clipboard-check"></i> <span class="nav-text">Cek Fisik Barang</span>
            </a>
            <a class="nav-link {{ menu_aktif('admin.laporan-kerusakan.*') }}" href="{{ route('admin.laporan-kerusakan.index') }}" title="Laporan Kerusakan">
                <i class="bi bi-exclamation-octagon"></i> <span class="nav-text">Laporan Kerusakan</span>
            </a>
            <a class="nav-link {{ menu_aktif('admin.kategori.*') }}" href="{{ route('admin.kategori.index') }}" title="Kategori">
                <i class="bi bi-tags"></i> <span class="nav-text">Kategori</span>
            </a>
            <a class="nav-link {{ menu_aktif('admin.lokasi.*') }}" href="{{ route('admin.lokasi.index') }}" title="Lokasi">
                <i class="bi bi-geo-alt"></i> <span class="nav-text">Lokasi</span>
            </a>
            <a class="nav-link {{ menu_aktif('admin.supplier.*') }}" href="{{ route('admin.supplier.index') }}" title="Supplier">
                <i class="bi bi-truck"></i> <span class="nav-text">Supplier</span>
            </a>
            <a class="nav-link {{ menu_aktif('admin.laporan.*') }}" href="{{ route('admin.laporan.index') }}" title="Laporan">
                <i class="bi bi-file-earmark-bar-graph"></i> <span class="nav-text">Laporan</span>
            </a>
            <a class="nav-link {{ menu_aktif('admin.barang.trash') }}" href="{{ route('admin.barang.trash') }}" title="Sampah">
                <i class="bi bi-trash3"></i> <span class="nav-text">Sampah</span>
                @if ($jumlahSampah > 0)
                    <span class="nav-count">{{ $jumlahSampah }}</span>
                @endif
            </a>

            <div class="nav-section">QR Code</div>
            <a class="nav-link {{ menu_aktif('admin.pindai.index') }}" href="{{ route('admin.pindai.index') }}" title="Scan QR">
                <i class="bi bi-qr-code-scan"></i> <span class="nav-text">Scan QR</span>
            </a>
            <a class="nav-link {{ menu_aktif('admin.barang.label') }}" href="{{ route('admin.barang.label') }}" title="Cetak Label QR">
                <i class="bi bi-printer"></i> <span class="nav-text">Cetak Label QR</span>
            </a>

            <div class="nav-section">Lainnya</div>
            <a class="nav-link {{ menu_aktif(['profile.*', 'admin.pengguna.*']) }}" href="{{ route('profile.edit') }}" title="Profil ARTEGA">
                <i class="bi bi-person-vcard"></i> <span class="nav-text">Profil ARTEGA</span>
            </a>
        @else
            <div class="nav-section">Management</div>
            <a class="nav-link {{ menu_aktif(['items.index', 'items.show']) }}" href="{{ route('items.index') }}" title="Daftar Barang">
                <i class="bi bi-pc-display"></i> <span class="nav-text">Daftar Barang</span>
                <span class="nav-count">{{ $jumlahBarang }}</span>
            </a>

            <div class="nav-section">Lainnya</div>
            <a class="nav-link {{ menu_aktif('profile.*') }}" href="{{ route('profile.edit') }}" title="Profil ARTEGA">
                <i class="bi bi-person-vcard"></i> <span class="nav-text">Profil ARTEGA</span>
            </a>
        @endif

        <a class="nav-link" href="{{ route('home') }}" target="_blank" rel="noopener" title="Lihat Situs Publik">
            <i class="bi bi-globe2"></i> <span class="nav-text">Lihat Situs Publik</span>
            <i class="bi bi-box-arrow-up-right ms-auto fs-12 opacity-50 nav-ext"></i>
        </a>
        <form method="POST" action="{{ route('logout') }}" data-logout>
            @csrf
            <button type="submit" class="nav-link w-100 border-0 bg-transparent text-start" title="Keluar">
                <i class="bi bi-box-arrow-right"></i> <span class="nav-text">Keluar</span>
            </button>
        </form>
    </nav>

    <div class="sidebar-footer">
        <div class="sidebar-user">
            @if ($currentUser?->avatarUrl())
                <img src="{{ $currentUser->avatarUrl() }}" alt="Foto {{ $currentUser->name }}" class="avatar" style="object-fit:cover">
            @else
                <span class="avatar">{{ $currentUser?->initials() }}</span>
            @endif
            <div class="flex-grow-1 sidebar-user-text" style="min-width:0">
                <div class="name text-truncate">{{ $currentUser?->name }}</div>
                <small class="d-block text-truncate">{{ $currentUser?->username }}</small>
            </div>
            <span class="role-chip {{ $currentUser?->isAdmin() ? 'admin' : 'user' }}">{{ $currentUser?->isAdmin() ? 'ADM' : 'USR' }}</span>
        </div>
    </div>
</aside>
