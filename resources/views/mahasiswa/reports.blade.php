@extends('layouts.dashboard')

@section('title', 'Laporan Fasilitas - Pemesanan Ruang Diskusi')

@section('content')
    <div class="page-heading">
        <div>
            <h2>Laporan Kendala Fasilitas</h2>
            <p>Laporkan kerusakan atau kendala fasilitas ruang diskusi kepada pengelola.</p>
        </div>
    </div>

    <div class="card" style="border-top: 4px solid var(--color-secondary);">
        <div class="card-header">
            <h3 class="card-title">Formulir Laporan Fasilitas</h3>
        </div>
        <div class="card-body">
            <form method="POST" action="{{ route('mahasiswa.reports.store') }}">
                @csrf

                <div class="form-row">
                    <div class="form-group">
                        <label class="form-label" for="room_id">Ruangan</label>
                        <select class="form-select" id="room_id" name="room_id" required>
                            <option value="">-- Pilih Ruangan --</option>
                            @foreach ($rooms as $room)
                                <option value="{{ $room->id }}" @selected(old('room_id') == $room->id)>{{ $room->name }}</option>
                            @endforeach
                        </select>
                        @error('room_id')
                            <span class="form-error">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label class="form-label" for="facility_id">Fasilitas (Opsional)</label>
                        <select class="form-select" id="facility_id" name="facility_id">
                            <option value="">-- Pilih Fasilitas --</option>
                            @foreach ($facilities as $facility)
                                <option value="{{ $facility->id }}" @selected(old('facility_id') == $facility->id)>{{ $facility->name }}</option>
                            @endforeach
                        </select>
                        @error('facility_id')
                            <span class="form-error">{{ $message }}</span>
                        @enderror
                    </div>
                </div>

                <div class="form-group">
                    <label class="form-label" for="description">Deskripsi Kendala</label>
                    <textarea class="form-control" id="description" name="description" rows="4" placeholder="Jelaskan kendala fasilitas secara detail..." required>{{ old('description') }}</textarea>
                    @error('description')
                        <span class="form-error">{{ $message }}</span>
                    @enderror
                </div>

                <button type="submit" class="btn btn-primary">Kirim Laporan</button>
            </form>
        </div>
    </div>

    <div class="card">
        <div class="card-header">
            <h3 class="card-title">Riwayat Laporan Anda</h3>
        </div>
        <div class="card-body" style="padding: 0;">
            <div class="table-responsive">
                <table class="table">
                    <thead>
                        <tr>
                            <th>Kode</th>
                            <th>Ruangan &amp; Fasilitas</th>
                            <th>Kendala</th>
                            <th>Status</th>
                            <th>Tanggal</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($reports as $report)
                            <tr>
                                <td><strong>{{ $report->code }}</strong></td>
                                <td>
                                    {{ $report->room->name }}<br>
                                    <small style="color: var(--color-secondary); font-weight: 600;">{{ $report->facility?->name ?? 'Fasilitas umum' }}</small>
                                </td>
                                <td>{{ $report->description }}</td>
                                <td><span class="badge {{ $report->status->badgeClass() }}">{{ $report->status->label() }}</span></td>
                                <td>{{ $report->created_at->format('d/m/Y') }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5">
                                    <div class="empty-state">Anda belum pernah mengirim laporan fasilitas.</div>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endsection
