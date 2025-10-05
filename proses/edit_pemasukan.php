<?php
include '../koneksi.php';

$id = $_POST['id'];
$nama = $_POST['nama'];
$stok_awal = $_POST['stok_awal'];
$jumlah_masuk = $_POST['jumlah_masuk'];
$harga = $_POST['harga'];
$tanggal = $_POST['tanggal'];
$total = $jumlah_masuk * $harga;

$query = "UPDATE pemasukan SET 
  nama='$nama',
  stok_awal='$stok_awal',
  jumlah_masuk='$jumlah_masuk',
  harga='$harga',
  total='$total',
  tanggal='$tanggal'
  WHERE id='$id'";

mysqli_query($conn, $query);

// Redirect kembali ke halaman pemasukan
header('Location: ../index.php?page=pemasukan');
exit;
?>
