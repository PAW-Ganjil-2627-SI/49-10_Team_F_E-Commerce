<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Form Alamat</title>
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>
<body>
    <div class="container">
        <div class="header">
            <div>
                <h1>{{ isset($a) && $a->id ? 'Ubah' : 'Tambah' }} Alamat</h1>
                <p>Isi data alamat pengiriman dengan lengkap.</p>
            </div>
            <a href="{{ route('alamat.index') }}" class="btn-secondary">← Kembali</a>
        </div>

        <div class="card">
            <form action="{{ route('alamat.simpan') }}" method="POST">
                @csrf
                <input type="hidden" name="id" value="{{ isset($a) ? $a->id : 0 }}">

                <div class="form-group">
                    <label>Label (Rumah / Kantor)</label>
                    <input type="text" name="label" value="{{ isset($a) ? $a->label : '' }}" required>
                </div>

                <div class="form-group">
                    <label>Nama Penerima</label>
                    <input type="text" name="nama_penerima" value="{{ isset($a) ? $a->nama_penerima : '' }}" required>
                </div>

                <div class="form-group">
                    <label>No. HP Penerima</label>
                    <input type="tel" name="no_hp" value="{{ isset($a) ? $a->no_hp : '' }}" required>
                </div>

                <div class="form-group">
                    <label>Alamat Lengkap</label>
                    <textarea name="alamat_lengkap" rows="3" required>{{ isset($a) ? $a->alamat_lengkap : '' }}</textarea>
                </div>

                <div class="form-group">
                    <label>Kota / Kabupaten</label>
                    <input type="text" name="kota" value="{{ isset($a) ? $a->kota : '' }}" required>
                </div>

                <div class="form-group">
                    <label>Provinsi</label>
                    <input type="text" name="provinsi" value="{{ isset($a) ? $a->provinsi : '' }}" required>
                </div>

                <div class="form-group">
                    <label>Kode Pos</label>
                    <input type="text" name="kode_pos" maxlength="10" value="{{ isset($a) ? $a->kode_pos : '' }}" required>
                </div>

                <div class="form-group">
                    <label>
                        <input type="checkbox" name="is_utama" value="1" style="width:auto" {{ (isset($a) && $a->is_utama == 1) ? 'checked' : '' }}>
                        Jadikan alamat utama
                    </label>
                </div>

                <div class="form-actions">
                    <button type="submit" name="simpan" class="btn-primary">Simpan Alamat</button>
                </div>
            </form>
        </div>
    </div>
</body>
</html>