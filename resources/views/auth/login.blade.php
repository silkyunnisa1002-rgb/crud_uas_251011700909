<!DOCTYPE html>
<html lang="id" data-bs-theme="dark">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Login Admin | {{ config('app.name') }}</title>

    <link rel="icon" type="image/svg+xml" href="{{ asset('favicon.svg') }}">
    <link rel="stylesheet" href="{{ asset('vendor/bootstrap/bootstrap.min.css') }}">
    <link rel="stylesheet" href="{{ asset('vendor/bootstrap-icons/bootstrap-icons.min.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/app.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/frontend.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/auth.css') }}">
</head>
<body>
    <div class="auth-shell">
        {{-- Sisi kiri: visual --}}
        <aside class="auth-visual">
            <a class="brand" href="{{ route('home') }}">
                <span class="brand-mark">@include('partials.logo')</span>
                Arena Maroon
            </a>

            <div>
                <h2>Kelola data lapangan dengan mudah.</h2>
                <p>Masuk sebagai admin untuk menambah, mengubah, menghapus, dan mencetak laporan data lapangan olahraga.</p>
            </div>

            <small class="text-muted">&copy; {{ date('Y') }} Arena Maroon &middot; UAS Rekayasa Web</small>
        </aside>

        {{-- Sisi kanan: form --}}
        <main class="auth-panel">
            <div class="auth-card">
                <a href="{{ route('home') }}" class="small text-muted d-inline-block mb-4">
                    <i class="bi bi-arrow-left me-1"></i> Kembali ke website
                </a>

                <h1>Login Admin</h1>
                <p class="text-muted mb-4">Masukkan username dan password untuk melanjutkan.</p>

                @include('partials.alerts')

                @if ($errors->any())
                    <div class="alert-flash is-error mb-3" role="alert">
                        <i class="bi bi-exclamation-triangle-fill"></i>
                        <div>{{ $errors->first() }}</div>
                    </div>
                @endif

                <form method="POST" action="{{ route('login.attempt') }}" novalidate>
                    @csrf

                    <div class="mb-3">
                        <label for="username" class="form-label">Username</label>
                        <div class="input-group">
                            <span class="input-group-text"><i class="bi bi-person"></i></span>
                            <input type="text" id="username" name="username"
                                   class="form-control @error('username') is-invalid @enderror"
                                   value="{{ old('username') }}" placeholder="Masukkan username"
                                   autocomplete="username" autofocus required>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label for="password" class="form-label">Password</label>
                        <div class="input-group has-toggle">
                            <span class="input-group-text"><i class="bi bi-lock"></i></span>
                            <input type="password" id="password" name="password"
                                   class="form-control @error('password') is-invalid @enderror"
                                   placeholder="Masukkan password" autocomplete="current-password" required>
                            <button type="button" class="btn toggle-password" id="togglePassword"
                                    aria-label="Tampilkan password">
                                <i class="bi bi-eye"></i>
                            </button>
                        </div>
                    </div>

                    <div class="form-check mb-4">
                        <input class="form-check-input" type="checkbox" name="remember" id="remember">
                        <label class="form-check-label text-muted" for="remember">Ingat saya</label>
                    </div>

                    <button type="submit" class="btn btn-maroon btn-lg w-100">
                        <i class="bi bi-box-arrow-in-right me-2"></i>Masuk
                    </button>
                </form>

                <div class="demo-box">
                    <strong><i class="bi bi-info-circle me-1"></i> Akun untuk penguji</strong>
                    <div class="mt-2">
                        Username: <code>admin</code><br>
                        Password: <code>admin123</code>
                    </div>
                </div>
            </div>
        </main>
    </div>

    <script src="{{ asset('assets/js/login.js') }}"></script>
</body>
</html>
