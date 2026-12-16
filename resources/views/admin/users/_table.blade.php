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
                        <th>NIP</th>
                        <th>Role</th>
                        <th>Jabatan</th>
                        <th>Status</th>
                        <th class="text-end" style="width:110px">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($users as $akun)
                        <tr>
                            <td>
                                <div class="d-flex align-items-center gap-2">
                                    @if ($akun->avatarUrl())
                                        <img src="{{ $akun->avatarUrl() }}" alt="Foto {{ $akun->name }}" class="avatar avatar-sm" style="object-fit:cover">
                                    @else
                                        <span class="avatar avatar-sm">{{ $akun->initials() }}</span>
                                    @endif
                                    <div>
                                        <div class="cell-title">
                                            {{ $akun->name }}
                                            @if ($akun->id === auth()->id())
                                                <span class="badge-soft primary ms-1" style="font-size:.75rem">Anda</span>
                                            @endif
                                        </div>
                                        <div class="cell-sub">{{ $akun->username }}</div>
                                    </div>
                                </div>
                            </td>
                            <td class="cell-sub">
                                @if ($akun->nip)
                                    <span class="code-chip">{{ $akun->nipFormatted() }}</span>
                                @else
                                    -
                                @endif
                            </td>
                            <td>
                                <span class="badge-soft {{ $akun->isAdmin() ? 'primary' : 'secondary' }}">
                                    <i class="bi {{ $akun->isAdmin() ? 'bi-shield-check' : 'bi-person' }}"></i> {{ $akun->roleLabel() }}
                                </span>
                            </td>
                            <td class="cell-sub">
                                {{ $akun->jabatan ?: '-' }}
                                @if ($akun->unit_kerja)
                                    <div class="text-muted" style="font-size:.75rem">{{ $akun->unit_kerja }}</div>
                                @endif
                            </td>
                            <td>
                                @if ($akun->is_active)
                                    <span class="badge-soft success"><i class="bi bi-check2-circle"></i> Aktif</span>
                                @else
                                    <span class="badge-soft danger"><i class="bi bi-slash-circle"></i> Nonaktif</span>
                                @endif
                            </td>
                            <td>
                                <div class="d-flex gap-1 justify-content-end">
                                    <a href="{{ route('admin.pengguna.edit', $akun) }}" class="btn-icon" title="Edit"><i class="bi bi-pencil"></i></a>
                                    @if ($akun->id !== auth()->id())
                                        <form method="POST" action="{{ route('admin.pengguna.destroy', $akun) }}">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn-icon danger" title="Hapus"
                                                    data-confirm="Hapus akun &quot;{{ $akun->name }}&quot;? Pengguna akan kehilangan akses.">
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
