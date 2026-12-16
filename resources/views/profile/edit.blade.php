@extends('layouts.app')

@section('title', 'Profil ARTEGA')
@section('subtitle', 'Identitas, kepegawaian, dan keamanan akun dalam satu tempat')

@section('content')
    @php
        $avatar = $user->avatarUrl();
        $kelengkapan = $user->kelengkapanProfil();

        $tabs = [
            ['id' => 'identitas', 'label' => 'Identitas', 'desc' => 'Data diri & kontak', 'icon' => 'bi-person-vcard'],
            ['id' => 'kepegawaian', 'label' => 'Kepegawaian', 'desc' => 'NIP & unit kerja', 'icon' => 'bi-briefcase'],
            ['id' => 'keamanan', 'label' => 'Keamanan Akun', 'desc' => 'Login & password', 'icon' => 'bi-shield-lock'],
        ];

        if ($user->isAdmin()) {
            $tabs[] = ['id' => 'pengguna', 'label' => 'Manajemen Pengguna', 'desc' => 'Akun & hak akses', 'icon' => 'bi-people'];
        }

        $activeTab = $activeTab ?? 'identitas';

        if ($errors->hasAny(['nip', 'status_pegawai', 'golongan', 'jabatan', 'unit_kerja', 'tmt'])) {
            $activeTab = 'kepegawaian';
        } elseif ($errors->hasAny(['username', 'password', 'current_password'])) {
            $activeTab = 'keamanan';
        } elseif ($errors->any()) {
            $activeTab = 'identitas';
        }
    @endphp

    <div class="profile-hero mb-3">
        <div class="d-flex flex-wrap align-items-center gap-3 position-relative" style="z-index:1">
            <div class="profile-avatar">
                @if ($avatar)
                    <img src="{{ $avatar }}" alt="Foto {{ $user->name }}">
                @else
                    {{ $user->initials() }}
                @endif
            </div>

            <div class="flex-grow-1" style="min-width:240px">
                <div class="d-flex align-items-center gap-2 flex-wrap">
                    <span class="profile-hero-name">{{ $user->name }}</span>
                    <span class="profile-chip">
                        <i class="bi {{ $user->isAdmin() ? 'bi-shield-check' : 'bi-person' }}"></i> {{ $user->roleLabel() }}
                    </span>
                    @if ($user->statusPegawaiLabel())
                        <span class="profile-chip gold"><i class="bi bi-patch-check"></i> {{ $user->statusPegawaiLabel() }}</span>
                    @endif
                    @if ($user->golongan)
                        <span class="profile-chip"><i class="bi bi-award"></i> Gol. {{ $user->golonganLabel() }}</span>
                    @endif
                </div>

                <div class="profile-hero-username mt-1">
                    <i class="bi bi-at"></i>{{ $user->username }}
                </div>

                <div class="profile-meta d-flex flex-wrap gap-3 mt-2">
                    <span><i class="bi bi-card-text me-1"></i>{{ $user->nip ? 'NIP '.$user->nipFormatted() : 'NIP belum diisi' }}</span>
                    <span><i class="bi bi-briefcase me-1"></i>{{ $user->jabatan ?: 'Jabatan belum diisi' }}</span>
                    @if ($user->unit_kerja)
                        <span><i class="bi bi-building me-1"></i>{{ $user->unit_kerja }}</span>
                    @endif
                </div>
            </div>

            <div class="profile-score">
                <div class="d-flex justify-content-between align-items-end gap-3">
                    <div>
                        <div class="profile-score-label">Kelengkapan Profil</div>
                        <div class="profile-score-value">{{ $kelengkapan }}%</div>
                    </div>
                    <i class="bi bi-patch-check-fill" style="font-size:1.45rem;color:#5eead4"></i>
                </div>
                <div class="progress progress-thin mt-2">
                    <div class="progress-bar" role="progressbar" style="width: {{ $kelengkapan }}%"
                         aria-valuenow="{{ $kelengkapan }}" aria-valuemin="0" aria-valuemax="100"></div>
                </div>
                <div class="profile-score-hint mt-2">
                    {{ $kelengkapan >= 100 ? 'Profil sudah lengkap dan siap diaudit.' : 'Lengkapi data agar profil siap untuk audit aset.' }}
                </div>
            </div>
        </div>
    </div>

    <ul class="nav profile-tabs" id="profilTabs" role="tablist">
        @foreach ($tabs as $tab)
            <li class="nav-item" role="presentation">
                <a class="nav-link {{ $activeTab === $tab['id'] ? 'active' : '' }}"
                   id="tab-{{ $tab['id'] }}-link"
                   data-bs-toggle="tab" data-bs-target="#{{ $tab['id'] }}" data-profile-tab="{{ $tab['id'] }}"
                   href="#{{ $tab['id'] }}" role="tab" aria-controls="{{ $tab['id'] }}"
                   aria-selected="{{ $activeTab === $tab['id'] ? 'true' : 'false' }}">
                    <i class="bi {{ $tab['icon'] }}"></i>
                    <span>
                        <span class="tab-title">{{ $tab['label'] }}</span>
                        <span class="tab-desc">{{ $tab['desc'] }}</span>
                    </span>
                </a>
            </li>
        @endforeach
    </ul>

    <form id="profilForm" method="POST" action="{{ route('profile.update') }}" enctype="multipart/form-data">
        @csrf
        @method('PUT')
        <input type="hidden" name="tab" id="profilActiveTab" value="{{ $activeTab }}">

        <div class="tab-content" id="profilTabContent">
            <div class="tab-pane fade {{ $activeTab === 'identitas' ? 'show active' : '' }}" id="identitas" role="tabpanel" aria-labelledby="tab-identitas-link">
                @include('profile._identitas')
            </div>

            <div class="tab-pane fade {{ $activeTab === 'kepegawaian' ? 'show active' : '' }}" id="kepegawaian" role="tabpanel" aria-labelledby="tab-kepegawaian-link">
                @include('profile._kepegawaian')
            </div>

            <div class="tab-pane fade {{ $activeTab === 'keamanan' ? 'show active' : '' }}" id="keamanan" role="tabpanel" aria-labelledby="tab-keamanan-link">
                @include('profile._keamanan')
            </div>
        </div>
    </form>

    @if ($user->isAdmin())
        {{-- Pane admin dipisah agar tidak ada form bersarang di dalam form profil. --}}
        <div class="tab-content" id="profilTabContentAdmin">
            <div class="tab-pane fade {{ $activeTab === 'pengguna' ? 'show active' : '' }}" id="pengguna" role="tabpanel" aria-labelledby="tab-pengguna-link">
                @include('profile._pengguna')
            </div>
        </div>
    @endif

    <div class="profile-savebar {{ $activeTab === 'pengguna' ? 'd-none' : '' }}" id="profilSavebar">
        <div class="hint">
            <i class="bi bi-info-circle me-1"></i>
            Perubahan pada tab Identitas, Kepegawaian, dan Keamanan disimpan sekaligus.
        </div>
        <div class="d-flex gap-2">
            <a href="{{ $user->isAdmin() ? route('admin.dashboard') : route('dashboard') }}" class="btn btn-ghost">Batal</a>
            <button type="submit" form="profilForm" class="btn btn-brand">
                <i class="bi bi-check2-circle me-1"></i> Simpan Profil
            </button>
        </div>
    </div>
@endsection
