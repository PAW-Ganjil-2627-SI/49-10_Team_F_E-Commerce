<?php
include 'koneksi.php';

$kode_kurir    = $_POST['kode_kurir'];
$nama_kurir    = $_POST['nama_kurir'];
$jenis_layanan = $_POST['jenis_layanan'];
$zona          = $_POST['zona'];
$tarif_per_kg  = $_POST['tarif_per_kg'];
$estimasi_hari = $_POST['estimasi_hari'];

$stmt = mysqli_prepare($koneksi,
    "INSERT INTO ekspedisi (kode_kurir, nama_kurir, jenis_layanan, zona, tarif_per_kg, estimasi_hari)
     VALUES (?, ?, ?, ?, ?, ?)");
mysqli_stmt_bind_param($stmt, "ssssii",
    $kode_kurir, $nama_kurir, $jenis_layanan, $zona, $tarif_per_kg, $estimasi_hari);

if (mysqli_stmt_execute($stmt)) {
    header("Location: daftar-ekspedisi.php");
    exit();
} else {
    echo "Gagal menyimpan data: " . mysqli_error($koneksi);
}
?>