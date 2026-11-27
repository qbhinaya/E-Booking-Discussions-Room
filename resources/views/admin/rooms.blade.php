@extends('layouts.dashboard')

@section('title', 'CRUD Ruangan - Panel Administrator')

@section('content')
    <div class="card">
        <div class="card-header">
            <h3 class="card-title">Manajemen Ruangan Diskusi</h3>
            <button type="button" class="btn btn-primary btn-sm" onclick="openAddRoomModal()">+ Tambah Ruangan</button>
        </div>
        <div class="card-body" style="padding: 0;">
            <div class="table-responsive">
                <table class="table">
                    <thead>
                        <tr>
                            <th>Nama Ruangan</th>
                            <th>Lokasi</th>
                            <th>Kapasitas</th>
                            <th>Fasilitas</th>
                            <th>Status</th>
                            <th>Aksi Admin</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($rooms as $room)
                            <tr>
                                <td><strong>{{ $room->name }}</strong></td>
                                <td>{{ $room->location }}</td>
                                <td>{{ $room->capacity }} Orang</td>
                                <td>{{ $room->facilities->pluck('name')->implode(', ') ?: '-' }}</td>
                                <td><span class="badge {{ $room->status->badgeClass() }}">{{ $room->status->label() }}</span></td>
                                <td>
                                    <div class="action-buttons">
                                        <button
                                            type="button"
                                            class="btn btn-primary btn-sm"
                                            data-action="{{ route('admin.rooms.update', $room) }}"
                                            data-name="{{ $room->name }}"
                                            data-location="{{ $room->location }}"
                                            data-capacity="{{ $room->capacity }}"
                                            data-status="{{ $room->status->value }}"
                                            data-description="{{ $room->description }}"
                                            data-facilities="{{ $room->facilities->pluck('id')->implode(',') }}"
                                            onclick="openEditRoomModal(this)"
                                        >
                                            Edit
                                        </button>
                                        <form method="POST" action="{{ route('admin.rooms.destroy', $room) }}" onsubmit="return confirm('Yakin ingin menghapus ruangan {{ $room->name }}?');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-danger btn-sm">Hapus</button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6">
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

@push('modals')
    <div class="modal-backdrop" id="roomModal">
        <div class="modal-card">
            <div class="modal-header">
                <h3 id="roomModalTitle">Tambah Ruangan Baru</h3>
                <button type="button" class="modal-close" onclick="closeModal('roomModal')">&times;</button>
            </div>
            <form id="roomForm" method="POST" action="{{ route('admin.rooms.store') }}">
                @csrf
                <input type="hidden" name="_method" id="roomFormMethod" value="POST">

                <div class="modal-body">
                    <div class="form-group">
                        <label class="form-label" for="roomName">Nama Ruangan</label>
                        <input type="text" class="form-control" id="roomName" name="name" required>
                    </div>

                    <div class="form-group">
                        <label class="form-label" for="roomLocation">Lokasi</label>
                        <input type="text" class="form-control" id="roomLocation" name="location" required>
                    </div>

                    <div class="form-row">
                        <div class="form-group">
                            <label class="form-label" for="roomCapacity">Kapasitas (Orang)</label>
                            <input type="number" class="form-control" id="roomCapacity" name="capacity" min="1" max="100" required>
                        </div>

                        <div class="form-group">
                            <label class="form-label" for="roomStatus">Status</label>
                            <select class="form-select" id="roomStatus" name="status" required>
                                <option value="tersedia">Tersedia</option>
                                <option value="perbaikan">Perbaikan</option>
                            </select>
                        </div>
                    </div>

                    <div class="form-group">
                        <label class="form-label" for="roomDescription">Deskripsi</label>
                        <textarea class="form-control" id="roomDescription" name="description" rows="3"></textarea>
                    </div>

                    <div class="form-group">
                        <label class="form-label">Fasilitas</label>
                        <div style="display: flex; flex-wrap: wrap; gap: 10px; margin-top: 8px;">
                            @foreach ($facilities as $facility)
                                <label style="display: flex; align-items: center; gap: 5px;">
                                    <input type="checkbox" name="facilities[]" value="{{ $facility->id }}">
                                    {{ $facility->name }}
                                </label>
                            @endforeach
                        </div>
                    </div>
                </div>

                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" onclick="closeModal('roomModal')">Batal</button>
                    <button type="submit" class="btn btn-primary">Simpan</button>
                </div>
            </form>
        </div>
    </div>
@endpush

@push('scripts')
    <script>
        function resetFacilityCheckboxes(selectedIds) {
            document.querySelectorAll('#roomForm input[name="facilities[]"]').forEach(function (checkbox) {
                checkbox.checked = selectedIds.includes(checkbox.value);
            });
        }

        function openAddRoomModal() {
            const form = document.getElementById('roomForm');

            form.reset();
            form.action = @js(route('admin.rooms.store'));
            document.getElementById('roomFormMethod').value = 'POST';
            document.getElementById('roomModalTitle').innerText = 'Tambah Ruangan Baru';
            resetFacilityCheckboxes([]);

            openModal('roomModal');
        }

        function openEditRoomModal(button) {
            const form = document.getElementById('roomForm');
            const selectedFacilities = button.dataset.facilities ? button.dataset.facilities.split(',') : [];

            form.action = button.dataset.action;
            document.getElementById('roomFormMethod').value = 'PUT';
            document.getElementById('roomModalTitle').innerText = 'Edit Ruangan';
            document.getElementById('roomName').value = button.dataset.name;
            document.getElementById('roomLocation').value = button.dataset.location;
            document.getElementById('roomCapacity').value = button.dataset.capacity;
            document.getElementById('roomStatus').value = button.dataset.status;
            document.getElementById('roomDescription').value = button.dataset.description;
            resetFacilityCheckboxes(selectedFacilities);

            openModal('roomModal');
        }
    </script>
@endpush
