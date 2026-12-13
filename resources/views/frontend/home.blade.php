@extends('layouts.frontend')

@section('content')
    {{-- ================= HERO ================= --}}
    <section class="hero">
        <div class="container">
            <div class="row">
                <div class="col-lg-8 col-xl-7">
                    <span class="eyebrow"><i class="bi bi-trophy-fill"></i> Info &amp; sewa lapangan olahraga</span>

                    <h1 class="hero-title">Temukan <span>lapangan</span> terbaik untuk timmu.</h1>

                    <p class="hero-lead">
                        Dari sepak bola sampai badminton, semua data lapangan lengkap dengan lokasi,
                        kondisi, jam operasional, dan harga sewa dalam satu tempat.
                    </p>

                    <div class="d-flex flex-wrap gap-3 mt-4">
                        <a href="{{ route('lapangan.index') }}" class="btn btn-maroon btn-lg">
                            <i class="bi bi-search me-2"></i>Cari Lapangan
                        </a>
                        <a href="{{ route('tentang') }}" class="btn btn-ghost btn-lg">Tentang Kami</a>
                    </div>

                    <div class="hero-stats">
                        <div class="hero-stat">
                            <strong>{{ $statistik['total'] }}</strong>
                            <span>Lapangan</span>
                        </div>
                        <div class="hero-stat">
                            <strong>{{ $statistik['jenis'] }}</strong>
                            <span>Cabang olahraga</span>
                        </div>
                        <div class="hero-stat">
                            <strong>{{ $statistik['baik'] }}</strong>
                            <span>Kondisi baik</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- ================= KATEGORI ================= --}}
    <section class="section pt-0">
        <div class="container">
            <div class="section-head reveal">
                <span class="section-kicker">Cabang olahraga</span>
                <h2 class="section-title">Pilih olahragamu</h2>
                <p class="section-sub">Klik salah satu cabang untuk langsung melihat lapangan yang tersedia.</p>
            </div>

            <div class="kategori-grid">
                @foreach ($jumlahPerJenis as $jenis => $total)
                    <a class="kategori-tile reveal" href="{{ route('lapangan.index', ['jenis' => $jenis]) }}">
                        <span class="kategori-icon">{{ \App\Models\Lapangan::ikonUntuk($jenis) }}</span>
                        <span class="kategori-name">{{ $jenis }}</span>
                        <span class="kategori-count">{{ $total }} lapangan</span>
                    </a>
                @endforeach
            </div>
        </div>
    </section>

    {{-- ================= LAPANGAN UNGGULAN ================= --}}
    <section class="section section-alt">
        <div class="container">
            <div class="section-head d-flex flex-wrap justify-content-between align-items-end gap-3 reveal">
                <div>
                    <span class="section-kicker">Pilihan utama</span>
                    <h2 class="section-title">Lapangan unggulan</h2>
                    <p class="section-sub mb-0">Lapangan dengan kondisi terbaik yang siap dipakai kapan saja.</p>
                </div>
                <a href="{{ route('lapangan.index') }}" class="btn btn-ghost">
                    Lihat semua <i class="bi bi-arrow-right ms-1"></i>
                </a>
            </div>

            <div class="row g-4">
                @forelse ($unggulan as $item)
                    <div class="col-md-6 col-lg-4 reveal">
                        @include('partials.lapangan-card', ['item' => $item])
                    </div>
                @empty
                    <div class="col-12">
                        <div class="empty-state">
                            <span class="emoji">🏟️</span>
                            <p class="mb-0 text-muted">Data lapangan belum tersedia.</p>
                        </div>
                    </div>
                @endforelse
            </div>
        </div>
    </section>

    {{-- ================= KEUNGGULAN ================= --}}
    <section class="section">
        <div class="container">
            <div class="section-head text-center mx-auto reveal">
                <span class="section-kicker">Kenapa Arena Maroon</span>
                <h2 class="section-title">Semua yang kamu butuhkan</h2>
            </div>

            <div class="row g-4">
                <div class="col-md-4 reveal">
                    <div class="feature">
                        <div class="feature-icon"><i class="bi bi-clipboard2-data"></i></div>
                        <h3>Data lengkap</h3>
                        <p>Setiap lapangan dilengkapi lokasi, jenis, kondisi, fasilitas, dan harga sewa per jam.</p>
                    </div>
                </div>
                <div class="col-md-4 reveal">
                    <div class="feature">
                        <div class="feature-icon"><i class="bi bi-shield-check"></i></div>
                        <h3>Kondisi terpantau</h3>
                        <p>Status kondisi lapangan selalu diperbarui admin sehingga kamu tidak salah pilih.</p>
                    </div>
                </div>
                <div class="col-md-4 reveal">
                    <div class="feature">
                        <div class="feature-icon"><i class="bi bi-funnel"></i></div>
                        <h3>Cari &amp; filter cepat</h3>
                        <p>Saring berdasarkan nama, jenis olahraga, atau kondisi dan temukan lapangan dalam hitungan detik.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- ================= AJAKAN ================= --}}
    <section class="section pt-0">
        <div class="container">
            <div class="cta-band reveal">
                <div class="row align-items-center g-4">
                    <div class="col-lg-8">
                        <h2>Siap main hari ini?</h2>
                        <p>Jelajahi seluruh daftar lapangan, bandingkan harga, lalu hubungi pengelola untuk reservasi.</p>
                    </div>
                    <div class="col-lg-4 text-lg-end">
                        <a href="{{ route('lapangan.index') }}" class="btn btn-light-maroon btn-lg">
                            Jelajahi lapangan
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection
