<?php
include("koneksi.php");

if (isset($_POST['daftar'])) {
    $nama = trim($_POST['nama'] ?? '');
    $alamat = trim($_POST['alamat'] ?? '');
    $jk = $_POST['jenis_kelamin'] ?? '';
    $agama = $_POST['agama'] ?? '';
    $sekolah = trim($_POST['sekolah_asal'] ?? '');

    if ($nama === '' || $alamat === '' || $jk === '' || $agama === '' || $sekolah === '') {
        header('Location: index.php?status=gagal');
        exit;
    }

    $sql = "INSERT INTO calon_siswa (nama, alamat, jenis_kelamin, agama, sekolah_asal) VALUES (?, ?, ?, ?, ?)";
    $stmt = mysqli_prepare($db, $sql);

    if ($stmt) {
        mysqli_stmt_bind_param($stmt, "sssss", $nama, $alamat, $jk, $agama, $sekolah);
        $eksekusi = mysqli_stmt_execute($stmt);
        mysqli_stmt_close($stmt);

        if ($eksekusi) {
            header('Location: index.php?status=sukses');
            exit;
        } else {
            header('Location: index.php?status=gagal');
            exit;
        }
    } else {
        die("Gagal menyiapkan query: " . mysqli_error($db));
    }
} else {
    die("Akses dilarang...");
}