<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Profil - Ciganitri Store</title>
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
    <style>
        .alert-error {
            background: #fce8e6;
            color: #c5221f;
            border: 1px solid #f5c2be;
            padding: 12px 16px;
            border-radius: 8px;
            margin-bottom: 20px;
            font-size: 14px;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <div>
                <h1>Edit Profil</h1>
                <p>Perbarui data diri dan informasi kontak akun Anda.</p>
            </div>
            <a href="{{ route('profil.index') }}" class="btn-secondary">← Kembali ke Profil</a>
        </div>

        <div class="card">
            <div class="card-title">
                <div>
                    <h2>Form Informasi Akun</h2>
                    <p>Pastikan email dan nomor telepon aktif agar mudah dihubungi.</p>
                </div>
            </div>

            @if ($errors->any())
                <div class="alert-error">
                    @foreach ($errors->all() as $error)
                        <div>{{ $error }}</div>
                    @endforeach
                </div>
            @endif

            <form action="{{ route('profil.update') }}" method="POST">
                @csrf
                @method('PUT')

                <div class="form-group">
                    <label for="name">Nama Lengkap</label>
                    <input type="text" id="name" name="name" value="{{ old('name', $user->name) }}" required>
                </div>

                <div class="form-group">
                    <label for="email">Email</label>
                    <input type="text" id="email" name="email" value="{{ old('email', $user->email) }}" required>
                </div>

                <div class="form-group">
                    <label for="phone">Nomor Telepon / WhatsApp</label>
                    <input type="text" id="phone" name="phone" value="{{ old('phone', $user->phone) }}" placeholder="Contoh: 081234567890">
                </div>

                <div class="form-group">
                    <label for="bio">Bio / Catatan Profil</label>
                    <textarea id="bio" name="bio" rows="4" placeholder="Ceritakan sedikit tentang profil Anda...">{{ old('bio', $user->bio) }}</textarea>
                </div>

                <div class="form-actions">
                    <button type="submit" class="btn-primary">Simpan Perubahan</button>
                    <a href="{{ route('profil.index') }}" class="btn-secondary">Batal</a>
                </div>
            </form>
        </div>
    </div>
</body>
</html>