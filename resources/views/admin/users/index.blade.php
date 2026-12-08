@extends('layouts.app')

@section('title', 'Manajemen Pengguna')
@section('subtitle', 'Kelola akun administrator dan pengguna pemantau')

@section('content')
    <div class="row g-3 mb-3">
        <div class="col-6 col-lg-3">
            <div class="stat-card py-3 d-flex align-items-center gap-2">
                <span class="stat-icon bg-soft-blue mb-0" style="width:40px;height:40px;font-size:1rem"><i class="bi bi-people"></i></span>
                <div><div class="stat-value" style="font-size:1.15rem">{{ $ringkasan['total'] }}</div><div class="stat-label">Total Akun</div></div>
            </div>
        </div>
        <div class="col-6 col-lg-3">
            <div class="stat-card py-3 d-flex align-items-center gap-2">
                <span class="stat-icon bg-soft-cyan mb-0" style="width:40px;height:40px;font-size:1rem"><i class="bi bi-shield-check"></i></span>
                <div><div class="stat-value" style="font-size:1.15rem">{{ $ringkasan['admin'] }}</div><div class="stat-label">Administrator</div></div>
            </div>
        </div>
        <div class="col-6 col-lg-3">
            <div class="stat-card py-3 d-flex align-items-center gap-2">
                <span class="stat-icon bg-soft-green mb-0" style="width:40px;height:40px;font-size:1rem"><i class="bi bi-person-check"></i></span>
                <div><div class="stat-value" style="font-size:1.15rem">{{ $ringkasan['user'] }}</div><div class="stat-label">Pengguna</div></div>
            </div>
        </div>
        <div class="col-6 col-lg-3">
            <div class="stat-card py-3 d-flex align-items-center gap-2">
                <span class="stat-icon bg-soft-red mb-0" style="width:40px;height:40px;font-size:1rem"><i class="bi bi-person-x"></i></span>
                <div><div class="stat-value" style="font-size:1.15rem">{{ $ringkasan['nonaktif'] }}</div><div class="stat-label">Nonaktif</div></div>
            </div>
        </div>
    </div>

    <div class="d-flex align-items-center justify-content-between flex-wrap gap-2 mb-3">
        <form method="GET" action="{{ route('admin.pengguna.index') }}" class="row g-2 align-items-end" style="max-width:540px;width:100%">
            <div class="col-7">
                <div class="input-group">
                    <span class="input-group-text"><i class="bi bi-search"></i></span>
                    <input type="search" name="q" value="{{ request('q') }}" class="form-control" placeholder="Cari nama / email...">
                </div>
            </div>
            <div class="col-3">
                <select name="role" class="form-select">
                    <option value="">Semua role</option>
                    <option value="admin" @selected(request('role') === 'admin')>Administrator</option>
                    <option value="user" @selected(request('role') === 'user')>Pengguna</option>
                </select>
            </div>
            <div class="col-2">
                <button class="btn btn-soft w-100" type="submit" title="Cari"><i class="bi bi-search"></i></button>
            </div>
        </form>
        <a href="{{ route('admin.pengguna.create') }}" class="btn btn-brand btn-sm">
            <i class="bi bi-person-plus me-1"></i> Tambah Akun
        </a>
    </div>

    <div class="card-soft">
        @if ($users->isEmpty())
            <div class="empty-state">
                <div class="icon"><i class="bi bi-people"></i></div>
                <div class="fw-bold" style="font-size:.92rem">Akun tidak ditemukan</div>
                <div class="text-muted" style="font-size:.8rem">Ubah filter atau tambahkan akun baru.</div>
            </div>
        @else
            <div class="table-responsive">
                <table class="table table-clean align-middle">
                    <thead>
                        <tr>
                            <th>Pengguna</th>
                            <th>Role</th>
                            <th>Jabatan</th>
                            <th>Status</th>
                            <th>Dibuat</th>
                            <th class="text-end" style="width:110px">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($users as $user)
                            <tr>
                                <td>
                                    <div class="d-flex align-items-center gap-2">
                                        <span class="avatar avatar-sm">{{ $user->initials() }}</span>
                                        <div>
                                            <div class="cell-title">
                                                {{ $user->name }}
                                                @if ($user->id === auth()->id())
                                                    <span class="badge-soft primary ms-1" style="font-size:.62rem">Anda</span>
                                                @endif
                                            </div>
                                            <div class="cell-sub">{{ $user->email }}</div>
                                        </div>
                                    </div>
                                </td>
                                <td>
                                    <span class="badge-soft {{ $user->isAdmin() ? 'primary' : 'secondary' }}">
                                        <i class="bi {{ $user->isAdmin() ? 'bi-shield-check' : 'bi-person' }}"></i> {{ $user->roleLabel() }}
                                    </span>
                                </td>
                                <td class="cell-sub">{{ $user->jabatan ?: '-' }}</td>
                                <td>
                                    @if ($user->is_active)
                                        <span class="badge-soft success"><i class="bi bi-check2-circle"></i> Aktif</span>
                                    @else
                                        <span class="badge-soft danger"><i class="bi bi-slash-circle"></i> Nonaktif</span>
                                    @endif
                                </td>
                                <td class="cell-sub">{{ tanggal_id($user->created_at, 'd M Y') }}</td>
                                <td>
                                    <div class="d-flex gap-1 justify-content-end">
                                        <a href="{{ route('admin.pengguna.edit', $user) }}" class="btn-icon" title="Edit"><i class="bi bi-pencil"></i></a>
                                        @if ($user->id !== auth()->id())
                                            <form method="POST" action="{{ route('admin.pengguna.destroy', $user) }}">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn-icon danger" title="Hapus"
                                                        data-confirm="Hapus akun &quot;{{ $user->name }}&quot;? Pengguna akan kehilangan akses.">
                                                    <i class="bi bi-trash3"></i>
                                                </button>
                                            </form>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            <div class="p-3 d-flex justify-content-between align-items-center flex-wrap gap-2 border-top">
                <div class="text-muted" style="font-size:.76rem">{{ $users->total() }} akun</div>
                {{ $users->links() }}
            </div>
        @endif
    </div>
@endsection
