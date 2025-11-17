<?php
header("Access-Control-Allow-Origin: *"); // Izinkan akses dari mana saja (untuk pengembangan)

$host = 'localhost';
$user = 'root'; // User default XAMPP
$pass = '';     // Password default XAMPP
$db   = 'penjualan_db1'; // Nama database yang Anda buat

$conn = new mysqli($host, $user, $pass, $db);

if ($conn->connect_error) {
    die("Koneksi gagal: " . $conn->connect_error);
}
?>