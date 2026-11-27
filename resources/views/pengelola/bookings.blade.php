@extends('layouts.dashboard')

@section('title', 'Verifikasi Booking - Panel Pengelola')

@section('content')
    <div class="card" style="background: linear-gradient(135deg, #ffffff 0%, #fff5f5 100%); border-left: 5px solid var(--color-secondary); padding: 2rem;">
        <h2 style="font-size: 1.4rem; color: var(--color-secondary); margin-bottom: 0.5rem; font-weight: 800;">
            Verifikasi Permohonan Pemesanan
        </h2>
        <p style="color: var(--text-muted); font-size: 0.98rem; line-height: 1.7; margin: 0;">
            Setujui atau tolak permohonan pemesanan ruang diskusi yang diajukan oleh mahasiswa Telkom University Jakarta.
        </p>
    </div>

    <div class="stats-grid">
        <div class="stat-card">
            <div class="stat-title">Pending Booking</div>
            <div class="stat-value" style="color: #854d0e;">{{ $stats['pending'] }}</div>
            <span style="font-size: 0.8rem; color: var(--text-muted);">Menunggu verifikasi</span>
        </div>

        <div class="stat-card">
            <div class="stat-title">Total Disetujui</div>
            <div class="stat-value" style="color: #166534;">{{ $stats['disetujui'] }}</div>
            <span style="font-size: 0.8rem; color: var(--text-muted);">Jadwal aktif</span>
        </div>

        <div class="stat-card">
            <div class="stat-title">Laporan Kendala</div>
            <div class="stat-value" style="color: #075985;">{{ $stats['laporan'] }}</div>
            <span style="font-size: 0.8rem; color: var(--text-muted);">Fasilitas kampus</span>
        </div>
    </div>

    <div class="filter-tabs">
        <button type="button" class="btn btn-primary btn-sm" data-status="semua" onclick="filterBookings(this)">Semua</button>
        <button type="button" class="btn btn-outline btn-sm" data-status="pending" onclick="filterBookings(this)">Pending</button>
        <button type="button" class="btn btn-outline btn-sm" data-status="disetujui" onclick="filterBookings(this)">Disetujui</button>
        <button type="button" class="btn btn-outline btn-sm" data-status="ditolak" onclick="filterBookings(this)">Ditolak</button>
    </div>

    <div class="card">
        <div class="card-header">
            <h3 class="card-title">Daftar Permohonan Pemesanan Ruangan</h3>
        </div>
        <div class="card-body" style="padding: 0;">
            <div class="table-responsive">
                <table class="table">
                    <thead>
                        <tr>
                            <th>ID &amp; Pemesan</th>
                            <th>Ruangan</th>
                            <th>Jadwal &amp; Jam</th>
                            <th>Status</th>
                            <th>Aksi Pengelola</th>
                        </tr>
                    </thead>
                    <tbody id="bookingTableBody">
                        @forelse ($bookings as $booking)
                            <tr data-status="{{ $booking->status->value }}">
                                <td>
                                    <strong>{{ $booking->code }}</strong><br>
                                    <small style="color: var(--text-muted);">{{ $booking->user->name }}</small>
                                </td>
                                <td>{{ $booking->room->name }}</td>
                                <td>
                                    {{ $booking->tanggalLabel() }}<br>
                                    <small style="color: var(--text-muted);">{{ $booking->jamMulaiLabel() }} - {{ $booking->jamSelesaiLabel() }} WIB</small>
                                </td>
                                <td><span class="badge {{ $booking->status->badgeClass() }}">{{ $booking->status->label() }}</span></td>
                                <td>
                                    @if ($booking->status === \App\Enums\BookingStatus::Pending)
                                        <div class="action-buttons">
                                            <form method="POST" action="{{ route('pengelola.bookings.approve', $booking) }}">
                                                @csrf
                                                @method('PATCH')
                                                <button type="submit" class="btn btn-success btn-sm">Setujui</button>
                                            </form>
                                            <button
                                                type="button"
                                                class="btn btn-danger btn-sm"
                                                data-reject-url="{{ route('pengelola.bookings.reject', $booking) }}"
                                                data-booking-code="{{ $booking->code }}"
                                                onclick="openRejectModal(this)"
                                            >
                                                Tolak
                                            </button>
                                        </div>
                                    @else
                                        <span style="font-size: 0.85rem; color: var(--text-muted);">
                                            {{ $booking->reviewer ? 'Oleh '.$booking->reviewer->name : 'Selesai' }}
                                        </span>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5">
                                    <div class="empty-state">Belum ada permohonan pemesanan.</div>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endsection

@push('modals')
    <div class="modal-backdrop" id="rejectModal">
        <div class="modal-card">
            <div class="modal-header" style="background-color: var(--status-danger-bg);">
                <h3 style="color: var(--status-danger-text);">Tolak Pemesanan <span id="rejectBookingCode"></span></h3>
                <button type="button" class="modal-close" onclick="closeModal('rejectModal')">&times;</button>
            </div>
            <form id="rejectForm" method="POST">
                @csrf
                @method('PATCH')
                <div class="modal-body">
                    <div class="form-group">
                        <label class="form-label" for="rejection_reason">Alasan Penolakan</label>
                        <textarea class="form-control" id="rejection_reason" name="rejection_reason" rows="4" placeholder="Contoh: Ruangan sedang digunakan untuk kegiatan kampus." required></textarea>
                        <span class="form-hint">Alasan akan ditampilkan kepada mahasiswa pemesan.</span>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" onclick="closeModal('rejectModal')">Batal</button>
                    <button type="submit" class="btn btn-danger">Tolak Pemesanan</button>
                </div>
            </form>
        </div>
    </div>
@endpush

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

        function openRejectModal(button) {
            document.getElementById('rejectForm').action = button.dataset.rejectUrl;
            document.getElementById('rejectBookingCode').innerText = button.dataset.bookingCode;
            openModal('rejectModal');
        }
    </script>
@endpush
