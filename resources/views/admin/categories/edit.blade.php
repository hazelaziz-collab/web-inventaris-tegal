@extends('layouts.app')

@section('title', 'Edit Kategori')
@section('subtitle', $category->nama)

@section('content')
    <div class="mb-3">
        <a href="{{ route('admin.kategori.index') }}" class="btn btn-ghost btn-sm">
            <i class="bi bi-arrow-left me-1"></i> Kembali
        </a>
    </div>

    @include('admin.categories._form', ['category' => $category])
@endsection
