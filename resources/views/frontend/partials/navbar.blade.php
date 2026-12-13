<nav class="navbar navbar-expand-lg site-nav" id="siteNav">
    <div class="container">
        <a class="brand" href="{{ route('home') }}">
            <span class="brand-mark">@include('partials.logo')</span>
            Arena Maroon
        </a>

        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#menuUtama"
                aria-controls="menuUtama" aria-expanded="false" aria-label="Buka menu">
            <i class="bi bi-list fs-4"></i>
        </button>

        <div class="collapse navbar-collapse" id="menuUtama">
            <ul class="navbar-nav ms-auto align-items-lg-center gap-lg-1">
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('home') ? 'active' : '' }}"
                       href="{{ route('home') }}">Beranda</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('lapangan.*') ? 'active' : '' }}"
                       href="{{ route('lapangan.index') }}">Lapangan</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('tentang') ? 'active' : '' }}"
                       href="{{ route('tentang') }}">Tentang</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('kontak') ? 'active' : '' }}"
                       href="{{ route('kontak') }}">Kontak</a>
                </li>
                <li class="nav-item mt-2 mt-lg-0 ms-lg-3">
                    @auth
                        <a class="btn btn-maroon btn-sm" href="{{ route('admin.dashboard') }}">
                            <i class="bi bi-speedometer2 me-1"></i> Dashboard
                        </a>
                    @else
                        <a class="btn btn-maroon btn-sm" href="{{ route('login') }}">
                            <i class="bi bi-box-arrow-in-right me-1"></i> Login Admin
                        </a>
                    @endauth
                </li>
            </ul>
        </div>
    </div>
</nav>
