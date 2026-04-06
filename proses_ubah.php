<?php
include 'koneksi.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Ambil data dari form
    $old_id = mysqli_real_escape_string($koneksi, $_POST['old_id_pengunjung']);
    $id_pengunjung = mysqli_real_escape_string($koneksi, $_POST['id_pengunjung']);
    $nama = mysqli_real_escape_string($koneksi, $_POST['nama']);
    $kelas_umur = mysqli_real_escape_string($koneksi, $_POST['kelas_umur']);
    $keperluan = mysqli_real_escape_string($koneksi, $_POST['keperluan']);

    // Validasi: ID harus tepat 6 digit dan hanya angka
    if (strlen($id_pengunjung) != 6 || !ctype_digit($id_pengunjung)) {
        echo "Error: ID Pengunjung harus tepat 6 digit angka!";
        echo "<p><a href='ubah_data.php?id=$old_id'>Kembali ke Form</a></p>";
        exit;
    }

    // Query untuk Update Data
    $query = "UPDATE tbpengunjung SET 
                id_pengunjung = '$id_pengunjung',
                nama = '$nama', 
                kelas_umur = '$kelas_umur', 
                keperluan = '$keperluan' 
              WHERE id_pengunjung = '$old_id'";
    
    if (mysqli_query($koneksi, $query)) {
        header("Location: daftar.php"); // Redirect ke halaman utama
    } else {
        echo "Error updating record: " . mysqli_error($koneksi);
    }
} else {
    // Jika diakses tanpa POST (misalnya langsung dari URL), redirect
    header("Location: daftar.php");
}
?>