@extends('layouts.auth')

@section('title', 'Login - Pemesanan Ruang Diskusi Telkom University')

@section('content')
    <div class="login-wrapper">
        <div class="auth-content">
            <h1>Masuk ke Portal <span style="color: var(--color-secondary);">Pemesanan Ruangan</span></h1>
            <p>
                Akses sistem booking ruang diskusi Telkom University Jakarta. Kelola pemesanan, verifikasi, dan laporan fasilitas dengan mudah.
            </p>

            <div class="auth-features">
                <div class="auth-feature">
                    <div class="auth-feature-icon">
                        <svg style="width:24px;height:24px;fill:currentColor;" viewBox="0 0 24 24"><path d="M11.99 2C6.47 2 2 6.48 2 12s4.47 10 9.99 10C17.52 22 22 17.52 22 12S17.52 2 11.99 2zM12 20c-4.42 0-8-3.58-8-8s3.58-8 8-8 8 3.58 8 8-3.58 8-8 8zm.5-13H11v6l5.25 3.15.75-1.23-4.5-2.67z"/></svg>
                    </div>
                    <div class="auth-feature-text">
                        <h4>Cek Real-Time</h4>
                        <p>Pengecekan ketersediaan ruangan langsung via AJAX tanpa delay.</p>
                    </div>
                </div>

                <div class="auth-feature">
                    <div class="auth-feature-icon">
                        <svg style="width:24px;height:24px;fill:currentColor;" viewBox="0 0 24 24"><path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm-2 15l-5-5 1.41-1.41L10 14.17l7.59-7.59L19 8l-9 9z"/></svg>
                    </div>
                    <div class="auth-feature-text">
                        <h4>Multi-Role System</h4>
                        <p>Mahasiswa, Pengelola, dan Admin dengan akses fitur berbeda.</p>
                    </div>
                </div>

                <div class="auth-feature">
                    <div class="auth-feature-icon">
                        <svg style="width:24px;height:24px;fill:currentColor;" viewBox="0 0 24 24"><path d="M19 3H5c-1.1 0-2 .9-2 2v14c0 1.1.9 2 2 2h14c1.1 0 2-.9 2-2V5c0-1.1-.9-2-2-2zm-5 14H7v-2h7v2zm3-4H7v-2h10v2zm0-4H7V7h10v2z"/></svg>
                    </div>
                    <div class="auth-feature-text">
                        <h4>Transparansi Penuh</h4>
                        <p>Log aktivitas lengkap dan status pemesanan yang jelas setiap waktu.</p>
                    </div>
                </div>
            </div>
        </div>

        <div class="auth-card">
            <div class="auth-card-header">
                <img src="{{ asset('assets/img/logo-telkom.png') }}" alt="Logo Telkom University">
                <h2>Login Sistem</h2>
                <p>Masuk dengan akun yang sudah terdaftar</p>
            </div>

            <span class="demo-label">Pilih Akun Demo</span>
            <div class="demo-accounts">
                <button type="button" class="demo-account-btn active" data-email="faisa@student.telkomuniversity.ac.id" onclick="fillDemoAccount(this)">Mahasiswa</button>
                <button type="button" class="demo-account-btn" data-email="pengelola@telkomuniversity.ac.id" onclick="fillDemoAccount(this)">Pengelola</button>
                <button type="button" class="demo-account-btn" data-email="admin@telkomuniversity.ac.id" onclick="fillDemoAccount(this)">Admin</button>
            </div>

            <form method="POST" action="{{ route('login') }}">
                @csrf

                <div class="form-group">
                    <label class="form-label" for="email">Email</label>
                    <input
                        type="email"
                        class="form-control"
                        id="email"
                        name="email"
                        value="{{ old('email', 'faisa@student.telkomuniversity.ac.id') }}"
                        placeholder="nama@student.telkomuniversity.ac.id"
                        required
                        autofocus
                    >
                    @error('email')
                        <span class="form-error">{{ $message }}</span>
                    @enderror
                </div>

                <div class="form-group">
                    <label class="form-label" for="password">Password</label>
                    <input
                        type="password"
                        class="form-control"
                        id="password"
                        name="password"
                        placeholder="Masukkan password Anda"
                        required
                    >
                    @error('password')
                        <span class="form-error">{{ $message }}</span>
                    @enderror
                </div>

                <div class="remember-forgot">
                    <label>
                        <input type="checkbox" name="remember" value="1"> Ingat saya
                    </label>
                    <a href="#" onclick="alert('Silakan hubungi administrator kampus jika lupa password.'); return false;">Lupa password?</a>
                </div>

                <button type="submit" class="btn-auth">Masuk Sekarang</button>
            </form>

            <p class="auth-hint">Password akun demo: <strong>password</strong></p>

            <div class="auth-footer">
                Belum memiliki akun? <a href="{{ route('register') }}">Daftar Akun Baru</a>
            </div>
        </div>
    </div>

    <div class="back-link">
        <a href="{{ route('home') }}">← Kembali ke Beranda Utama</a>
    </div>
@endsection

@push('scripts')
    <script>
        function fillDemoAccount(button) {
            document.querySelectorAll('.demo-account-btn').forEach(function (btn) {
                btn.classList.remove('active');
            });

            button.classList.add('active');
            document.getElementById('email').value = button.dataset.email;
            document.getElementById('password').value = 'password';
            document.getElementById('password').focus();
        }
    </script>
@endpush
