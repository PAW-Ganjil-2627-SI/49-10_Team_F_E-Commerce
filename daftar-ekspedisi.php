<?php
include 'koneksi.php';
$data = mysqli_query($koneksi, "SELECT * FROM ekspedisi ORDER BY id DESC");
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Ekspedisi Kirim</title>
    <link rel="stylesheet" href="Style.css">
</head>
<body>
    <div class="container lebar">
        <h1>Modul Ekspedisi Kirim</h1>
        <h2>Daftar Kurir / Ekspedisi</h2>

        <a href="index.php" class="btn btn-pindah">&laquo; Tambah Data</a>

        <table>
            <tr>
                <th>No</th>
                <th>Kode</th>
                <th>Nama Kurir</th>
                <th>Layanan</th>
                <th>Zona</th>
                <th>Tarif / Kg</th>
                <th>Estimasi</th>
                <th>Aksi</th>
            </tr>

            <?php if (mysqli_num_rows($data) == 0) { ?>
                <tr><td colspan="8" class="kosong">Belum ada data</td></tr>
            <?php } ?>

            <?php $no = 1; while ($row = mysqli_fetch_assoc($data)) { ?>
            <tr>
                <td><?= $no++ ?></td>
                <td><?= htmlspecialchars($row['kode_kurir']) ?></td>
                <td><?= htmlspecialchars($row['nama_kurir']) ?></td>
                <td>
                    <span class="badge <?= strtolower($row['jenis_layanan']) ?>">
                        <?= $row['jenis_layanan'] ?>
                    </span>
                </td>
                <td><?= htmlspecialchars($row['zona']) ?></td>
                <td>Rp <?= number_format($row['tarif_per_kg'], 0, ',', '.') ?></td>
                <td><?= $row['estimasi_hari'] ?> hari</td>
                <td>
                    <a href="edit.php?id=<?= $row['id'] ?>" class="btn btn-edit">Edit</a>
                    <a href="hapus.php?id=<?= $row['id'] ?>" class="btn btn-hapus"
                       onclick="return confirm('Yakin hapus data ini?')">Hapus</a>
                </td>
            </tr>
            <?php } ?>
        </table>
    </div>
</body>
</html>