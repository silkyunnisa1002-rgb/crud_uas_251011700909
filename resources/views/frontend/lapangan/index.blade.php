@extends('layouts.frontend')

@section('title', 'Daftar Lapangan')

@section('content')
    <header class="page-hero">
        <div class="container">
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{ route('home') }}">Beranda</a></li>
                    <li class="breadcrumb-item active" aria-current="page">Lapangan</li>
                </ol>
            </nav>
            <h1>Daftar Lapangan</h1>
            <p>Telusuri seluruh lapangan olahraga yang tersedia. Gunakan pencarian dan filter untuk mempersempit pilihan.</p>
        </div>
    </header>

    <section class="section pt-4">
        <div class="container">
            {{-- Form pencarian & filter --}}
            <form class="filter-bar mb-4" method="GET" action="{{ route('lapangan.index') }}">
                <div class="row g-3 align-items-end">
                    <div class="col-lg-5">
                        <label for="q" class="form-label">Cari lapangan</label>
                        <div class="input-group">
                            <span class="input-group-text"><i class="bi bi-search"></i></span>
                            <input type="search" id="q" name="q" class="form-control"
                                   placeholder="Nama atau lokasi lapangan..." value="{{ request('q') }}">
                        </div>
                    </div>

                    <div class="col-6 col-lg-2">
                        <label for="jenis" class="form-label">Jenis</label>
                        <select id="jenis" name="jenis" class="form-select">
                            <option value="">Semua</option>
                            @foreach ($daftarJenis as $jenis)
                                <option value="{{ $jenis }}" @selected(request('jenis') === $jenis)>{{ $jenis }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-6 col-lg-2">
                        <label for="kondisi" class="form-label">Kondisi</label>
                        <select id="kondisi" name="kondisi" class="form-select">
                            <option value="">Semua</option>
                            @foreach ($daftarKondisi as $kondisi)
                                <option value="{{ $kondisi }}" @selected(request('kondisi') === $kondisi)>{{ $kondisi }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-lg-3 d-flex gap-2">
                        <button type="submit" class="btn btn-maroon flex-grow-1">
                            <i class="bi bi-funnel me-1"></i> Terapkan
                        </button>
                        <a href="{{ route('lapangan.index') }}" class="btn btn-ghost" title="Reset filter">
                            <i class="bi bi-arrow-counterclockwise"></i>
                        </a>
                    </div>
                </div>
            </form>

            <p class="result-info mb-4">
                Menampilkan <strong class="text-white">{{ $lapangan->count() }}</strong>
                dari <strong class="text-white">{{ $lapangan->total() }}</strong> lapangan
                @if (request('q') || request('jenis') || request('kondisi'))
                    sesuai filter yang dipilih
                @endif
            </p>

            <div class="row g-4">
                @forelse ($lapangan as $item)
                    <div class="col-md-6 col-lg-4">
                        @include('partials.lapangan-card', ['item' => $item])
                    </div>
                @empty
                    <div class="col-12">
                        <div class="empty-state">
                            <span class="emoji">🔍</span>
                            <h3 class="h4 text-white mb-2">Lapangan tidak ditemukan</h3>
                            <p class="text-muted">Coba ubah kata kunci atau reset filter pencarianmu.</p>
                            <a href="{{ route('lapangan.index') }}" class="btn btn-maroon">Reset pencarian</a>
                        </div>
                    </div>
                @endforelse
            </div>

            @if ($lapangan->hasPages())
                <div class="d-flex justify-content-center mt-5">
                    {{ $lapangan->links() }}
                </div>
            @endif
        </div>
    </section>
@endsection
