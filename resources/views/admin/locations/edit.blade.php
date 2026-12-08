@extends('layouts.app')

@section('title', 'Edit Lokasi')
@section('subtitle', $location->nama)

@section('content')
    <div class="mb-3">
        <a href="{{ route('admin.lokasi.index') }}" class="btn btn-ghost btn-sm">
            <i class="bi bi-arrow-left me-1"></i> Kembali
        </a>
    </div>

    @include('admin.locations._form', ['location' => $location])
@endsection
