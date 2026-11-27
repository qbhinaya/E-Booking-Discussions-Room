<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Aplikasi Pemesanan Ruang Diskusi Mahasiswa - Telkom University')</title>
    <link rel="stylesheet" href="{{ asset('assets/css/style.css') }}">
    @stack('styles')
</head>
<body data-availability-url="{{ route('availability.check') }}">
    <nav class="main-navbar">
        <div class="navbar-container">
            <a href="{{ route('home') }}" class="brand-logo">
                <img src="{{ asset('assets/img/logo-telkom.png') }}" alt="Logo Telkom University">
                <div class="brand-divider"></div>
                <div class="brand-title">
                    <h1>RUANG DISKUSI</h1>
                    <span>Telkom University Jakarta</span>
                </div>
            </a>

            <button class="hamburger-btn" id="hamburgerBtn" aria-label="Toggle menu">
                <span></span>
                <span></span>
                <span></span>
            </button>

            <ul class="nav-links" id="navLinks">
                <li><a href="{{ route('home') }}" class="{{ request()->routeIs('home') ? 'active' : '' }}">Beranda</a></li>
                <li><a href="{{ route('home') }}#fitur">Fitur</a></li>
                <li><a href="{{ route('home') }}#alur">Alur</a></li>
                @auth
                    <li><a href="{{ route(auth()->user()->dashboardRoute()) }}" class="btn btn-primary btn-sm">Dashboard</a></li>
                @else
                    <li><a href="{{ route('login') }}" class="btn btn-primary btn-sm">Masuk</a></li>
                @endauth
            </ul>
        </div>
    </nav>

    @yield('content')

    @include('partials.flash')

    <script src="{{ asset('assets/js/main.js') }}"></script>
    @stack('scripts')
</body>
</html>
