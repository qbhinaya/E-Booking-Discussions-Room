@extends('layouts.auth')

@section('title', 'Registrasi Mahasiswa - Telkom University')

@section('content')
    <div class="register-wrapper">
        <div class="auth-content">
            <h1>Buat Akun Mahasiswa <span style="color: var(--color-secondary);">Baru</span></h1>
            <p>
                Daftar untuk mengakses portal pemesanan ruang diskusi Telkom University Jakarta dan nikmati kemudahan booking fasilitas.
            </p>

            <div class="auth-steps">
                <div class="auth-step">
                    <div class="auth-step-number">1</div>
                    <div class="auth-step-text">
                        <h4>Isi Data Pribadi</h4>
                        <p>Lengkapi nama lengkap Anda dengan benar sesuai data akademik.</p>
                    </div>
                </div>

                <div class="auth-step">
                    <div class="auth-step-number">2</div>
                    <div class="auth-step-text">
                        <h4>Email & Password</h4>
                        <p>Gunakan email student Telkom University dan buat password yang kuat.</p>
                    </div>
                </div>

                <div class="auth-step">
                    <div class="auth-step-number">3</div>
                    <div class="auth-step-text">
                        <h4>Aktivasi Akun</h4>
                        <p>Akun mahasiswa langsung aktif setelah formulir registrasi dikirim.</p>
                    </div>
                </div>

                <div class="auth-step">
                    <div class="auth-step-number">4</div>
                    <div class="auth-step-text">
                        <h4>Mulai Pesan</h4>
                        <p>Login dan mulai booking ruang diskusi yang Anda butuhkan untuk belajar.</p>
                    </div>
                </div>
            </div>
        </div>

        <div class="auth-card">
            <div class="auth-card-header">
                <img src="{{ asset('assets/img/logo-telkom.png') }}" alt="Logo Telkom University">
                <h2>Registrasi Akun</h2>
                <p>Lengkapi formulir untuk membuat akun mahasiswa baru</p>
            </div>

            <form method="POST" action="{{ route('register') }}">
                @csrf

                <div class="form-group">
                    <label class="form-label" for="name">Nama Lengkap Mahasiswa</label>
                    <input
                        type="text"
                        class="form-control"
                        id="name"
                        name="name"
                        value="{{ old('name') }}"
                        placeholder="Contoh: Faisa Abhinaya"
                        required
                        autofocus
                    >
                    @error('name')
                        <span class="form-error">{{ $message }}</span>
                    @enderror
                </div>

                <div class="form-group">
                    <label class="form-label" for="email">Email Student Telkom University</label>
                    <input
                        type="email"
                        class="form-control"
                        id="email"
                        name="email"
                        value="{{ old('email') }}"
                        placeholder="nama.mahasiswa@student.telkomuniversity.ac.id"
                        required
                    >
                    @error('email')
                        <span class="form-error">{{ $message }}</span>
                    @enderror
                </div>

                <div class="form-row">
                    <div class="form-group">
                        <label class="form-label" for="password">Password</label>
                        <input type="password" class="form-control" id="password" name="password" placeholder="Minimal 8 karakter" required>
                        @error('password')
                            <span class="form-error">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label class="form-label" for="password_confirmation">Konfirmasi Password</label>
                        <input type="password" class="form-control" id="password_confirmation" name="password_confirmation" placeholder="Ulangi password" required>
                    </div>
                </div>

                <div class="password-requirements">
                    <strong style="color: var(--text-dark);">Persyaratan Password:</strong>
                    <ul style="margin: 0.5rem 0 0 0; color: var(--text-muted);">
                        <li>Minimal 8 karakter</li>
                        <li>Gunakan kombinasi huruf besar, kecil, dan angka</li>
                        <li>Jangan gunakan identitas pribadi</li>
                    </ul>
                </div>

                <button type="submit" class="btn-auth" style="margin-top: 1rem;">Daftar Sekarang</button>
            </form>

            <div class="auth-footer">
                Sudah memiliki akun? <a href="{{ route('login') }}">Masuk di Sini</a>
            </div>
        </div>
    </div>

    <div class="back-link">
        <a href="{{ route('home') }}">← Kembali ke Beranda Utama</a>
    </div>
@endsection
