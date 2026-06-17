<?php
// config/koneksi.php

$host = "localhost";
$user = "root";
$pass = "";
$db   = "db_laundry"; // Ubah bagian ini menjadi "db_laundry"

$koneksi = mysqli_connect($host, $user, $pass, $db);

// Cek koneksi
if (!$koneksi) {
    die("Koneksi database gagal: " . mysqli_connect_error());
}

// Pastikan koneksi menggunakan UTF-8
mysqli_set_charset($koneksi, 'utf8');
?>