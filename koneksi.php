<?php
$conn = mysqli_connect("localhost", "root", "", "atk_inventory");
if (!$conn) {
    die("Koneksi gagal: " . mysqli_connect_error());
}
?>
