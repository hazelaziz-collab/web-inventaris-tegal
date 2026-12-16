<div class="card-soft mb-3">
    <div class="card-body d-flex flex-wrap align-items-center justify-content-between gap-3">
        <div>
            <div class="card-title"><i class="bi bi-people me-1 text-primary"></i> Manajemen Pengguna</div>
            <div class="profile-section-sub mt-1">Kelola akun administrator dan pengguna pemantau ARTEGA.</div>
        </div>
        <div class="d-flex gap-2">
            <a href="{{ route('admin.pengguna.index') }}" class="btn btn-ghost btn-sm">
                <i class="bi bi-box-arrow-up-right me-1"></i> Halaman Penuh
            </a>
            <a href="{{ route('admin.pengguna.create') }}" class="btn btn-brand btn-sm">
                <i class="bi bi-person-plus me-1"></i> Tambah Akun
            </a>
        </div>
    </div>
</div>

@include('admin.users._summary')

<form method="GET" action="{{ route('profile.edit') }}" class="row g-2 align-items-end mb-3" style="max-width:620px">
    <input type="hidden" name="tab" value="pengguna">
    <div class="col-12 col-sm-6">
        <div class="input-group">
            <span class="input-group-text"><i class="bi bi-search"></i></span>
            <input type="search" name="q" value="{{ request('q') }}" class="form-control" placeholder="Cari nama / NIP / username...">
        </div>
    </div>
    <div class="col-7 col-sm-4">
        <select name="role" class="form-select">
            <option value="">Semua role</option>
            <option value="admin" @selected(request('role') === 'admin')>Administrator</option>
            <option value="user" @selected(request('role') === 'user')>Pengguna</option>
        </select>
    </div>
    <div class="col-5 col-sm-2">
        <button class="btn btn-soft w-100" type="submit" title="Cari"><i class="bi bi-search"></i></button>
    </div>
</form>

@include('admin.users._table')
