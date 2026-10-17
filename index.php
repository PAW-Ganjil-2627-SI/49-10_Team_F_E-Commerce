<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Input Ekspedisi Kirim</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <div class="container">
        <h1>Modul Ekspedisi Kirim</h1>
        <h2>Input Data Kurir / Ekspedisi</h2>

        <form action="proses-tambah.php" method="">
            <label>Kode Kurir</label>
            <input type="text" name="kode_kurir" placeholder="Contoh: JNE01" required>

            <label>Nama Kurir / Ekspedisi</label>
            <input type="text" name="nama_kurir" placeholder="Contoh: JNE" required>

            <label>Jenis Layanan</label>
            <select name="jenis_layanan" required>
                <option value="">Pilih Layanan</option>
                <option value="Reguler">Reguler</option>
                <option value="Express">Express</option>
            </select>

            <label>Zona Pengiriman</label>
            <select name="zona" required>
                <option value="">Pilih Zona</option>
                <option value="Zona 1 (Dalam Kota)">Zona 1 (Dalam Kota)</option>
                <option value="Zona 2 (Dalam Pulau)">Zona 2 (Dalam Pulau)</option>
                <option value="Zona 3 (Luar Pulau)">Zona 3 (Luar Pulau)</option>
            </select>

            <label>Tarif per Kg (Rp)</label>
            <input type="number" name="tarif_per_kg" min="0" required>

            <label>Estimasi Pengiriman (hari)</label>
            <input type="number" name="estimasi_hari" min="1" required>

            <div class="tombol">
                <button type="submit" class="btn btn-simpan">Simpan</button>
                <a href="daftar-ekspedisi.php" class="btn btn-pindah">Lihat Data &raquo;</a>
            </div>
        </form>
    </div>
</body>
</html>