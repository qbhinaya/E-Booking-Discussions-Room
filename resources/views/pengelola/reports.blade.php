@extends('layouts.dashboard')

@section('title', 'Penanganan Laporan - Panel Pengelola')

@section('content')
    <div class="page-heading">
        <div>
            <h2>Tindak Lanjut Laporan Fasilitas</h2>
            <p>Tangani laporan kerusakan fasilitas yang dikirim oleh mahasiswa.</p>
        </div>
    </div>

    <div class="card">
        <div class="card-header">
            <h3 class="card-title">Daftar Laporan Kerusakan Fasilitas</h3>
        </div>
        <div class="card-body" style="padding: 0;">
            <div class="table-responsive">
                <table class="table">
                    <thead>
                        <tr>
                            <th>ID &amp; Pelapor</th>
                            <th>Ruangan &amp; Fasilitas</th>
                            <th>Kendala</th>
                            <th>Status</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($reports as $report)
                            <tr>
                                <td>
                                    <strong>{{ $report->code }}</strong><br>
                                    <small style="color: var(--text-muted);">{{ $report->reporter->name }}</small>
                                </td>
                                <td>
                                    {{ $report->room->name }}<br>
                                    <strong style="color: var(--color-secondary);">{{ $report->facility?->name ?? 'Fasilitas umum' }}</strong>
                                </td>
                                <td>{{ $report->description }}</td>
                                <td><span class="badge {{ $report->status->badgeClass() }}">{{ $report->status->label() }}</span></td>
                                <td>
                                    @if ($report->status === \App\Enums\ReportStatus::Proses)
                                        <form method="POST" action="{{ route('pengelola.reports.resolve', $report) }}">
                                            @csrf
                                            @method('PATCH')
                                            <button type="submit" class="btn btn-success btn-sm">Selesaikan</button>
                                        </form>
                                    @else
                                        <span style="font-size: 0.85rem; color: var(--text-muted);">Selesai</span>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5">
                                    <div class="empty-state">Belum ada laporan fasilitas.</div>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endsection
