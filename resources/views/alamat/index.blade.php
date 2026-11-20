<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Alamat Pengiriman</title>
    <link rel="stylesheet" href="{{ asset('public/css/style.css') }}">
</head>
<body>
    <div class="container">
        <div class="header">
            <div>
                <h1>Alamat Pengiriman</h1>
                <p>Kelola alamat yang digunakan untuk pengiriman pesanan.</p>
            </div>
            <a href="{{ route('profil.index') }}" class="btn-secondary">← Kembali ke Profil</a>
        </div>

        <div class="card">
            <div class="card-title address-title">
                <div>
                    <h2>Direktori Alamat</h2>
                    <p>Daftar alamat pengiriman pelanggan.</p>
                </div>
                <a href="{{ route('alamat.form') }}" class="btn-primary">+ Tambah Alamat</a>
            </div>

            <div class="table-wrapper">
                <table>
                    <thead>
                        <tr>
                            <th>Label</th>
                            <th>Nama Penerima</th>
                            <th>Alamat</th>
                            <th>Kota</th>
                            <th>Provinsi</th>
                            <th>Kode Pos</th>
                            <th>No. HP</th>
                            <th>Status</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                    @foreach ($data as $a)
                        <tr>
                            <td><span class="label-alamat">{{ $a->label }}</span></td>
                            <td>{{ $a->nama_penerima }}</td>
                            <td>{{ $a->alamat_lengkap }}</td>
                            <td>{{ $a->kota }}</td>
                            <td>{{ $a->provinsi }}</td>
                            <td>{{ $a->kode_pos }}</td>
                            <td>{{ $a->no_hp }}</td>
                            <td>
                                @if ($a->is_utama == 1)
                                    <span class="badge utama">Utama</span>
                                @else
                                    <span class="badge cadangan">Cadangan</span>
                                @endif
                            </td>
                            <td>
                                <div class="action-buttons">
                                    <a href="{{ route('alamat.form', $a->id) }}" class="btn-edit">Ubah</a>
                                    @if ($a->is_utama == 0)
                                        <a href="{{ route('alamat.utama', $a->id) }}" class="btn-edit">Jadikan Utama</a>
                                    @endif
                                    <a href="{{ route('alamat.hapus', $a->id) }}" class="btn-delete" onclick="return confirm('Yakin hapus alamat ini?')">Hapus</a>
                                </div>
                            </td>
                        </tr>
                    @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</body>
</html>