@use('App\Enums\Role')

@php
    $user = auth()->user();

    $menu = match ($user->role) {
        Role::Mahasiswa => [
            ['route' => 'mahasiswa.dashboard', 'label' => 'Dashboard', 'active' => 'mahasiswa.dashboard', 'icon' => 'M3 13h8V3H3v10zm0 8h8v-6H3v6zm10 0h8V11h-8v10zm0-18v6h8V3h-8z'],
            ['route' => 'mahasiswa.rooms.index', 'label' => 'Cari Ruangan', 'active' => 'mahasiswa.rooms.*', 'icon' => 'M15.5 14h-.79l-.28-.27A6.471 6.471 0 0 0 16 9.5 6.5 6.5 0 1 0 9.5 16c1.61 0 3.09-.59 4.23-1.57l.27.28v.79l5 4.99L20.49 19l-4.99-5zm-6 0C7.01 14 5 11.99 5 9.5S7.01 5 9.5 5 14 7.01 14 9.5 11.99 14 9.5 14z'],
            ['route' => 'mahasiswa.bookings.index', 'label' => 'Pemesanan Saya', 'active' => 'mahasiswa.bookings.*', 'icon' => 'M19 3h-1V1h-2v2H8V1H6v2H5c-1.1 0-2 .9-2 2v14c0 1.1.9 2 2 2h14c1.1 0 2-.9 2-2V5c0-1.1-.9-2-2-2zm0 16H5V8h14v11z'],
            ['route' => 'mahasiswa.reports.index', 'label' => 'Lapor Fasilitas', 'active' => 'mahasiswa.reports.*', 'icon' => 'M22.7 19l-9.1-9.1c.9-2.3.4-5-1.5-6.9-2-2-5-2.4-7.4-1.3L9 6 6 9 1.6 4.3C.5 6.7.9 9.7 2.9 11.7c1.9 1.9 4.6 2.4 6.9 1.5l9.1 9.1c.4.4 1 .4 1.4 0l2.3-2.3c.5-.4.5-1.1.1-1.4z'],
        ],
        Role::Pengelola => [
            ['route' => 'pengelola.bookings.index', 'label' => 'Verifikasi Booking', 'active' => 'pengelola.bookings.*', 'icon' => 'M19 3h-1V1h-2v2H8V1H6v2H5c-1.1 0-2 .9-2 2v14c0 1.1.9 2 2 2h14c1.1 0 2-.9 2-2V5c0-1.1-.9-2-2-2zm0 16H5V8h14v11z'],
            ['route' => 'pengelola.rooms.index', 'label' => 'Status Ruangan', 'active' => 'pengelola.rooms.*', 'icon' => 'M4 6H2v14c0 1.1.9 2 2 2h14v-2H4V6zm16-4H8c-1.1 0-2 .9-2 2v12c0 1.1.9 2 2 2h12c1.1 0 2-.9 2-2V4c0-1.1-.9-2-2-2zm0 14H8V4h12v12z'],
            ['route' => 'pengelola.reports.index', 'label' => 'Penanganan Laporan', 'active' => 'pengelola.reports.*', 'icon' => 'M22.7 19l-9.1-9.1c.9-2.3.4-5-1.5-6.9-2-2-5-2.4-7.4-1.3L9 6 6 9 1.6 4.3C.5 6.7.9 9.7 2.9 11.7c1.9 1.9 4.6 2.4 6.9 1.5l9.1 9.1c.4.4 1 .4 1.4 0l2.3-2.3c.5-.4.5-1.1.1-1.4z'],
        ],
        Role::Admin => [
            ['route' => 'admin.users.index', 'label' => 'Manajemen User', 'active' => 'admin.users.*', 'icon' => 'M16 11c1.66 0 2.99-1.34 2.99-3S17.66 5 16 5c-1.66 0-3 1.34-3 3s1.34 3 3 3zm-8 0c1.66 0 2.99-1.34 2.99-3S9.66 5 8 5C6.34 5 5 6.34 5 8s1.34 3 3 3zm0 2c-2.33 0-7 1.17-7 3.5V19h14v-2.5c0-2.33-4.67-3.5-7-3.5zm8 0c-.29 0-.62.02-.97.05 1.16.84 1.97 1.97 1.97 3.45V19h6v-2.5c0-2.33-4.67-3.5-7-3.5z'],
            ['route' => 'admin.rooms.index', 'label' => 'Kelola Ruangan', 'active' => 'admin.rooms.*', 'icon' => 'M4 6H2v14c0 1.1.9 2 2 2h14v-2H4V6zm16-4H8c-1.1 0-2 .9-2 2v12c0 1.1.9 2 2 2h12c1.1 0 2-.9 2-2V4c0-1.1-.9-2-2-2zm0 14H8V4h12v12z'],
            ['route' => 'admin.facilities.index', 'label' => 'Kelola Fasilitas', 'active' => 'admin.facilities.*', 'icon' => 'M22.7 19l-9.1-9.1c.9-2.3.4-5-1.5-6.9-2-2-5-2.4-7.4-1.3L9 6 6 9 1.6 4.3C.5 6.7.9 9.7 2.9 11.7c1.9 1.9 4.6 2.4 6.9 1.5l9.1 9.1c.4.4 1 .4 1.4 0l2.3-2.3c.5-.4.5-1.1.1-1.4z'],
            ['route' => 'admin.logs.index', 'label' => 'Log Pemesanan', 'active' => 'admin.logs.*', 'icon' => 'M19 3H5c-1.1 0-2 .9-2 2v14c0 1.1.9 2 2 2h14c1.1 0 2-.9 2-2V5c0-1.1-.9-2-2-2zm-5 14H7v-2h7v2zm3-4H7v-2h10v2zm0-4H7V7h10v2z'],
        ],
    };
@endphp

<aside class="sidebar">
    <div class="sidebar-profile">
        <div class="profile-avatar">{{ $user->initials() }}</div>
        <h3 class="sidebar-name">{{ $user->name }}</h3>
        <span class="sidebar-subtitle">{{ $user->role->label() }}</span>
        <div class="sidebar-badge">
            <span class="badge {{ $user->role->badgeClass() }}">{{ $user->role->badgeLabel() }}</span>
        </div>
    </div>

    <ul class="sidebar-menu">
        @foreach ($menu as $item)
            <li>
                <a href="{{ route($item['route']) }}" class="{{ request()->routeIs($item['active']) ? 'active' : '' }}">
                    <svg viewBox="0 0 24 24"><path d="{{ $item['icon'] }}"/></svg>
                    {{ $item['label'] }}
                </a>
            </li>
        @endforeach

        <li class="sidebar-logout">
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit">
                    <svg viewBox="0 0 24 24"><path d="M17 7l-1.41 1.41L18.17 11H8v2h10.17l-2.58 2.58L17 17l5-5zM4 5h8V3H4c-1.1 0-2 .9-2 2v14c0 1.1.9 2 2 2h8v-2H4V5z"/></svg>
                    Keluar
                </button>
            </form>
        </li>
    </ul>
</aside>
