<?php
ini_set('display_errors', 1);
error_reporting(E_ALL);

include("koneksi.php");
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pendaftaran Siswa Baru | SMK Coding</title>
</head>
<body>
    <header>
        <h3>SMK Coding</h3>
        <h1>Pendaftaran Siswa Baru</h1>
    </header>

    <?php if (isset($_GET['status'])): ?>
        <p>
            <?php
            if ($_GET['status'] === 'sukses') {
                echo "Pendaftaran siswa baru berhasil!";
            } elseif ($_GET['status'] === 'gagal') {
                echo "Pendaftaran gagal!";
            } else {
                echo "Status tidak dikenali.";
            }
            ?>
        </p>
    <?php endif; ?>

    <h4>Menu</h4>
    <nav>
        <ul>
            <li><a href="form-daftar.php">Daftar Baru</a></li>
        </ul>
    </nav>

    <h4>Data Calon Siswa</h4>
    <table border="1" cellpadding="8" cellspacing="0">
        <thead>
            <tr>
                <th>No</th>
                <th>Nama</th>
                <th>Alamat</th>
                <th>Jenis Kelamin</th>
                <th>Agama</th>
                <th>Sekolah Asal</th>
            </tr>
        </thead>
        <tbody>
            <?php
            $sql = "SELECT id, nama, alamat, jenis_kelamin, agama, sekolah_asal FROM calon_siswa ORDER BY id DESC";
            $query = mysqli_query($db, $sql);
            $no = 1;

            if (!$query) {
                echo "<tr><td colspan='6'>Gagal mengambil data: " . htmlspecialchars(mysqli_error($db)) . "</td></tr>";
            } elseif (mysqli_num_rows($query) > 0) {
                while ($siswa = mysqli_fetch_assoc($query)) {
                    echo "<tr>";
                    echo "<td>" . $no++ . "</td>";
                    echo "<td>" . htmlspecialchars($siswa['nama']) . "</td>";
                    echo "<td>" . htmlspecialchars($siswa['alamat']) . "</td>";
                    echo "<td>" . htmlspecialchars($siswa['jenis_kelamin']) . "</td>";
                    echo "<td>" . htmlspecialchars($siswa['agama']) . "</td>";
                    echo "<td>" . htmlspecialchars($siswa['sekolah_asal']) . "</td>";
                    echo "</tr>";
                }
            } else {
                echo "<tr><td colspan='6'>Belum ada data pendaftar.</td></tr>";
            }
            ?>
        </tbody>
    </table>
</body>
</html>