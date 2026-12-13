@extends('layouts.frontend')

@section('title', 'Kontak')

@section('content')
    <header class="page-hero">
        <div class="container">
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{ route('home') }}">Beranda</a></li>
                    <li class="breadcrumb-item active" aria-current="page">Kontak</li>
                </ol>
            </nav>
            <h1>Hubungi Kami</h1>
            <p>Ada pertanyaan soal reservasi atau kondisi lapangan? Pilih saluran yang paling nyaman untukmu.</p>
        </div>
    </header>

    <section class="section">
        <div class="container">
            <div class="row g-4">
                <div class="col-sm-6 col-lg-3 reveal">
                    <div class="contact-card">
                        <div class="feature-icon"><i class="bi bi-geo-alt"></i></div>
                        <h3>Alamat</h3>
                        <p>Jl. Puspitek Raya No. 10, Serpong, Tangerang Selatan</p>
                    </div>
                </div>
                <div class="col-sm-6 col-lg-3 reveal">
                    <div class="contact-card">
                        <div class="feature-icon"><i class="bi bi-telephone"></i></div>
                        <h3>Telepon</h3>
                        <p>(021) 742 7010<br>(021) 741 2566</p>
                    </div>
                </div>
                <div class="col-sm-6 col-lg-3 reveal">
                    <div class="contact-card">
                        <div class="feature-icon"><i class="bi bi-envelope"></i></div>
                        <h3>Email</h3>
                        <p>halo@arenamaroon.test<br>reservasi@arenamaroon.test</p>
                    </div>
                </div>
                <div class="col-sm-6 col-lg-3 reveal">
                    <div class="contact-card">
                        <div class="feature-icon"><i class="bi bi-clock"></i></div>
                        <h3>Jam layanan</h3>
                        <p>Senin - Minggu<br>08.00 - 22.00 WIB</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="section section-alt">
        <div class="container">
            <div class="row g-5">
                <div class="col-lg-4 reveal">
                    <span class="section-kicker">FAQ</span>
                    <h2 class="section-title mb-3">Pertanyaan yang sering diajukan</h2>
                    <p class="text-muted">Belum menemukan jawabannya? Hubungi kami lewat salah satu kontak di atas.</p>
                </div>

                <div class="col-lg-8 reveal">
                    <div class="accordion" id="faq">
                        <div class="accordion-item">
                            <h3 class="accordion-header">
                                <button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#faq1">
                                    Bagaimana cara memesan lapangan?
                                </button>
                            </h3>
                            <div id="faq1" class="accordion-collapse collapse show" data-bs-parent="#faq">
                                <div class="accordion-body text-muted">
                                    Pilih lapangan pada halaman Lapangan, lihat jam operasionalnya, lalu hubungi
                                    kami melalui telepon atau email untuk memastikan jadwal yang kosong.
                                </div>
                            </div>
                        </div>

                        <div class="accordion-item">
                            <h3 class="accordion-header">
                                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faq2">
                                    Apa arti status kondisi lapangan?
                                </button>
                            </h3>
                            <div id="faq2" class="accordion-collapse collapse" data-bs-parent="#faq">
                                <div class="accordion-body text-muted">
                                    <strong>Baik</strong> berarti siap pakai, <strong>Cukup Baik</strong> masih layak
                                    dipakai dengan sedikit catatan, dan <strong>Perlu Perbaikan</strong> berarti
                                    ada bagian yang sedang atau akan diperbaiki.
                                </div>
                            </div>
                        </div>

                        <div class="accordion-item">
                            <h3 class="accordion-header">
                                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faq3">
                                    Apakah harga sewa sudah termasuk fasilitas?
                                </button>
                            </h3>
                            <div id="faq3" class="accordion-collapse collapse" data-bs-parent="#faq">
                                <div class="accordion-body text-muted">
                                    Harga yang tertera adalah tarif per jam. Fasilitas dasar seperti lampu dan
                                    toilet sudah termasuk, sedangkan penyewaan perlengkapan dihitung terpisah.
                                </div>
                            </div>
                        </div>

                        <div class="accordion-item">
                            <h3 class="accordion-header">
                                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faq4">
                                    Siapa yang bisa mengelola data lapangan?
                                </button>
                            </h3>
                            <div id="faq4" class="accordion-collapse collapse" data-bs-parent="#faq">
                                <div class="accordion-body text-muted">
                                    Hanya admin yang sudah login yang dapat menambah, mengubah, atau menghapus data
                                    lapangan melalui halaman dashboard.
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection
