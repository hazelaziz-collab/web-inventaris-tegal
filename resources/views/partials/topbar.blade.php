@php
    $shellUser = auth()->user();
@endphp
<header class="topbar">
    <button type="button" class="btn-icon d-lg-none" data-sidebar-toggle aria-label="Buka menu">
        <i class="bi bi-list"></i>
    </button>
    <button type="button" class="btn-icon d-none d-lg-inline-grid" data-sidebar-collapse aria-label="Perkecil menu" aria-pressed="false" title="Perkecil menu">
        <i class="bi bi-list" data-sidebar-collapse-icon></i>
    </button>

    <div class="me-auto">
        <h1 class="page-title">@yield('title', 'Dashboard')</h1>
        <p class="page-sub d-none d-sm-block">@yield('subtitle', 'Ringkasan inventaris Dinas Kebudayaan dan Pendidikan Kabupaten Tegal')</p>
    </div>

    @if ($shellUser)
        <form action="{{ $shellUser->isAdmin() ? route('admin.barang.index') : route('items.index') }}" method="GET" class="topbar-search d-none d-md-block">
            <i class="bi bi-search"></i>
            <input type="search" name="q" value="{{ request('q') }}" class="form-control" placeholder="Cari barang, kode, atau merk...">
        </form>

        <div class="d-flex align-items-center gap-2">
            <a href="{{ route('about') }}" class="btn btn-soft btn-sm d-inline-flex align-items-center gap-2">
                <i class="bi bi-info-circle"></i> <span class="d-none d-sm-inline">Tentang</span>
            </a>
            <button type="button" class="btn btn-ghost btn-sm theme-toggle d-inline-flex align-items-center gap-2" data-theme-toggle aria-pressed="false" title="Aktifkan mode malam">
                <i class="bi bi-moon-stars" data-theme-icon></i>
                <span class="d-none d-md-inline" data-theme-label>Mode Malam</span>
            </button>

            <div class="dropdown">
                <button class="btn btn-ghost btn-sm d-flex align-items-center gap-2 dropdown-toggle" data-bs-toggle="dropdown" aria-expanded="false">
                    @if ($shellUser->avatarUrl())
                        <img src="{{ $shellUser->avatarUrl() }}" alt="Foto {{ $shellUser->name }}" class="avatar avatar-sm" style="object-fit:cover">
                    @else
                        <span class="avatar avatar-sm">{{ $shellUser->initials() }}</span>
                    @endif
                    <span class="d-none d-md-inline text-start lh-sm">
                        <span class="d-block fw-bold" style="font-size:.8rem">{{ Str::limit($shellUser->name, 18) }}</span>
                        <span class="d-block text-muted" style="font-size:.75rem">{{ $shellUser->roleLabel() }}</span>
                    </span>
                </button>
                <ul class="dropdown-menu dropdown-menu-end" style="min-width: 240px">
                    <li class="px-2 py-2 d-flex align-items-center gap-2">
                        @if ($shellUser->avatarUrl())
                            <img src="{{ $shellUser->avatarUrl() }}" alt="Foto {{ $shellUser->name }}" class="avatar" style="object-fit:cover">
                        @else
                            <span class="avatar">{{ $shellUser->initials() }}</span>
                        @endif
                        <span style="min-width:0">
                            <span class="d-block fw-bold text-truncate" style="font-size:.82rem">{{ $shellUser->name }}</span>
                            <span class="d-block text-muted text-truncate" style="font-size:.75rem">{{ $shellUser->username }}</span>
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
                    <li>
                        <a class="dropdown-item" href="{{ route('profile.edit') }}">
                            <i class="bi bi-person-vcard me-2"></i> Profil ARTEGA
                        </a>
                    </li>
                    <li><hr class="dropdown-divider"></li>
                    <li>
                        <form method="POST" action="{{ route('logout') }}" data-logout>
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
