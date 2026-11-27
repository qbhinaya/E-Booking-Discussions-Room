@extends('layouts.dashboard')

@section('title', 'Pemesanan Saya - Pemesanan Ruang Diskusi')

@section('content')
    <div class="page-heading">
        <div>
            <h2>Riwayat Pemesanan Ruangan</h2>
            <p>Pantau status permohonan pemesanan ruang diskusi yang Anda ajukan.</p>
        </div>
        <a href="{{ route('mahasiswa.rooms.index') }}" class="btn btn-primary btn-sm">+ Pesan Ruangan Baru</a>
    </div>

    <div class="filter-tabs">
        <button type="button" class="btn btn-primary btn-sm" data-status="semua" onclick="filterBookings(this)">Semua</button>
        <button type="button" class="btn btn-outline btn-sm" data-status="pending" onclick="filterBookings(this)">Pending</button>
        <button type="button" class="btn btn-outline btn-sm" data-status="disetujui" onclick="filterBookings(this)">Disetujui</button>
        <button type="button" class="btn btn-outline btn-sm" data-status="ditolak" onclick="filterBookings(this)">Ditolak</button>
    </div>

    <div class="card">
        <div class="card-body" style="padding: 0;">
            <div class="table-responsive">
                <table class="table">
                    <thead>
                        <tr>
                            <th>Kode Booking</th>
                            <th>Ruangan</th>
                            <th>Jadwal &amp; Jam</th>
                            <th>Status</th>
                            <th>Keterangan</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody id="bookingTableBody">
                        @forelse ($bookings as $booking)
                            <tr data-status="{{ $booking->status->value }}">
                                <td><strong>{{ $booking->code }}</strong></td>
                                <td>{{ $booking->room->name }}</td>
                                <td>
                                    {{ $booking->tanggalLabel() }}<br>
                                    <small style="color: var(--text-muted);">{{ $booking->jamMulaiLabel() }} - {{ $booking->jamSelesaiLabel() }} WIB</small>
                                </td>
                                <td><span class="badge {{ $booking->status->badgeClass() }}">{{ $booking->status->label() }}</span></td>
                                <td>
                                    @if ($booking->rejection_reason)
                                        <span style="font-size: 0.85rem; color: var(--status-danger-text);">{{ $booking->rejection_reason }}</span>
                                    @elseif ($booking->reviewer)
                                        <span style="font-size: 0.85rem; color: var(--text-muted);">Diverifikasi oleh {{ $booking->reviewer->name }}</span>
                                    @else
                                        <span style="font-size: 0.85rem; color: var(--text-muted);">Menunggu verifikasi pengelola</span>
                                    @endif
                                </td>
                                <td>
                                    @if ($booking->status === \App\Enums\BookingStatus::Pending)
                                        <form method="POST" action="{{ route('mahasiswa.bookings.destroy', $booking) }}" onsubmit="return confirm('Yakin ingin membatalkan pemesanan ini?');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-danger btn-sm">Batalkan</button>
                                        </form>
                                    @else
                                        <span style="font-size: 0.85rem; color: var(--text-muted);">-</span>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6">
                                    <div class="empty-state">Belum ada pemesanan. Silakan cari ruangan untuk memulai.</div>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
    <script>
        function filterBookings(button) {
            const status = button.dataset.status;

            document.querySelectorAll('.filter-tabs .btn').forEach(function (item) {
                item.className = 'btn btn-outline btn-sm';
            });
            button.className = 'btn btn-primary btn-sm';

            document.querySelectorAll('#bookingTableBody tr[data-status]').forEach(function (row) {
                row.style.display = status === 'semua' || row.dataset.status === status ? '' : 'none';
            });
        }
    </script>
@endpush
