@extends('layouts.app')

@section('title', 'Tambah Supplier')
@section('subtitle', 'Buat data vendor penyedia barang')

@section('content')
    <div class="mb-3">
        <a href="{{ route('admin.supplier.index') }}" class="btn btn-ghost btn-sm">
            <i class="bi bi-arrow-left me-1"></i> Kembali
        </a>
    </div>

    @include('admin.suppliers._form')
@endsection
