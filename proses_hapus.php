<?php
include 'koneksi.php';

// Cek apakah ID dikirim melalui URL
if (isset($_GET['id'])) {
    $id = mysqli_real_escape_string($koneksi, $_GET['id']);

    // Query untuk Delete Data
    $query = "DELETE FROM tbpengunjung WHERE id_pengunjung = '$id'";
    
    if (mysqli_query($koneksi, $query)) {
        header("Location: daftar.php"); // Redirect ke halaman utama
    } else {
        echo "Error deleting record: " . mysqli_error($koneksi);
    }
} else {
    echo "ID tidak ditemukan untuk dihapus.";
    echo "<p><a href='daftar.php'>Kembali ke Daftar</a></p>";
}
?>