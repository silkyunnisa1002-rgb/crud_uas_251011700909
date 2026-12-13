<footer class="site-footer">
    <div class="container">
        <div class="row g-4">
            <div class="col-lg-5">
                <a class="brand mb-3" href="{{ route('home') }}">
                    <span class="brand-mark">@include('partials.logo')</span>
                    Arena Maroon
                </a>
                <p class="mt-3 pe-lg-5">
                    Pusat informasi lapangan olahraga di Tangerang Selatan. Cari lapangan, cek kondisi,
                    dan temukan jadwal bermain yang pas untuk timmu.
                </p>
            </div>

            <div class="col-6 col-lg-3">
                <h4>Navigasi</h4>
                <ul>
                    <li><a href="{{ route('home') }}">Beranda</a></li>
                    <li><a href="{{ route('lapangan.index') }}">Daftar Lapangan</a></li>
                    <li><a href="{{ route('tentang') }}">Tentang Kami</a></li>
                    <li><a href="{{ route('kontak') }}">Kontak</a></li>
                </ul>
            </div>

            <div class="col-6 col-lg-4">
                <h4>Hubungi Kami</h4>
                <ul>
                    <li><i class="bi bi-geo-alt me-2 text-rose"></i>Jl. Puspitek Raya No. 10, Serpong</li>
                    <li><i class="bi bi-telephone me-2 text-rose"></i>(021) 742 7010</li>
                    <li><i class="bi bi-envelope me-2 text-rose"></i>halo@arenamaroon.test</li>
                </ul>
            </div>
        </div>

        <div class="footer-bottom d-flex flex-wrap justify-content-between gap-2">
            <span>&copy; {{ date('Y') }} Arena Maroon. Dibuat untuk UAS Rekayasa Web.</span>
            <span>Dibangun dengan Laravel &amp; Bootstrap</span>
        </div>
    </div>
</footer>
