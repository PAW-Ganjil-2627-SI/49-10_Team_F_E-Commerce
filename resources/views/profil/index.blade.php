<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Profil Saya - Ciganitri Store</title>
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
    <style>
        .alert-success {
            background: #e6f4ea;
            color: #137333;
            border: 1px solid #b7e1c4;
            padding: 12px 16px;
            border-radius: 8px;
            margin-bottom: 20px;
            font-size: 14px;
            font-weight: 600;
        }
        .alert-error {
            background: #fce8e6;
            color: #c5221f;
            border: 1px solid #f5c2be;
            padding: 12px 16px;
            border-radius: 8px;
            margin-bottom: 20px;
            font-size: 14px;
        }
        .profile-card-main {
            margin-bottom: 24px;
        }
        .profile-top-row {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 16px;
            flex-wrap: wrap;
            margin-bottom: 20px;
            padding-bottom: 18px;
            border-bottom: 1px solid #f0e8e2;
        }
        .profile-avatar-box {
            display: flex;
            align-items: center;
            gap: 18px;
        }
        .avatar-circle {
            width: 68px;
            height: 68px;
            border-radius: 50%;
            background: #3b2921;
            color: #ffffff;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 26px;
            font-weight: bold;
            flex-shrink: 0;
        }
        .info-list {
            display: flex;
            flex-direction: column;
            gap: 14px;
            margin-bottom: 18px;
        }
        .info-row {
            display: flex;
            flex-direction: column;
            gap: 4px;
            padding-bottom: 10px;
            border-bottom: 1px solid #f7f2ee;
        }
        .info-row:last-child {
            border-bottom: none;
            padding-bottom: 0;
        }
        .info-label {
            font-size: 12px;
            text-transform: uppercase;
            letter-spacing: 0.4px;
            color: #88766c;
            font-weight: 600;
        }
        .info-value {
            font-size: 15px;
            color: #3b2921;
            font-weight: 500;
        }
        .profile-card-actions {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 10px;
            flex-wrap: wrap;
            padding-top: 14px;
            border-top: 1px solid #f0e8e2;
        }
        .profile-password-actions {
            display: flex;
            gap: 10px;
            flex-wrap: wrap;
        }
        .btn-katalog {
            display: inline-block;
            background: #f3ebe4;
            color: #3b2921;
            border: 1px solid #d8c4b6;
            padding: 10px 16px;
            border-radius: 6px;
            font-size: 14px;
            font-weight: 600;
            text-decoration: none;
            cursor: pointer;
            transition: background 0.2s ease;
        }
        .btn-katalog:hover {
            background: #e7d9cd;
        }
        .btn-edit-profil {
            display: inline-block;
            background: #3b2921;
            color: #ffffff;
            border: 1px solid #3b2921;
            padding: 10px 16px;
            border-radius: 6px;
            font-size: 14px;
            font-weight: 600;
            text-decoration: none;
            cursor: pointer;
            transition: background 0.2s ease;
        }
        .btn-edit-profil:hover {
            background: #271a14;
        }
        .btn-ubah-password {
            display: inline-block;
            background: #9c4a2a;
            color: #ffffff;
            border: 1px solid #9c4a2a;
            padding: 10px 16px;
            border-radius: 6px;
            font-size: 14px;
            font-weight: 600;
            text-decoration: none;
            cursor: pointer;
            transition: background 0.2s ease;
        }
        .btn-ubah-password:hover {
            background: #7d391f;
        }
        .btn-simpan-password {
            display: inline-block;
            background: #241610;
            color: #ffffff;
            border: 1px solid #241610;
            padding: 10px 16px;
            border-radius: 6px;
            font-size: 14px;
            font-weight: 600;
            text-decoration: none;
            cursor: pointer;
            transition: background 0.2s ease;
        }
        .btn-simpan-password:hover {
            background: #150c08;
        }
        .btn-logout {
            display: inline-block;
            background: #b3261e;
            color: #ffffff;
            border: 1px solid #b3261e;
            padding: 10px 16px;
            border-radius: 6px;
            font-size: 14px;
            font-weight: 600;
            cursor: pointer;
            transition: background 0.2s ease;
        }
        .btn-logout:hover {
            background: #8f1d17;
        }
        .password-form-wrapper {
            margin-top: 18px;
            padding-top: 18px;
            border-top: 1px dashed #d8c4b6;
            max-width: 520px;
        }
        .password-form-wrapper h3 {
            margin-bottom: 12px;
            font-size: 16px;
            color: #3b2921;
        }
        .password-field {
            display: flex;
            flex-direction: column;
            gap: 6px;
            margin-bottom: 14px;
        }
        .password-input {
            width: 100%;
            padding: 10px 14px;
            border: 1px solid #d8c4b6;
            border-radius: 6px;
            font-size: 14px;
            background: #faf8f6;
            box-sizing: border-box;
        }
        .password-form-actions {
            display: flex;
            gap: 10px;
            flex-wrap: wrap;
            margin-top: 14px;
        }
        .address-box {
            background: #faf8f5;
            border: 1px solid #ebdcd2;
            border-radius: 8px;
            padding: 16px;
        }
        .header-actions {
            display: flex;
            gap: 10px;
            flex-wrap: wrap;
        }
        .kelola-actions {
            display: flex;
            gap: 10px;
            flex-wrap: wrap;
            margin-top: 16px;
        }
        .btn-login-admin {
            display: inline-block;
            background: #3b2921;
            color: #ffffff;
            border: 1px solid #3b2921;
            padding: 10px 16px;
            border-radius: 6px;
            font-size: 14px;
            font-weight: 600;
            text-decoration: none;
            transition: background 0.2s ease;
        }
        .btn-login-admin:hover {
            background: #271a14;
        }
        .btn-kelola-voucher {
            display: inline-block;
            background: #9c4a2a;
            color: #ffffff;
            border: 1px solid #9c4a2a;
            padding: 10px 16px;
            border-radius: 6px;
            font-size: 14px;
            font-weight: 600;
            text-decoration: none;
            transition: background 0.2s ease;
        }
        .btn-kelola-voucher:hover {
            background: #7d391f;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <div>
                <h1>Profil Saya</h1>
                <p>Kelola informasi akun, keamanan password, dan alamat pengiriman yang sedang dipakai.</p>
            </div>
            <div class="header-actions">
                <a href="{{ route('katalog') }}" class="btn-katalog">← Kembali ke Katalog</a>
            </div>
        </div>

        @if (session('success'))
            <div class="alert-success">{{ session('success') }}</div>
        @endif

        @if ($errors->any())
            <div class="alert-error">
                @foreach ($errors->all() as $error)
                    <div>{{ $error }}</div>
                @endforeach
            </div>
        @endif

        <div class="card profile-card-main">
            <div class="profile-top-row">
                <div class="profile-avatar-box">
                    <div class="avatar-circle">
                        {{ strtoupper(substr($user->name ?? 'U', 0, 1)) }}
                    </div>
                    <div>
                        <h2>{{ $user->name }}</h2>
                        <p>{{ $user->email }}</p>
                    </div>
                </div>

                <a href="{{ route('profil.edit', auth()->id()) }}" class="btn-edit-profil">Edit Profil</a>
            </div>

            <div class="info-list">
                <div class="info-row">
                    <span class="info-label">Nama Lengkap</span>
                    <span class="info-value">{{ $user->name }}</span>
                </div>

                <div class="info-row">
                    <span class="info-label">Alamat Email</span>
                    <span class="info-value">{{ $user->email }}</span>
                </div>

                <div class="info-row">
                    <span class="info-label">Nomor Telepon / WhatsApp</span>
                    <span class="info-value">{{ $user->phone ?: 'Belum diatur' }}</span>
                </div>

                <div class="info-row">
                    <span class="info-label">Terdaftar Sejak</span>
                    <span class="info-value">{{ optional($user->created_at)->translatedFormat('d F Y') ?? '-' }}</span>
                </div>

                <div class="info-row">
                    <span class="info-label">Bio / Catatan Profil</span>
                    <span class="info-value">{{ $user->bio ?: 'Belum ada bio.' }}</span>
                </div>
            </div>

            @php
                $openPasswordForm = $errors->has('current_password') || $errors->has('password') || $errors->has('password_confirmation');
            @endphp

            <div class="profile-card-actions">
                <div class="profile-password-actions">
                    <button type="button" id="togglePasswordBtn" class="btn-ubah-password" onclick="togglePasswordForm()">
                        {{ $openPasswordForm ? 'Tutup Form Password' : 'Ubah Password' }}
                    </button>
                </div>

                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button type="submit" class="btn-logout">Logout</button>
                </form>
            </div>

            <div id="passwordFormWrapper" class="password-form-wrapper" style="{{ $openPasswordForm ? '' : 'display:none;' }}">
                <h3>Ubah Password</h3>
                <form action="{{ route('profil.password') }}" method="POST">
                    @csrf
                    @method('PUT')

                    <div class="password-field">
                        <label for="current_password">Password Saat Ini</label>
                        <input type="password" id="current_password" name="current_password" class="password-input" required>
                    </div>

                    <div class="password-field">
                        <label for="password">Password Baru</label>
                        <input type="password" id="password" name="password" class="password-input" placeholder="Minimal 8 karakter" required>
                    </div>

                    <div class="password-field">
                        <label for="password_confirmation">Konfirmasi Password Baru</label>
                        <input type="password" id="password_confirmation" name="password_confirmation" class="password-input" placeholder="Ulangi password baru" required>
                    </div>

                    <div class="password-form-actions">
                        <button type="submit" class="btn-simpan-password">Simpan Password Baru</button>
                        <button type="button" class="btn-katalog" onclick="togglePasswordForm()">Batal</button>
                    </div>
                </form>
            </div>
        </div>

        <div class="card">
            <div class="card-title">
                <div>
                    <h2>Alamat yang Sedang Dipakai</h2>
                    <p>Informasi alamat pengiriman utama yang aktif digunakan pada akun Anda.</p>
                </div>
                <a href="{{ route('alamat.index') }}" class="btn-edit-profil">Daftar Alamat</a>
            </div>

            @if ($alamatUtama)
                <div class="address-box">
                    <div style="display:flex;justify-content:space-between;align-items:center;gap:10px;margin-bottom:8px;flex-wrap:wrap;">
                        <div>
                            <span class="label-alamat">{{ $alamatUtama->label }}</span>
                            <strong>{{ $alamatUtama->nama_penerima }}</strong>
                            <span>({{ $alamatUtama->no_hp }})</span>
                        </div>
                        <span class="badge utama">Sedang Dipakai</span>
                    </div>
                    <p>
                        {{ $alamatUtama->alamat_lengkap }}, {{ $alamatUtama->kota }}, {{ $alamatUtama->provinsi }} {{ $alamatUtama->kode_pos }}
                    </p>
                </div>
            @else
                <p>Belum ada alamat yang sedang dipakai.</p>
            @endif
        </div>

        <div class="card">
            <div class="card-title">
                <div>
                    <h2>Kelola E-Commerce</h2>
                    <p>Akses halaman admin dan pengelolaan voucher toko.</p>
                </div>
            </div>

            <div class="kelola-actions">
                <a href="{{ route('produk.index') }}" class="btn-login-admin">Kelola Produk</a>
                <a href="{{ route('vouchers.index') }}" class="btn-kelola-voucher">Kelola Voucher</a>
                <a href="{{ route('ekspedisi.index') }}" class="btn-kelola-voucher">ekspedisi</a>
            </div>
        </div>
    </div>

    <script>
        function togglePasswordForm() {
            const wrapper = document.getElementById('passwordFormWrapper');
            const btn = document.getElementById('togglePasswordBtn');
            const isHidden = wrapper.style.display === 'none' || wrapper.style.display === '';

            if (isHidden) {
                wrapper.style.display = 'block';
                btn.textContent = 'Tutup Form Password';
            } else {
                wrapper.style.display = 'none';
                btn.textContent = 'Ubah Password';
            }
        }
    </script>
</body>
</html>