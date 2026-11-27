@extends('layouts.dashboard')

@section('title', 'Cari Ruangan - Pemesanan Ruang Diskusi')

@section('content')
    <div class="card" style="border-top: 4px solid var(--color-secondary);">
        <div class="card-body">
            <h3 style="font-size: 1.15rem; font-weight: 700; margin-bottom: 1.25rem; color: var(--color-secondary);">
                Filter &amp; Cari Ruang Diskusi
            </h3>
            <div class="form-row">
                <div class="form-group" style="margin-bottom: 0;">
                    <label class="form-label" for="searchInput">Cari Nama Ruangan / Gedung</label>
                    <input type="text" id="searchInput" class="form-control" placeholder="Contoh: Alpha, Gedung TUA..." onkeyup="filterRooms()">
                </div>

                <div class="form-group" style="margin-bottom: 0;">
                    <label class="form-label" for="capacitySelect">Kapasitas Minimum</label>
                    <select id="capacitySelect" class="form-select" onchange="filterRooms()">
                        <option value="0">Semua Kapasitas</option>
                        <option value="6">Minimal 6 Orang</option>
                        <option value="8">Minimal 8 Orang</option>
                        <option value="12">Minimal 12 Orang</option>
                    </select>
                </div>

                <div class="form-group" style="margin-bottom: 0;">
                    <label class="form-label" for="facilitySelect">Fasilitas Khusus</label>
                    <select id="facilitySelect" class="form-select" onchange="filterRooms()">
                        <option value="">Semua Fasilitas</option>
                        @foreach ($facilities as $facility)
                            <option value="{{ $facility->name }}">{{ $facility->name }}</option>
                        @endforeach
                    </select>
                </div>
            </div>
        </div>
    </div>

    <div class="page-heading">
        <div>
            <h2>Daftar Ruang Diskusi Kampus</h2>
            <p>Pilih ruangan untuk melihat detail fasilitas atau melakukan pengecekan ketersediaan.</p>
        </div>
        <span class="badge badge-info" id="roomCountBadge">Menampilkan {{ $rooms->count() }} Ruangan</span>
    </div>

    <div class="room-grid" id="roomGrid">
        @foreach ($rooms as $room)
            <div
                class="room-card"
                data-name="{{ strtolower($room->name) }}"
                data-location="{{ strtolower($room->location) }}"
                data-capacity="{{ $room->capacity }}"
                data-facilities="{{ $room->facilities->pluck('name')->implode('|') }}"
            >
                <div class="room-img-placeholder">
                    <div style="text-align: center;">
                        <div style="font-size: 2rem; color: var(--color-secondary); font-weight: 800; margin-bottom: 4px;">TEL-U</div>
                        <span style="font-size: 0.78rem; font-weight: 600; letter-spacing: 0.5px;">RUANG DISKUSI</span>
                    </div>
                    <span class="room-capacity-tag">{{ $room->capacity }} Orang</span>
                </div>
                <div class="room-content">
                    <h3 class="room-title">{{ $room->name }}</h3>
                    <div class="room-location">{{ $room->location }}</div>
                    <p style="font-size: 0.88rem; color: var(--text-muted); margin-bottom: 1rem; line-height: 1.5;">{{ $room->description }}</p>

                    <div class="room-facilities">
                        @foreach ($room->facilities as $facility)
                            <span class="facility-tag">✓ {{ $facility->name }}</span>
                        @endforeach
                    </div>

                    <div class="room-footer">
                        <span class="badge {{ $room->status->badgeClass() }}">{{ $room->status->label() }}</span>
                        @if ($room->status === \App\Enums\RoomStatus::Tersedia)
                            <button
                                type="button"
                                class="btn btn-primary btn-sm"
                                data-room-id="{{ $room->id }}"
                                data-room-name="{{ $room->name }}"
                                onclick="openBookingModal(this)"
                            >
                                Pesan Ruangan
                            </button>
                        @else
                            <button type="button" class="btn btn-secondary btn-sm" disabled>Sedang Perbaikan</button>
                        @endif
                    </div>
                </div>
            </div>
        @endforeach
    </div>

    <div class="empty-state" id="roomEmptyState" style="display: none; background: #ffffff; border-radius: 8px;">
        Tidak ada ruangan yang sesuai filter.
    </div>
@endsection

@push('modals')
    <div class="modal-backdrop" id="bookingModal">
        <div class="modal-card">
            <div class="modal-header">
                <h3 id="modalRoomTitle">Form Pemesanan Ruang Diskusi</h3>
                <button type="button" class="modal-close" onclick="closeModal('bookingModal')">&times;</button>
            </div>
            <form id="bookingForm" method="POST" action="{{ route('mahasiswa.bookings.store') }}">
                @csrf
                <input type="hidden" name="room_id" id="bookingRoomId">

                <div class="modal-body">
                    <div class="form-group">
                        <label class="form-label">Nama Pemesan (Mahasiswa)</label>
                        <input type="text" class="form-control" value="{{ auth()->user()->name }}" readonly style="background-color: #f1f5f9;">
                    </div>

                    <div class="form-row">
                        <div class="form-group">
                            <label class="form-label" for="bookingTanggal">Tanggal Pemesanan</label>
                            <input type="date" id="bookingTanggal" name="tanggal" class="form-control" required onchange="runAjaxCheck()">
                        </div>
                        <div class="form-group">
                            <label class="form-label" for="bookingJamMulai">Jam Mulai</label>
                            <input type="time" id="bookingJamMulai" name="jam_mulai" class="form-control" required value="09:00" onchange="runAjaxCheck()">
                        </div>
                    </div>

                    <div class="form-group">
                        <label class="form-label" for="bookingJamSelesai">Jam Selesai</label>
                        <input type="time" id="bookingJamSelesai" name="jam_selesai" class="form-control" required value="11:00" onchange="runAjaxCheck()">
                    </div>

                    <div id="ajaxCheckStatus" style="margin-bottom: 1.25rem;">
                        <div class="badge badge-info" style="width: 100%; padding: 10px; display: block;">Memasukkan tanggal dan jam akan mengecek ketersediaan via AJAX.</div>
                    </div>
                </div>

                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" onclick="closeModal('bookingModal')">Batal</button>
                    <button type="submit" id="btnSubmitBooking" class="btn btn-primary">Kirim Permohonan Booking</button>
                </div>
            </form>
        </div>
    </div>
@endpush

@push('scripts')
    <script>
        document.getElementById('bookingTanggal').value = new Date().toISOString().split('T')[0];

        function filterRooms() {
            const search = document.getElementById('searchInput').value.toLowerCase();
            const capacity = parseInt(document.getElementById('capacitySelect').value, 10);
            const facility = document.getElementById('facilitySelect').value;
            const cards = document.querySelectorAll('#roomGrid .room-card');

            let visible = 0;

            cards.forEach(function (card) {
                const matchSearch = card.dataset.name.includes(search) || card.dataset.location.includes(search);
                const matchCapacity = parseInt(card.dataset.capacity, 10) >= capacity;
                const matchFacility = facility === '' || card.dataset.facilities.split('|').includes(facility);

                if (matchSearch && matchCapacity && matchFacility) {
                    card.style.display = '';
                    visible++;
                } else {
                    card.style.display = 'none';
                }
            });

            document.getElementById('roomCountBadge').innerText = 'Menampilkan ' + visible + ' Ruangan';
            document.getElementById('roomEmptyState').style.display = visible === 0 ? 'block' : 'none';
        }

        function openBookingModal(button) {
            document.getElementById('modalRoomTitle').innerText = 'Pesan ' + button.dataset.roomName;
            document.getElementById('bookingRoomId').value = button.dataset.roomId;
            openModal('bookingModal');
            runAjaxCheck();
        }

        async function runAjaxCheck() {
            const roomId = document.getElementById('bookingRoomId').value;
            const tanggal = document.getElementById('bookingTanggal').value;
            const jamMulai = document.getElementById('bookingJamMulai').value;
            const jamSelesai = document.getElementById('bookingJamSelesai').value;
            const statusDiv = document.getElementById('ajaxCheckStatus');
            const btnSubmit = document.getElementById('btnSubmitBooking');

            if (!roomId || !tanggal || !jamMulai || !jamSelesai) {
                return;
            }

            statusDiv.innerHTML = '<div class="badge badge-info" style="width: 100%; padding: 10px; display: block;">Memeriksa ketersediaan jadwal via AJAX...</div>';
            btnSubmit.disabled = true;

            try {
                const result = await checkAvailability({
                    roomId: roomId,
                    tanggal: tanggal,
                    jamMulai: jamMulai,
                    jamSelesai: jamSelesai,
                });

                if (result.available) {
                    statusDiv.innerHTML = '<div class="badge badge-success" style="width: 100%; padding: 10px; display: block;"><strong>' + result.message + '</strong></div>';
                    btnSubmit.disabled = false;
                } else {
                    statusDiv.innerHTML = '<div class="badge badge-danger" style="width: 100%; padding: 10px; display: block;"><strong>' + result.message + '</strong></div>';
                    btnSubmit.disabled = true;
                }
            } catch (error) {
                statusDiv.innerHTML = '<div class="badge badge-danger" style="width: 100%; padding: 10px; display: block;">' + error.message + '</div>';
                btnSubmit.disabled = true;
            }
        }
    </script>
@endpush
