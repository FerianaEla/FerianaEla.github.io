<?php
include '../koneksi.php';

$id = $_POST['id'];
$nama = $_POST['nama'];
$jumlah = $_POST['jumlah'];
$harga = $_POST['harga'];
$tanggal = $_POST['tanggal'];
$total = $jumlah * $harga;

$query = "UPDATE pengeluaran SET 
            nama = '$nama', 
            jumlah = '$jumlah', 
            harga = '$harga', 
            total = '$total', 
            tanggal = '$tanggal' 
          WHERE id = '$id'";
mysqli_query($conn, $query);

header('Location: ../index.php?page=pengeluaran');
