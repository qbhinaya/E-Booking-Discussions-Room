@extends('layouts.dashboard')

@section('title', 'Dashboard Mahasiswa - Pemesanan Ruang Diskusi')

@section('content')
    <div class="card" style="background: linear-gradient(135deg, #ffffff 0%, #fff5f5 100%); border-left: 5px solid var(--color-secondary); padding: 2rem;">
        <h2 style="font-size: 1.4rem; color: var(--color-secondary); margin-bottom: 0.5rem; font-weight: 800;">
            Selamat Datang, {{ auth()->user()->name }}!
        </h2>
        <p style="color: var(--text-muted); font-size: 0.98rem; line-height: 1.7; margin: 0;">
            Gunakan portal ini untuk memesan ruang diskusi kelompok, memantau persetujuan pengelola, dan melaporkan kendala fasilitas di kampus Telkom University Jakarta.
        </p>
    </div>

    <div class="stats-grid">
        <div class="stat-card">
            <div class="stat-title">Pemesanan Aktif</div>
            <div class="stat-value" style="color: var(--color-secondary);">{{ $stats['aktif'] }}</div>
            <span style="font-size: 0.8rem; color: var(--text-muted);">Sedang berjalan / disetujui</span>
        </div>

        <div class="stat-card">
            <div class="stat-title">Menunggu Persetujuan</div>
            <div class="stat-value" style="color: #854d0e;">{{ $stats['pending'] }}</div>
            <span style="font-size: 0.8rem; color: var(--text-muted);">Status: Pending</span>
        </div>

        <div class="stat-card">
            <div class="stat-title">Total Pemesanan</div>
            <div class="stat-value">{{ $stats['total'] }}</div>
            <span style="font-size: 0.8rem; color: var(--text-muted);">Riwayat keseluruhan</span>
        </div>

        <div class="stat-card">
            <div class="stat-title">Laporan Fasilitas</div>
            <div class="stat-value" style="color: #075985;">{{ $stats['laporan'] }}</div>
            <span style="font-size: 0.8rem; color: var(--text-muted);">Laporan yang Anda kirim</span>
        </div>
    </div>

    <div class="card">
        <div class="card-header">
            <h3 class="card-title">Status Pemesanan Ruangan Terbaru</h3>
            <a href="{{ route('mahasiswa.bookings.index') }}" class="btn btn-outline btn-sm">Lihat Semua</a>
        </div>
        <div class="card-body" style="padding: 0;">
            <div class="table-responsive">
                <table class="table">
                    <thead>
                        <tr>
                            <th>Kode Booking</th>
                            <th>Nama Ruangan</th>
                            <th>Jadwal &amp; Jam</th>
                            <th>Status</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($latestBookings as $booking)
                            <tr>
                                <td><strong>{{ $booking->code }}</strong></td>
                                <td>{{ $booking->room->name }}</td>
                                <td>
                                    {{ $booking->tanggalLabel() }}<br>
                                    <small style="color: var(--text-muted);">{{ $booking->jamMulaiLabel() }} - {{ $booking->jamSelesaiLabel() }} WIB</small>
                                </td>
                                <td><span class="badge {{ $booking->status->badgeClass() }}">{{ $booking->status->label() }}</span></td>
                                <td>
                                    <a href="{{ route('mahasiswa.bookings.index') }}" class="btn btn-secondary btn-sm">Detail</a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5">
                                    <div class="empty-state">Belum ada pemesanan. Silakan cari ruangan untuk memulai.</div>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1.5rem;">
        <div class="card" style="padding: 1.75rem;">
            <h4 style="font-size: 1.05rem; font-weight: 700; margin-bottom: 0.75rem; color: var(--color-secondary);">
                Membutuhkan Ruangan Hari Ini?
            </h4>
            <p style="font-size: 0.9rem; color: var(--text-muted); margin-bottom: 1.25rem; line-height: 1.6;">
                Cek daftar ruangan yang masih kosong dan lakukan pemesanan secara langsung.
            </p>
            <a href="{{ route('mahasiswa.rooms.index') }}" class="btn btn-primary btn-sm">Cari Ruangan Sekarang →</a>
        </div>

        <div class="card" style="padding: 1.75rem;">
            <h4 style="font-size: 1.05rem; font-weight: 700; margin-bottom: 0.75rem; color: var(--text-dark);">
                Fasilitas Ruangan Bermasalah?
            </h4>
            <p style="font-size: 0.9rem; color: var(--text-muted); margin-bottom: 1.25rem; line-height: 1.6;">
                Laporkan jika ada kendala proyektor, AC mati, atau fasilitas lain yang rusak.
            </p>
            <a href="{{ route('mahasiswa.reports.index') }}" class="btn btn-outline btn-sm">Kirim Laporan Fasilitas →</a>
        </div>
    </div>
@endsection
