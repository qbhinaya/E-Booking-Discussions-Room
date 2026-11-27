@extends('layouts.dashboard')

@section('title', 'Status Ruangan - Panel Pengelola')

@section('content')
    <div class="page-heading">
        <div>
            <h2>Status Operasional Ruangan</h2>
            <p>Atur status ruangan menjadi tersedia atau dalam perbaikan.</p>
        </div>
    </div>

    <div class="card">
        <div class="card-header">
            <h3 class="card-title">Kelola Status Operasional Ruangan</h3>
        </div>
        <div class="card-body" style="padding: 0;">
            <div class="table-responsive">
                <table class="table">
                    <thead>
                        <tr>
                            <th>Nama Ruangan</th>
                            <th>Gedung &amp; Kapasitas</th>
                            <th>Fasilitas Utama</th>
                            <th>Status Saat Ini</th>
                            <th>Ubah Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($rooms as $room)
                            <tr>
                                <td><strong>{{ $room->name }}</strong></td>
                                <td>{{ $room->location }} ({{ $room->capacity }} Orang)</td>
                                <td>{{ $room->facilities->take(3)->pluck('name')->implode(', ') ?: '-' }}</td>
                                <td><span class="badge {{ $room->status->badgeClass() }}">{{ $room->status->label() }}</span></td>
                                <td>
                                    <form method="POST" action="{{ route('pengelola.rooms.status', $room) }}">
                                        @csrf
                                        @method('PATCH')
                                        @if ($room->status === \App\Enums\RoomStatus::Tersedia)
                                            <button type="submit" class="btn btn-secondary btn-sm">Set Perbaikan</button>
                                        @else
                                            <button type="submit" class="btn btn-success btn-sm">Set Tersedia</button>
                                        @endif
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5">
                                    <div class="empty-state">Belum ada data ruangan.</div>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endsection
