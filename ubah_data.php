<?php
include 'koneksi.php';

// Cek apakah ID dikirim melalui URL
if (!isset($_GET['id'])) {
    header("Location: daftar.php");
    exit;
}

$id = $_GET['id'];
$query = "SELECT * FROM tbpengunjung WHERE id_pengunjung=$id";
$result = mysqli_query($koneksi, $query);
$data = mysqli_fetch_assoc($result);

// Cek jika data tidak ditemukan
if (!$data) {
    echo "Data tidak ditemukan!";
    exit;
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Ubah Data Pengunjung</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

    <h2>Form Ubah Data Pengunjung</h2>
    <form action="proses_ubah.php" method="POST">
        <input type="hidden" name="old_id_pengunjung" value="<?= htmlspecialchars($data['id_pengunjung']); ?>">

        <table>
            <tr>
                <td>ID Pengunjung</td>
                <td><input type="text" name="id_pengunjung" value="<?= htmlspecialchars($data['id_pengunjung']); ?>" maxlength="6" minlength="6" required></td>
            </tr>
            <tr>
                <td>Nama</td>
                <td><input type="text" name="nama" value="<?= htmlspecialchars($data['nama']); ?>" required></td>
            </tr>
            <tr>
                <td>Kelas/Umur</td>
                <td><input type="text" name="kelas_umur" value="<?= htmlspecialchars($data['kelas_umur']); ?>" required></td>
            </tr>
            <tr>
                <td>Keperluan</td>
                <td><input type="text" name="keperluan" value="<?= htmlspecialchars($data['keperluan']); ?>" required></td>
            </tr>
            <tr>
                <td></td>
                <td><input type="submit" value="Simpan Perubahan"></td>
            </tr>
        </table>
    </form>
    <p><a href="daftar.php">Batal dan Kembali</a></p>

</body>
</html>