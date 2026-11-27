@extends('layouts.dashboard')

@section('title', 'Manajemen User - Panel Administrator')

@section('content')
    <div class="stats-grid">
        <div class="stat-card">
            <div class="stat-title">Total User</div>
            <div class="stat-value">{{ $stats['total'] }}</div>
            <span style="font-size: 0.8rem; color: var(--text-muted);">Semua role</span>
        </div>

        <div class="stat-card">
            <div class="stat-title">Mahasiswa</div>
            <div class="stat-value" style="color: #075985;">{{ $stats['mahasiswa'] }}</div>
            <span style="font-size: 0.8rem; color: var(--text-muted);">Akun aktif</span>
        </div>

        <div class="stat-card">
            <div class="stat-title">Pengelola</div>
            <div class="stat-value" style="color: #854d0e;">{{ $stats['pengelola'] }}</div>
            <span style="font-size: 0.8rem; color: var(--text-muted);">Staff pengelola</span>
        </div>

        <div class="stat-card">
            <div class="stat-title">Administrator</div>
            <div class="stat-value" style="color: var(--color-secondary);">{{ $stats['admin'] }}</div>
            <span style="font-size: 0.8rem; color: var(--text-muted);">Super admin</span>
        </div>
    </div>

    <div class="card">
        <div class="card-header">
            <h3 class="card-title">Daftar Akun Pengguna</h3>
            <button type="button" class="btn btn-primary btn-sm" onclick="openAddUserModal()">+ Tambah User</button>
        </div>
        <div class="card-body" style="padding: 0;">
            <div class="table-responsive">
                <table class="table">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Nama Lengkap</th>
                            <th>Email</th>
                            <th>Level Role</th>
                            <th>Aksi Admin</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($users as $user)
                            <tr>
                                <td><strong>{{ $user->id }}</strong></td>
                                <td>{{ $user->name }}</td>
                                <td>{{ $user->email }}</td>
                                <td><span class="badge {{ $user->role->badgeClass() }}">{{ $user->role->label() }}</span></td>
                                <td>
                                    <div class="action-buttons">
                                        <button
                                            type="button"
                                            class="btn btn-primary btn-sm"
                                            data-action="{{ route('admin.users.update', $user) }}"
                                            data-name="{{ $user->name }}"
                                            data-email="{{ $user->email }}"
                                            data-role="{{ $user->role->value }}"
                                            onclick="openEditUserModal(this)"
                                        >
                                            Edit
                                        </button>
                                        <form method="POST" action="{{ route('admin.users.destroy', $user) }}" onsubmit="return confirm('Yakin ingin menghapus user {{ $user->name }}?');">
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
                                    <div class="empty-state">Belum ada user terdaftar.</div>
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
    <div class="modal-backdrop" id="userModal">
        <div class="modal-card">
            <div class="modal-header">
                <h3 id="userModalTitle">Tambah User Baru</h3>
                <button type="button" class="modal-close" onclick="closeModal('userModal')">&times;</button>
            </div>
            <form id="userForm" method="POST" action="{{ route('admin.users.store') }}">
                @csrf
                <input type="hidden" name="_method" id="userFormMethod" value="POST">

                <div class="modal-body">
                    <div class="form-group">
                        <label class="form-label" for="userName">Nama Lengkap</label>
                        <input type="text" class="form-control" id="userName" name="name" required>
                    </div>

                    <div class="form-group">
                        <label class="form-label" for="userEmail">Email</label>
                        <input type="email" class="form-control" id="userEmail" name="email" required>
                    </div>

                    <div class="form-group">
                        <label class="form-label" for="userRole">Level Role</label>
                        <select class="form-select" id="userRole" name="role" required>
                            <option value="">Pilih Role</option>
                            <option value="mahasiswa">Mahasiswa</option>
                            <option value="pengelola">Pengelola</option>
                            <option value="admin">Administrator</option>
                        </select>
                    </div>

                    <div class="form-group">
                        <label class="form-label" for="userPassword">Password</label>
                        <input type="password" class="form-control" id="userPassword" name="password" placeholder="Masukkan password">
                        <span class="form-hint" id="userPasswordHint">Wajib diisi untuk user baru.</span>
                    </div>
                </div>

                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" onclick="closeModal('userModal')">Batal</button>
                    <button type="submit" class="btn btn-primary">Simpan</button>
                </div>
            </form>
        </div>
    </div>
@endpush

@push('scripts')
    <script>
        function openAddUserModal() {
            const form = document.getElementById('userForm');

            form.reset();
            form.action = @js(route('admin.users.store'));
            document.getElementById('userFormMethod').value = 'POST';
            document.getElementById('userModalTitle').innerText = 'Tambah User Baru';
            document.getElementById('userPassword').placeholder = 'Masukkan password';
            document.getElementById('userPasswordHint').innerText = 'Wajib diisi untuk user baru.';

            openModal('userModal');
        }

        function openEditUserModal(button) {
            const form = document.getElementById('userForm');

            form.action = button.dataset.action;
            document.getElementById('userFormMethod').value = 'PUT';
            document.getElementById('userModalTitle').innerText = 'Edit User';
            document.getElementById('userName').value = button.dataset.name;
            document.getElementById('userEmail').value = button.dataset.email;
            document.getElementById('userRole').value = button.dataset.role;
            document.getElementById('userPassword').value = '';
            document.getElementById('userPassword').placeholder = 'Kosongkan jika tidak ingin mengubah';
            document.getElementById('userPasswordHint').innerText = 'Kosongkan jika tidak ingin mengubah password.';

            openModal('userModal');
        }
    </script>
@endpush
