<?php
// Konfigurasi Database
$server = "localhost";
$user = "root";
$pass = "280902";
$database = "dbperpustakaan";

// Membuat koneksi
$koneksi = mysqli_connect($server, $user, $pass, $database);

// Cek koneksi
if (!$koneksi) {
    die("Koneksi gagal: " . mysqli_connect_error());
}

// Pastikan karakter set UTF-8
mysqli_set_charset($koneksi, "utf8");
?>