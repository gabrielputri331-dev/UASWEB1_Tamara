<?php
$host = "localhost";
$user = "root";
$pass = "";
$db   = "db_penjualan2"; // Nama database sesuai screenshot Anda

$conn = mysqli_connect($host, $user, $pass, $db);

if (!$conn) {
    die("Koneksi gagal: " . mysqli_connect_error());
}
?>