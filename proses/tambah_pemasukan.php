<?php
include '../koneksi.php';

$nama = $_POST['nama'];
$stok_awal = $_POST['stok_awal'];
$jumlah_masuk = $_POST['jumlah_masuk'];
$harga = $_POST['harga'];
$tanggal = $_POST['tanggal'];
$total = $jumlah_masuk * $harga;

$query = "INSERT INTO pemasukan (nama, stok_awal, jumlah_masuk, harga, total, tanggal) 
          VALUES ('$nama', '$stok_awal', '$jumlah_masuk', '$harga', '$total', '$tanggal')";

mysqli_query($conn, $query);

header("Location: ../index.php?page=pemasukan");
exit;
?>
