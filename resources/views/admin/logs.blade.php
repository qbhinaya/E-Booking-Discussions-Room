@extends('layouts.dashboard')

@section('title', 'Log Pemesanan - Panel Administrator')

@section('content')
    <div class="card">
        <div class="card-header">
            <h3 class="card-title">Log &amp; Rekapitulasi Pemesanan Seluruh Kampus</h3>
        </div>
        <div class="card-body" style="padding: 0;">
            <div class="table-responsive">
                <table class="table">
                    <thead>
                        <tr>
                            <th>Kode Booking</th>
                            <th>Peminjam (Mahasiswa)</th>
                            <th>Ruangan</th>
                            <th>Tanggal &amp; Jam</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($bookings as $booking)
                            <tr>
                                <td><strong>{{ $booking->code }}</strong></td>
                                <td>{{ $booking->user->name }}</td>
                                <td>{{ $booking->room->name }}</td>
                                <td>{{ $booking->tanggalLabel() }} ({{ $booking->jamMulaiLabel() }} - {{ $booking->jamSelesaiLabel() }})</td>
                                <td><span class="badge {{ $booking->status->badgeClass() }}">{{ $booking->status->label() }}</span></td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5">
                                    <div class="empty-state">Belum ada log pemesanan.</div>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endsection
