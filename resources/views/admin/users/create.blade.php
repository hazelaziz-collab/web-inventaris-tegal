@extends('layouts.app')

@section('title', 'Tambah Akun')
@section('subtitle', 'Buat akun administrator atau pengguna baru')

@section('content')
    <div class="mb-3">
        <a href="{{ route('admin.pengguna.index') }}" class="btn btn-ghost btn-sm">
            <i class="bi bi-arrow-left me-1"></i> Kembali
        </a>
    </div>

    @include('admin.users._form')
@endsection
