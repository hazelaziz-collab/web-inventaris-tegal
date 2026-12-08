@extends('layouts.app')

@section('title', 'Tambah Barang')
@section('subtitle', 'Catat unit barang baru ke dalam inventaris')

@section('content')
    <div class="d-flex align-items-center justify-content-between flex-wrap gap-2 mb-3">
        <a href="{{ route('admin.barang.index') }}" class="btn btn-ghost btn-sm">
            <i class="bi bi-arrow-left me-1"></i> Kembali
        </a>
        <span class="badge-soft primary"><i class="bi bi-plus-circle"></i> Barang Baru</span>
    </div>

    @include('admin.items._form')
@endsection
