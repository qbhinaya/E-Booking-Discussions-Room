@extends('layouts.dashboard')

@section('title', 'CRUD Fasilitas - Panel Administrator')

@section('content')
    <div class="card">
        <div class="card-header">
            <h3 class="card-title">Manajemen Fasilitas Ruang Diskusi</h3>
            <button type="button" class="btn btn-primary btn-sm" onclick="openAddFacilityModal()">+ Tambah Fasilitas</button>
        </div>
        <div class="card-body" style="padding: 0;">
            <div class="table-responsive">
                <table class="table">
                    <thead>
                        <tr>
                            <th>Nama Fasilitas</th>
                            <th>Kategori</th>
                            <th>Deskripsi</th>
                            <th>Status</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($facilities as $facility)
                            <tr>
                                <td><strong>{{ $facility->name }}</strong></td>
                                <td>{{ $facility->category }}</td>
                                <td>{{ $facility->description }}</td>
                                <td><span class="badge {{ $facility->status->badgeClass() }}">{{ $facility->status->label() }}</span></td>
                                <td>
                                    <div class="action-buttons">
                                        <button
                                            type="button"
                                            class="btn btn-primary btn-sm"
                                            data-action="{{ route('admin.facilities.update', $facility) }}"
                                            data-name="{{ $facility->name }}"
                                            data-category="{{ $facility->category }}"
                                            data-description="{{ $facility->description }}"
                                            data-status="{{ $facility->status->value }}"
                                            onclick="openEditFacilityModal(this)"
                                        >
                                            Edit
                                        </button>
                                        <form method="POST" action="{{ route('admin.facilities.destroy', $facility) }}" onsubmit="return confirm('Yakin ingin menghapus fasilitas {{ $facility->name }}?');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-danger btn-sm">Hapus</button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5">
                                    <div class="empty-state">Belum ada data fasilitas.</div>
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
    <div class="modal-backdrop" id="facilityModal">
        <div class="modal-card">
            <div class="modal-header">
                <h3 id="facilityModalTitle">Tambah Fasilitas Baru</h3>
                <button type="button" class="modal-close" onclick="closeModal('facilityModal')">&times;</button>
            </div>
            <form id="facilityForm" method="POST" action="{{ route('admin.facilities.store') }}">
                @csrf
                <input type="hidden" name="_method" id="facilityFormMethod" value="POST">

                <div class="modal-body">
                    <div class="form-group">
                        <label class="form-label" for="facilityName">Nama Fasilitas</label>
                        <input type="text" class="form-control" id="facilityName" name="name" required>
                    </div>

                    <div class="form-group">
                        <label class="form-label" for="facilityCategory">Kategori</label>
                        <select class="form-select" id="facilityCategory" name="category" required>
                            <option value="">Pilih Kategori</option>
                            <option value="Teknologi Presentasi">Teknologi Presentasi</option>
                            <option value="Pendingin Ruangan">Pendingin Ruangan</option>
                            <option value="Alat Tulis">Alat Tulis</option>
                            <option value="Konektivitas">Konektivitas</option>
                            <option value="Audio">Audio</option>
                            <option value="Kelistrikan">Kelistrikan</option>
                            <option value="Lainnya">Lainnya</option>
                        </select>
                    </div>

                    <div class="form-group">
                        <label class="form-label" for="facilityDescription">Deskripsi</label>
                        <textarea class="form-control" id="facilityDescription" name="description" rows="3" required></textarea>
                    </div>

                    <div class="form-group">
                        <label class="form-label" for="facilityStatus">Status</label>
                        <select class="form-select" id="facilityStatus" name="status" required>
                            <option value="tersedia">Tersedia</option>
                            <option value="tidak_tersedia">Tidak Tersedia</option>
                        </select>
                    </div>
                </div>

                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" onclick="closeModal('facilityModal')">Batal</button>
                    <button type="submit" class="btn btn-primary">Simpan</button>
                </div>
            </form>
        </div>
    </div>
@endpush

@push('scripts')
    <script>
        function openAddFacilityModal() {
            const form = document.getElementById('facilityForm');

            form.reset();
            form.action = @js(route('admin.facilities.store'));
            document.getElementById('facilityFormMethod').value = 'POST';
            document.getElementById('facilityModalTitle').innerText = 'Tambah Fasilitas Baru';

            openModal('facilityModal');
        }

        function openEditFacilityModal(button) {
            const form = document.getElementById('facilityForm');

            form.action = button.dataset.action;
            document.getElementById('facilityFormMethod').value = 'PUT';
            document.getElementById('facilityModalTitle').innerText = 'Edit Fasilitas';
            document.getElementById('facilityName').value = button.dataset.name;
            document.getElementById('facilityCategory').value = button.dataset.category;
            document.getElementById('facilityDescription').value = button.dataset.description;
            document.getElementById('facilityStatus').value = button.dataset.status;

            openModal('facilityModal');
        }
    </script>
@endpush
