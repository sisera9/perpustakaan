<!DOCTYPE html>
<html>
<head>
    <title>Tambah Pengunjung</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

    <h2>Form Tambah Data Pengunjung</h2>
    <form action="proses_tambah.php" method="POST">
        <table>
            <tr>
                <td>ID Pengunjung</td>
                <td><input type="text" name="id_pengunjung" maxlength="6" minlength="6" placeholder="Masukkan 6 digit" required></td>
            </tr>
            <tr>
                <td>Nama</td>
                <td><input type="text" name="nama" placeholder="Masukkan Nama Lengkap Anda" required></td>
            </tr>
            <tr>
                <td>Kelas/Umur</td>
                <td><input type="text" name="kelas_umur" placeholder="Masukkan Kelas Jika Tidak Umur Anda" required></td>
            </tr>
            <tr>
                <td>Keperluan</td>
                <td><input type="text" name="keperluan" placeholder="Contoh: Mengembalikan Buku" required></td>
            </tr>
            <tr>
                <td>Tanggal Kunjungan</td>
                <td><input type="date" name="tanggal_kunjungan" required></td>
            </tr>
            <tr>
                <td></td>
                <td><input type="submit" value="Simpan Data"></td>
            </tr>
        </table>
    </form>
    <p><a href="daftar.php">Kembali ke Daftar</a></p>

</body>
</html>