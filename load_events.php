<?php
include 'koneksi.php'; // atau koneksi.php sesuai file kamu

$events = [];

// Ambil data pemasukan
$sql1 = mysqli_query($conn, "SELECT * FROM pemasukan");
while ($row = mysqli_fetch_assoc($sql1)) {
    $events[] = [
        'title' => 'Pemasukan: Rp ' . number_format($row['jumlah'], 0, ',', '.'),
        'start' => $row['tanggal'],
        'color' => 'green'
    ];
}

// Ambil data pengeluaran
$sql2 = mysqli_query($conn, "SELECT * FROM pengeluaran");
while ($row = mysqli_fetch_assoc($sql2)) {
    $events[] = [
        'title' => 'Pengeluaran: Rp ' . number_format($row['jumlah'], 0, ',', '.'),
        'start' => $row['tanggal'],
        'color' => 'red'
    ];
}

echo json_encode($events);
?>
