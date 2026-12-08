@extends('layouts.app')

@section('title', 'Edit Barang')
@section('subtitle', $item->kode_barang.' · '.$item->nama)

@section('content')
    <div class="d-flex align-items-center justify-content-between flex-wrap gap-2 mb-3">
        <a href="{{ route('admin.barang.show', $item) }}" class="btn btn-ghost btn-sm">
            <i class="bi bi-arrow-left me-1"></i> Kembali ke detail
        </a>
        <span class="code-chip">{{ $item->kode_barang }}</span>
    </div>

    @include('admin.items._form', ['item' => $item])
@endsection
