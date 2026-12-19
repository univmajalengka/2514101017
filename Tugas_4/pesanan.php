<?php
include 'koneksi.php';

if (isset($_GET['hapus'])) {
    $id = (int)$_GET['hapus'];
    mysqli_query($conn, "DELETE FROM pemesanan WHERE id=$id");
    header("Location: pesanan.php");
    exit;
}

$result = mysqli_query($conn, "SELECT * FROM pemesanan ORDER BY id DESC");
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Modifikasi Pesanan | Curug Muara Jaya</title>
    <link rel="stylesheet" href="app.css">
</head>
<body>
    <aside class="sidebar">
        <a class="brand" href="index.php">
            <span class="brand-icon">✦</span>
            <span>Muara<span class="brand-light">Jaya</span><small>WISATA ALAM</small></span>
        </a>
        <p class="side-label">MENU UTAMA</p>
        <nav class="side-nav">
            <a href="index.php"><span>⌂</span> Beranda</a>
            <a href="index.php#paket-wisata"><span>▣</span> Daftar Paket</a>
            <a href="pemesanan.php"><span>✎</span> Pemesanan</a>
            <a class="active" href="pesanan.php"><span>▤</span> Modifikasi Pesanan</a>
            <a href="ulasan.php"><span>★</span> Ulasan & Rating</a>
            <a href="index.php#video"><span>▷</span> Video Wisata</a>
            <a href="admin_login.php"><span>⚿</span> Login Admin</a>
        </nav>
    </aside>

    <main class="main-content">
        <header class="topbar">
            <div>
                <p class="eyebrow">MANAJEMEN DATA</p>
                <h1>Daftar & Modifikasi Pesanan</h1>
            </div>
            <a class="btn-primary" href="pemesanan.php">+ Pesanan Baru</a>
        </header>

        <section class="panel">
            <div class="table-wrap">
                <table class="data-table">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Nama</th>
                            <th>No HP</th>
                            <th>Paket & Tanggal</th>
                            <th>Hari</th>
                            <th>Peserta</th>
                            <th>Layanan</th>
                            <th>Harga Paket</th>
                            <th>Total Tagihan</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php $no = 1; while ($row = mysqli_fetch_assoc($result)) : ?>
                        <tr>
                            <td><?= $no++ ?></td>
                            <td><strong><?= htmlspecialchars($row['nama_pemesan']) ?></strong></td>
                            <td><?= htmlspecialchars($row['no_hp']) ?></td>
                            <td><?= htmlspecialchars($row['paket_wisata']) ?><br><small style="color:#849087;"><?= $row['tanggal_pesan'] ?></small></td>
                            <td><?= $row['waktu_pelaksanaan'] ?></td>
                            <td><?= $row['jumlah_peserta'] ?></td>
                            <td>
                                <div class="badges">
                                    <?= $row['layanan_penginapan'] ? '<span>Penginapan</span>' : '' ?>
                                    <?= $row['layanan_transportasi'] ? '<span>Transport</span>' : '' ?>
                                    <?= $row['layanan_makanan'] ? '<span>Makanan</span>' : '' ?>
                                </div>
                            </td>
                            <td>Rp <?= number_format($row['harga_paket'], 0, ',', '.') ?></td>
                            <td><strong>Rp <?= number_format($row['jumlah_tagihan'], 0, ',', '.') ?></strong></td>
                            <td class="aksi">
                                <a href="edit.php?id=<?= $row['id'] ?>" class="btn-sm edit">Edit</a>
                                <a href="pesanan.php?hapus=<?= $row['id'] ?>" class="btn-sm delete" onclick="return confirm('Yakin ingin menghapus pesanan ini?')">Hapus</a>
                            </td>
                        </tr>
                        <?php endwhile; ?>
                        <?php if (mysqli_num_rows($result) == 0): ?>
                        <tr><td colspan="10" style="text-align:center; padding:24px; color:#849087;">Belum ada data pemesanan.</td></tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </section>
    </main>
</body>
</html>