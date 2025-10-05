<?php
include '../koneksi.php';

$nama = $_POST['nama'];
$jumlah = $_POST['jumlah'];
$harga = $_POST['harga'];
$tanggal = $_POST['tanggal'];
$total = $jumlah * $harga;

$query = "INSERT INTO pengeluaran (nama, jumlah, harga, total, tanggal) 
          VALUES ('$nama', '$jumlah', '$harga', '$total', '$tanggal')";
mysqli_query($conn, $query);

header("Location: ../index.php?page=pengeluaran");
exit;
?>
