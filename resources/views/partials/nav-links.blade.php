@use('App\Enums\Role')

@php
    $user = auth()->user();

    $links = match ($user->role) {
        Role::Mahasiswa => [
            ['route' => 'mahasiswa.dashboard', 'label' => 'Dashboard', 'active' => 'mahasiswa.dashboard'],
            ['route' => 'mahasiswa.rooms.index', 'label' => 'Cari Ruangan', 'active' => 'mahasiswa.rooms.*'],
            ['route' => 'mahasiswa.bookings.index', 'label' => 'Pemesanan Saya', 'active' => 'mahasiswa.bookings.*'],
            ['route' => 'mahasiswa.reports.index', 'label' => 'Lapor Fasilitas', 'active' => 'mahasiswa.reports.*'],
        ],
        Role::Pengelola => [
            ['route' => 'pengelola.bookings.index', 'label' => 'Verifikasi Booking', 'active' => 'pengelola.bookings.*'],
            ['route' => 'pengelola.rooms.index', 'label' => 'Status Ruangan', 'active' => 'pengelola.rooms.*'],
            ['route' => 'pengelola.reports.index', 'label' => 'Laporan Fasilitas', 'active' => 'pengelola.reports.*'],
        ],
        Role::Admin => [
            ['route' => 'admin.users.index', 'label' => 'Manajemen User', 'active' => 'admin.users.*'],
            ['route' => 'admin.rooms.index', 'label' => 'CRUD Ruangan', 'active' => 'admin.rooms.*'],
            ['route' => 'admin.facilities.index', 'label' => 'CRUD Fasilitas', 'active' => 'admin.facilities.*'],
            ['route' => 'admin.logs.index', 'label' => 'Log Pemesanan', 'active' => 'admin.logs.*'],
        ],
    };
@endphp

@foreach ($links as $link)
    <li>
        <a href="{{ route($link['route']) }}" class="{{ request()->routeIs($link['active']) ? 'active' : '' }}">
            {{ $link['label'] }}
        </a>
    </li>
@endforeach
