@php
    $shellUser = auth()->user();
@endphp
<header class="topbar">
    <button type="button" class="btn-icon d-lg-none" data-sidebar-toggle aria-label="Buka menu">
        <i class="bi bi-list"></i>
    </button>

    <div class="me-auto">
        <h1 class="page-title">@yield('title', 'Dashboard')</h1>
        <p class="page-sub d-none d-sm-block">@yield('subtitle', 'Ringkasan inventaris kantor Kota Tegal')</p>
    </div>

    @if ($shellUser)
        <form action="{{ $shellUser->isAdmin() ? route('admin.barang.index') : route('items.index') }}" method="GET" class="topbar-search d-none d-md-block">
            <i class="bi bi-search"></i>
            <input type="search" name="q" value="{{ request('q') }}" class="form-control" placeholder="Cari barang, kode, atau merk...">
        </form>

        <div class="d-flex align-items-center gap-2">
            @if ($shellUser->isAdmin())
                <a href="{{ route('admin.pindai.index') }}" class="btn btn-soft btn-sm d-none d-sm-inline-flex align-items-center gap-2">
                    <i class="bi bi-qr-code-scan"></i> Scan QR
                </a>
                <a href="{{ route('admin.barang.create') }}" class="btn btn-brand btn-sm d-none d-xl-inline-flex align-items-center gap-2">
                    <i class="bi bi-plus-lg"></i> Tambah Barang
                </a>
            @endif

            <div class="dropdown">
                <button class="btn btn-ghost btn-sm d-flex align-items-center gap-2 dropdown-toggle" data-bs-toggle="dropdown" aria-expanded="false">
                    <span class="avatar avatar-sm">{{ $shellUser->initials() }}</span>
                    <span class="d-none d-md-inline text-start lh-sm">
                        <span class="d-block fw-bold" style="font-size:.8rem">{{ Str::limit($shellUser->name, 18) }}</span>
                        <span class="d-block text-muted" style="font-size:.68rem">{{ $shellUser->roleLabel() }}</span>
                    </span>
                </button>
                <ul class="dropdown-menu dropdown-menu-end" style="min-width: 230px">
                    <li class="px-2 py-2 d-flex align-items-center gap-2">
                        <span class="avatar">{{ $shellUser->initials() }}</span>
                        <span>
                            <span class="d-block fw-bold" style="font-size:.82rem">{{ $shellUser->name }}</span>
                            <span class="d-block text-muted" style="font-size:.72rem">{{ $shellUser->email }}</span>
                        </span>
                    </li>
                    <li><hr class="dropdown-divider"></li>
                    <li>
                        <a class="dropdown-item" href="{{ $shellUser->isAdmin() ? route('admin.dashboard') : route('dashboard') }}">
                            <i class="bi bi-speedometer2 me-2"></i> Dashboard
                        </a>
                    </li>
                    <li>
                        <a class="dropdown-item" href="{{ route('home') }}">
                            <i class="bi bi-globe2 me-2"></i> Situs Publik
                        </a>
                    </li>
                    @if ($shellUser->isAdmin())
                        <li>
                            <a class="dropdown-item" href="{{ route('admin.pengguna.edit', $shellUser) }}">
                                <i class="bi bi-person-gear me-2"></i> Pengaturan Akun
                            </a>
                        </li>
                    @endif
                    <li><hr class="dropdown-divider"></li>
                    <li>
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit" class="dropdown-item text-danger">
                                <i class="bi bi-box-arrow-right me-2"></i> Keluar
                            </button>
                        </form>
                    </li>
                </ul>
            </div>
        </div>
    @endif
</header>
