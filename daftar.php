<?php
include 'koneksi.php'; // Panggil file koneksi
?>

<!DOCTYPE html>
<html>
<head>
    <title>Daftar Pengunjung Perpustakaan</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

    <h2>Daftar Pengunjung Perpustakaan</h2>
    <p><a href="tambah_from.php"> Tambah Data Pengunjung</a></p>

    <!-- Filter Tanggal -->
    <div style="margin-bottom: 20px; padding: 15px; background-color: #f5f5f5; border-radius: 5px;">
        <h3>Filter Berdasarkan Tanggal</h3>
        <form method="GET" action="daftar.php">
            <label for="tanggal_mulai">Tanggal Mulai:</label>
            <input type="date" name="tanggal_mulai" id="tanggal_mulai" value="<?php echo isset($_GET['tanggal_mulai']) ? htmlspecialchars($_GET['tanggal_mulai']) : ''; ?>">
            
            <label for="tanggal_akhir">Tanggal Akhir:</label>
            <input type="date" name="tanggal_akhir" id="tanggal_akhir" value="<?php echo isset($_GET['tanggal_akhir']) ? htmlspecialchars($_GET['tanggal_akhir']) : ''; ?>">
            
            <button type="submit" style="padding: 5px 15px; background-color: #4CAF50; color: white; border: none; border-radius: 3px; cursor: pointer;">Cari</button>
            <a href="daftar.php" style="padding: 5px 15px; background-color: #008CBA; color: white; border: none; border-radius: 3px; cursor: pointer; text-decoration: none;">Reset</a>
        </form>
    </div>

    <table border="1" cellpadding="10" cellspacing="0">
        <thead>
            <tr>
                <th>ID Pengunjung</th>
                <th>Nama</th>
                <th>Kelas/Umur</th>
                <th>Keperluan</th>
                <th>Tanggal Kunjungan</th>
                <th>Tindakan</th>
            </tr>
        </thead>
        <tbody>
            <?php
            $query = "SELECT * FROM tbpengunjung WHERE 1=1";
            
            // Filter berdasarkan tanggal
            if (!empty($_GET['tanggal_mulai']) && !empty($_GET['tanggal_akhir'])) {
                $tanggal_mulai = mysqli_real_escape_string($koneksi, $_GET['tanggal_mulai']);
                $tanggal_akhir = mysqli_real_escape_string($koneksi, $_GET['tanggal_akhir']);
                $query .= " AND tanggal_kunjungan BETWEEN '$tanggal_mulai' AND '$tanggal_akhir'";
            } elseif (!empty($_GET['tanggal_mulai'])) {
                $tanggal_mulai = mysqli_real_escape_string($koneksi, $_GET['tanggal_mulai']);
                $query .= " AND tanggal_kunjungan >= '$tanggal_mulai'";
            } elseif (!empty($_GET['tanggal_akhir'])) {
                $tanggal_akhir = mysqli_real_escape_string($koneksi, $_GET['tanggal_akhir']);
                $query .= " AND tanggal_kunjungan <= '$tanggal_akhir'";
            }
            
            $query .= " ORDER BY tanggal_kunjungan DESC, id_pengunjung DESC";
            $result = mysqli_query($koneksi, $query);

            while($row = mysqli_fetch_assoc($result)) {
                echo "<tr>";
                echo "<td>" . $row['id_pengunjung'] . "</td>";
                echo "<td>" . $row['nama'] . "</td>";
                echo "<td>" . $row['kelas_umur'] . "</td>";
                echo "<td>" . $row['keperluan'] . "</td>";
                echo "<td>" . date('d-m-Y', strtotime($row['tanggal_kunjungan'])) . "</td>";
                echo "<td>";
                
                // PERBAIKAN: Menggunakan $row['id_pengunjung']
                echo "<a href='ubah_data.php?id=" . $row['id_pengunjung'] . "'>Ubah</a> | ";

                // PERBAIKAN: Menggunakan $row['id_pengunjung']
                echo "<a href='proses_hapus.php?id=" . $row['id_pengunjung'] . "' 
                        onclick=\"return confirm('Yakin ingin menghapus data pengunjung bernama " . addslashes($row['nama']) . "?')\">Hapus</a>";
                
                echo "</td>"; // Penutup tag <td> Tindakan
                echo "</tr>";
            }
            ?>
        </tbody>
    </table>

</body>
</html>