@use('App\Enums\Role')

@php
    $portal = match (auth()->user()->role) {
        Role::Mahasiswa => 'Portal Mahasiswa',
        Role::Pengelola => 'Panel Pengelola',
        Role::Admin => 'Panel Administrator',
    };
@endphp

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Ruang Diskusi - Telkom University')</title>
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
                    <span>{{ $portal }}</span>
                </div>
            </a>

            <button class="hamburger-btn" id="hamburgerBtn" aria-label="Toggle menu">
                <span></span>
                <span></span>
                <span></span>
            </button>

            <ul class="nav-links" id="navLinks">
                @include('partials.nav-links')

                <li>
                    <form method="POST" action="{{ route('logout') }}" class="inline-form">
                        @csrf
                        <button type="submit" class="btn btn-outline btn-sm">Keluar</button>
                    </form>
                </li>
            </ul>
        </div>
    </nav>

    <div class="main-wrapper">
        <div class="dashboard-grid">
            @include('partials.sidebar')

            <main class="content-area">
                @yield('content')
            </main>
        </div>
    </div>

    @include('partials.flash')
    @stack('modals')

    <script src="{{ asset('assets/js/main.js') }}"></script>
    @stack('scripts')
</body>
</html>
