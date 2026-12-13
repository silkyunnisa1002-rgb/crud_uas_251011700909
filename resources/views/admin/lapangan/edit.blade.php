@extends('layouts.admin')

@section('title', 'Edit Lapangan')
@section('subtitle', 'Perbarui data '.$lapangan->nama_lapangan)

@section('actions')
    <a href="{{ route('admin.lapangan.index') }}" class="btn btn-ghost">
        <i class="bi bi-arrow-left me-1"></i> Kembali
    </a>
@endsection

@section('content')
    <form method="POST" action="{{ route('admin.lapangan.update', $lapangan) }}" enctype="multipart/form-data" novalidate>
        @csrf
        @method('PUT')
        @include('admin.lapangan._form', ['tombol' => 'Simpan Perubahan'])
    </form>
@endsection
