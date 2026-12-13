@extends('layouts.admin')

@section('title', 'Tambah Lapangan')
@section('subtitle', 'Isi form berikut untuk menambah data lapangan baru')

@section('actions')
    <a href="{{ route('admin.lapangan.index') }}" class="btn btn-ghost">
        <i class="bi bi-arrow-left me-1"></i> Kembali
    </a>
@endsection

@section('content')
    <form method="POST" action="{{ route('admin.lapangan.store') }}" enctype="multipart/form-data" novalidate>
        @csrf
        @include('admin.lapangan._form', ['tombol' => 'Simpan Data'])
    </form>
@endsection
