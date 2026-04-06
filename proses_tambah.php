<?php
include 'koneksi.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Ambil data dari form
    $id_pengunjung = mysqli_real_escape_string($koneksi, $_POST['id_pengunjung']);
    $nama = mysqli_real_escape_string($koneksi, $_POST['nama']);
    $kelas_umur = mysqli_real_escape_string($koneksi, $_POST['kelas_umur']);
    $keperluan = mysqli_real_escape_string($koneksi, $_POST['keperluan']);
    $tanggal_kunjungan = mysqli_real_escape_string($koneksi, $_POST['tanggal_kunjungan']);

    // Validasi: ID harus tepat 6 digit dan hanya angka
    if (strlen($id_pengunjung) != 6 || !ctype_digit($id_pengunjung)) {
        echo "Error: ID Pengunjung harus tepat 6 digit angka!";
        echo "<p><a href='tambah_from.php'>Kembali ke Form</a></p>";
        exit;
    }

    // Validasi: Cek apakah ID sudah ada di database
    $check_query = "SELECT id_pengunjung FROM tbpengunjung WHERE id_pengunjung = '$id_pengunjung'";
    $check_result = mysqli_query($koneksi, $check_query);
    
    if (mysqli_num_rows($check_result) > 0) {
        echo "<div style='color: red; padding: 15px; margin: 10px 0; border: 1px solid red; background-color: #ffebee; border-radius: 5px;'>";
        echo "<strong>Error:</strong> ID Pengunjung <strong>$id_pengunjung</strong> sudah terdaftar dalam sistem!<br>";
        echo "Silakan gunakan ID lain yang belum terdaftar.";
        echo "</div>";
        echo "<p><a href='tambah_from.php'>Kembali ke Form</a></p>";
        exit;
    }

    // Query untuk Insert Data
    $query = "INSERT INTO tbpengunjung (id_pengunjung, nama, kelas_umur, keperluan, tanggal_kunjungan) VALUES ('$id_pengunjung', '$nama', '$kelas_umur', '$keperluan', '$tanggal_kunjungan')";
    
    if (mysqli_query($koneksi, $query)) {
        header("Location: daftar.php"); // Redirect ke halaman utama
    } else {
        echo "Error: " . $query . "<br>" . mysqli_error($koneksi);
    }
}
?>