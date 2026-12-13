@extends('layouts.frontend')

@section('title', $lapangan->nama_lapangan)
@section('description', \Illuminate\Support\Str::limit($lapangan->deskripsi ?? $lapangan->nama_lapangan, 150))

@section('content')
    <header class="page-hero">
        <div class="container">
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{ route('home') }}">Beranda</a></li>
                    <li class="breadcrumb-item"><a href="{{ route('lapangan.index') }}">Lapangan</a></li>
                    <li class="breadcrumb-item active" aria-current="page">{{ $lapangan->nama_lapangan }}</li>
                </ol>
            </nav>
        </div>
    </header>

    <section class="section pt-4">
        <div class="container">
            <div class="row g-4 g-xl-5">
                {{-- Gambar & deskripsi --}}
                <div class="col-lg-7">
                    <div class="detail-image">
                        <img src="{{ $lapangan->gambar_url }}" alt="{{ $lapangan->nama_lapangan }}">
                    </div>

                    <div class="mt-4">
                        <h2 class="h3 text-uppercase text-white mb-3">Tentang lapangan ini</h2>
                        <p class="text-muted">
                            {{ $lapangan->deskripsi ?: 'Belum ada deskripsi untuk lapangan ini.' }}
                        </p>

                        @if (count($lapangan->fasilitas_list))
                            <h3 class="h5 text-uppercase text-white mt-4 mb-3">Fasilitas</h3>
                            <div class="d-flex flex-wrap gap-2">
                                @foreach ($lapangan->fasilitas_list as $fasilitas)
                                    <span class="chip"><i class="bi bi-check2-circle"></i>{{ $fasilitas }}</span>
                                @endforeach
                            </div>
                        @endif
                    </div>
                </div>

                {{-- Panel informasi --}}
                <div class="col-lg-5">
                    <div class="detail-panel">
                        <div class="d-flex flex-wrap gap-2">
                            <span class="badge-jenis">{{ $lapangan->ikon }} {{ $lapangan->jenis }}</span>
                            <span class="kondisi {{ $lapangan->kondisi_class }}">{{ $lapangan->kondisi }}</span>
                        </div>

                        <h1 class="detail-title">{{ $lapangan->nama_lapangan }}</h1>

                        <div class="detail-price">
                            {{ $lapangan->harga_format }}
                            <small class="fs-6 text-muted fw-normal">/ jam</small>
                        </div>

                        <dl class="info-list">
                            <div class="info-row">
                                <dt>ID Lapangan</dt>
                                <dd>{{ $lapangan->kode }}</dd>
                            </div>
                            <div class="info-row">
                                <dt>Jenis</dt>
                                <dd>{{ $lapangan->jenis }}</dd>
                            </div>
                            <div class="info-row">
                                <dt>Lokasi</dt>
                                <dd>{{ $lapangan->lokasi }}</dd>
                            </div>
                            <div class="info-row">
                                <dt>Kondisi</dt>
                                <dd>{{ $lapangan->kondisi }}</dd>
                            </div>
                            <div class="info-row">
                                <dt>Jam operasional</dt>
                                <dd>{{ $lapangan->jam_operasional }}</dd>
                            </div>
                        </dl>

                        <div class="d-grid gap-2">
                            <a href="{{ route('kontak') }}" class="btn btn-maroon btn-lg">
                                <i class="bi bi-telephone-fill me-2"></i>Hubungi untuk reservasi
                            </a>
                            <a href="{{ route('lapangan.index') }}" class="btn btn-ghost">
                                <i class="bi bi-arrow-left me-2"></i>Kembali ke daftar
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    @if ($serupa->isNotEmpty())
        <section class="section section-alt">
            <div class="container">
                <div class="section-head">
                    <span class="section-kicker">Rekomendasi</span>
                    <h2 class="section-title">Lapangan {{ $lapangan->jenis }} lainnya</h2>
                </div>

                <div class="row g-4">
                    @foreach ($serupa as $item)
                        <div class="col-md-6 col-lg-4">
                            @include('partials.lapangan-card', ['item' => $item])
                        </div>
                    @endforeach
                </div>
            </div>
        </section>
    @endif
@endsection
