@extends('layouts.app')

@section('title', 'Manajemen Pengguna')
@section('subtitle', 'Kelola akun administrator dan pengguna pemantau')

@section('content')
    @include('admin.users._summary')

    <div class="d-flex align-items-center justify-content-between flex-wrap gap-2 mb-3">
        <form method="GET" action="{{ route('admin.pengguna.index') }}" class="row g-2 align-items-end" style="max-width:540px;width:100%">
            <div class="col-7">
                <div class="input-group">
                    <span class="input-group-text"><i class="bi bi-search"></i></span>
                    <input type="search" name="q" value="{{ request('q') }}" class="form-control" placeholder="Cari nama / NIP / username...">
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
        <div class="d-flex gap-2">
            <a href="{{ route('profile.edit') }}#pengguna" class="btn btn-ghost btn-sm">
                <i class="bi bi-person-vcard me-1"></i> Profil ARTEGA
            </a>
            <a href="{{ route('admin.pengguna.create') }}" class="btn btn-brand btn-sm">
                <i class="bi bi-person-plus me-1"></i> Tambah Akun
            </a>
        </div>
    </div>

    @include('admin.users._table')

    @if ($terhapus->isNotEmpty())
        <div class="card-soft mt-3">
            <div class="p-3 border-bottom">
                <div class="fw-bold" style="font-size:.92rem"><i class="bi bi-archive me-1 text-primary"></i> Akun dihapus</div>
                <div class="text-muted" style="font-size:.78rem">
                    Akun berikut tidak dapat masuk, tetapi riwayat aktivitasnya tetap tersimpan. Pulihkan bila akun masih dibutuhkan.
                </div>
            </div>
            <div class="table-responsive">
                <table class="table table-clean align-middle mb-0">
                    <thead>
                        <tr>
                            <th>Pengguna</th>
                            <th>Dihapus</th>
                            <th class="text-end" style="width:130px">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($terhapus as $akun)
                            <tr>
                                <td>
                                    <span class="cell-title d-block">{{ $akun->name }}</span>
                                    <div class="cell-sub mt-1">{{ '@'.$akun->username }}</div>
                                </td>
                                <td class="text-muted" style="font-size:.8rem">
                                    {{ $akun->deleted_at?->format('d/m/Y H:i') ?? '-' }}
                                </td>
                                <td class="text-end">
                                    <form method="POST" action="{{ route('admin.pengguna.restore', $akun->id) }}">
                                        @csrf
                                        <button type="submit" class="btn btn-soft btn-sm">
                                            <i class="bi bi-arrow-counterclockwise me-1"></i> Pulihkan
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    @endif
@endsection
