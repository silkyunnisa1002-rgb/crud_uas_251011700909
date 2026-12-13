@extends('layouts.frontend')

@section('title', 'Tentang Kami')

@section('content')
    <header class="page-hero">
        <div class="container">
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{ route('home') }}">Beranda</a></li>
                    <li class="breadcrumb-item active" aria-current="page">Tentang</li>
                </ol>
            </nav>
            <h1>Tentang Arena Maroon</h1>
            <p>Kami membantu komunitas, kampus, dan sekolah menemukan lapangan olahraga yang tepat dengan informasi yang jujur dan mudah dibaca.</p>
        </div>
    </header>

    <section class="section">
        <div class="container">
            <div class="row g-5 align-items-center">
                <div class="col-lg-6 reveal">
                    <span class="section-kicker">Cerita kami</span>
                    <h2 class="section-title mb-3">Satu tempat untuk semua informasi lapangan</h2>
                    <p class="text-muted">
                        Arena Maroon lahir dari kebiasaan lama: mencari lapangan lewat pesan berantai
                        dan telepon satu per satu. Kami merapikan semuanya menjadi katalog digital
                        yang selalu diperbarui oleh tim admin.
                    </p>
                    <p class="text-muted mb-0">
                        Setiap lapangan dicatat lengkap dengan jenis, lokasi, kondisi terkini,
                        jam operasional, hingga harga sewa, sehingga kamu bisa membandingkan
                        pilihan sebelum menghubungi pengelola.
                    </p>
                </div>

                <div class="col-lg-6 reveal">
                    <div class="row g-3">
                        <div class="col-6">
                            <div class="feature text-center">
                                <div class="hero-stat border-0 ps-0">
                                    <strong>{{ $totalLapangan }}</strong>
                                    <span>Lapangan terdata</span>
                                </div>
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="feature text-center">
                                <div class="hero-stat border-0 ps-0">
                                    <strong>{{ $totalJenis }}</strong>
                                    <span>Cabang olahraga</span>
                                </div>
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="feature text-center">
                                <div class="hero-stat border-0 ps-0">
                                    <strong>16</strong>
                                    <span>Jam layanan / hari</span>
                                </div>
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="feature text-center">
                                <div class="hero-stat border-0 ps-0">
                                    <strong>7</strong>
                                    <span>Hari buka per minggu</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="section section-alt">
        <div class="container">
            <div class="section-head text-center mx-auto reveal">
                <span class="section-kicker">Cara kerja</span>
                <h2 class="section-title">Tiga langkah mudah</h2>
            </div>

            <div class="row g-4">
                <div class="col-md-4 reveal">
                    <div class="step">
                        <span class="step-number">01</span>
                        <h3>Cari lapangan</h3>
                        <p>Gunakan pencarian dan filter jenis atau kondisi untuk menemukan lapangan yang sesuai.</p>
                    </div>
                </div>
                <div class="col-md-4 reveal">
                    <div class="step">
                        <span class="step-number">02</span>
                        <h3>Cek detailnya</h3>
                        <p>Lihat foto, fasilitas, jam operasional, dan harga sewa pada halaman detail.</p>
                    </div>
                </div>
                <div class="col-md-4 reveal">
                    <div class="step">
                        <span class="step-number">03</span>
                        <h3>Hubungi pengelola</h3>
                        <p>Pesan jadwal langsung ke pengelola melalui kontak yang tersedia di website ini.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="section">
        <div class="container">
            <div class="cta-band reveal">
                <div class="row align-items-center g-4">
                    <div class="col-lg-8">
                        <h2>Punya pertanyaan?</h2>
                        <p>Tim kami siap membantu memilih lapangan yang paling cocok untuk acaramu.</p>
                    </div>
                    <div class="col-lg-4 text-lg-end">
                        <a href="{{ route('kontak') }}" class="btn btn-light-maroon btn-lg">Hubungi kami</a>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection
