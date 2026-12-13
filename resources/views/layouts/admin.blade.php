<!DOCTYPE html>
<html lang="id" data-bs-theme="dark">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>@yield('title', 'Dashboard') | Admin {{ config('app.name') }}</title>

    <link rel="icon" type="image/svg+xml" href="{{ asset('favicon.svg') }}">
    <link rel="stylesheet" href="{{ asset('vendor/bootstrap/bootstrap.min.css') }}">
    <link rel="stylesheet" href="{{ asset('vendor/bootstrap-icons/bootstrap-icons.min.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/app.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/frontend.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/admin.css') }}">
    @stack('styles')
</head>
<body class="admin-body">
    <div class="admin-shell">
        {{-- ================= SIDEBAR ================= --}}
        <aside class="sidebar" id="sidebar">
            <a class="brand" href="{{ route('admin.dashboard') }}">
                <span class="brand-mark">@include('partials.logo')</span>
                Arena Maroon
            </a>

            <div class="nav-label">Menu</div>
            <nav>
                <a class="side-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}"
                   href="{{ route('admin.dashboard') }}">
                    <i class="bi bi-speedometer2"></i> Dashboard
                </a>
                <a class="side-link {{ request()->routeIs('admin.lapangan.*') ? 'active' : '' }}"
                   href="{{ route('admin.lapangan.index') }}">
                    <i class="bi bi-grid-3x3-gap"></i> Data Lapangan
                </a>
            </nav>

            <div class="nav-label mt-4">Lainnya</div>
            <nav>
                <a class="side-link" href="{{ route('home') }}" target="_blank" rel="noopener">
                    <i class="bi bi-box-arrow-up-right"></i> Lihat Website
                </a>
            </nav>

            <div class="sidebar-foot">
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="btn btn-ghost w-100">
                        <i class="bi bi-box-arrow-left me-2"></i>Logout
                    </button>
                </form>
            </div>
        </aside>

        <div class="sidebar-backdrop" id="sidebarBackdrop"></div>

        {{-- ================= KONTEN ================= --}}
        <div class="admin-main">
            <header class="topbar">
                <button type="button" class="btn-icon d-lg-none" id="sidebarToggle" aria-label="Buka menu">
                    <i class="bi bi-list fs-5"></i>
                </button>

                <span class="d-none d-lg-block text-muted small">
                    <i class="bi bi-calendar3 me-1"></i> {{ now()->translatedFormat('l, d F Y') }}
                </span>

                <div class="d-flex align-items-center gap-2 ms-auto">
                    <div class="text-end lh-sm d-none d-sm-block">
                        <div class="fw-semibold text-white small">{{ auth()->user()->name }}</div>
                        <div class="text-muted" style="font-size: 0.72rem;">&#64;{{ auth()->user()->username }}</div>
                    </div>
                    <div class="avatar">{{ \Illuminate\Support\Str::substr(auth()->user()->name, 0, 1) }}</div>
                </div>
            </header>

            <main class="admin-content">
                @include('partials.alerts')

                <div class="page-head">
                    <div>
                        <h1>@yield('title', 'Dashboard')</h1>
                        <p>@yield('subtitle')</p>
                    </div>
                    <div class="d-flex flex-wrap gap-2">
                        @yield('actions')
                    </div>
                </div>

                @yield('content')
            </main>
        </div>
    </div>

    <script src="{{ asset('vendor/jquery/jquery.min.js') }}"></script>
    <script src="{{ asset('vendor/bootstrap/bootstrap.bundle.min.js') }}"></script>
    @stack('scripts')
    <script src="{{ asset('assets/js/admin.js') }}"></script>
</body>
</html>
