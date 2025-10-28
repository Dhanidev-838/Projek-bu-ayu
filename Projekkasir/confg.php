<?php
$host = "localhost";
$user = "root";
$pass = "";
$db   = "db_penjualan";

$koneksi = mysqli_connect($host, $user, $pass, $db);

if (!$koneksi) {
    die("Koneksi gagal: " . mysqli_connect_error());
}

// wajib ada session_start() di semua halaman yang pakai $_SESSION
session_start();
?>
