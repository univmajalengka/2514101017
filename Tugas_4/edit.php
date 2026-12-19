<?php
include 'koneksi.php';
$id = (int)$_GET['id'];
$data = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM pemesanan WHERE id=$id"));

if (!$data) {
    header("Location: pesanan.php");
    exit;
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nama = mysqli_real_escape_string($conn, $_POST['nama_pemesan']);
    $hp = mysqli_real_escape_string($conn, $_POST['no_hp']);
    $paket = mysqli_real_escape_string($conn, $_POST['paket_wisata']);
    $tanggal = $_POST['tanggal_pesan'];
    $hari = (int)$_POST['waktu_pelaksanaan'];
    $peserta = (int)$_POST['jumlah_peserta'];

    $penginapan = isset($_POST['penginapan']) ? 1 : 0;
    $transportasi = isset($_POST['transportasi']) ? 1 : 0;
    $makanan = isset($_POST['makanan']) ? 1 : 0;

    $harga_paket = ($penginapan ? 1000000 : 0) + ($transportasi ? 1200000 : 0) + ($makanan ? 500000 : 0);
    $jumlah_tagihan = $hari * $peserta * $harga_paket;

    mysqli_query($conn, "UPDATE pemesanan SET
        nama_pemesan='$nama', no_hp='$hp', paket_wisata='$paket', tanggal_pesan='$tanggal',
        waktu_pelaksanaan='$hari', jumlah_peserta='$peserta',
        layanan_penginapan='$penginapan', layanan_transportasi='$transportasi', layanan_makanan='$makanan',
        harga_paket='$harga_paket', jumlah_tagihan='$jumlah_tagihan'
        WHERE id=$id");
    header("Location: pesanan.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Pesanan | Curug Muara Jaya</title>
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
            <a href="pemesanan.php"><span>✎</span> Pemesanan</a>
            <a class="active" href="pesanan.php"><span>▤</span> Modifikasi Pesanan</a>
            <a href="ulasan.php"><span>★</span> Ulasan & Rating</a>
            <a href="admin_login.php"><span>⚿</span> Login Admin</a>
        </nav>
    </aside>

    <main class="main-content">
        <header class="topbar">
            <div><p class="eyebrow">UPDATE DATA</p><h1>Edit Pesanan #<?= $data['id'] ?></h1></div>
            <a class="btn-outline" href="pesanan.php">← Kembali</a>
        </header>

        <section class="panel form-panel">
            <form method="POST" onsubmit="return validasiForm()">
                <div class="form-grid">
                    <div class="form-group">
                        <label>Nama Pemesan</label>
                        <input type="text" name="nama_pemesan" id="nama_pemesan" value="<?= htmlspecialchars($data['nama_pemesan']) ?>">
                    </div>
                    <div class="form-group">
                        <label>Nomor HP / Telp</label>
                        <input type="text" name="no_hp" id="no_hp" value="<?= htmlspecialchars($data['no_hp']) ?>">
                    </div>
                    <div class="form-group">
                        <label>Pilihan Paket Wisata</label>
                        <select name="paket_wisata">
                            <?php
                            $list = ['Paket Explore Curug', 'Paket Camping Alam', 'Paket Fotografi & Healing', 'Paket Liburan Rombongan'];
                            foreach ($list as $item) {
                                $sel = $data['paket_wisata'] == $item ? 'selected' : '';
                                echo "<option value='$item' $sel>$item</option>";
                            }
                            ?>
                        </select>
                    </div>
                    <div class="form-group">
                        <label>Tanggal Kunjungan</label>
                        <input type="date" name="tanggal_pesan" id="tanggal_pesan" value="<?= $data['tanggal_pesan'] ?>">
                    </div>
                    <div class="form-group">
                        <label>Waktu Pelaksanaan (Hari)</label>
                        <input type="number" name="waktu_pelaksanaan" id="waktu_pelaksanaan" min="1" value="<?= $data['waktu_pelaksanaan'] ?>" oninput="hitungTagihan()">
                    </div>
                    <div class="form-group">
                        <label>Jumlah Peserta</label>
                        <input type="number" name="jumlah_peserta" id="jumlah_peserta" min="1" value="<?= $data['jumlah_peserta'] ?>" oninput="hitungTagihan()">
                    </div>
                </div>

                <div class="form-group" style="margin-top:16px;">
                    <label>Pelayanan Paket Perjalanan</label>
                    <div class="checkbox-group">
                        <label class="check-card">
                            <input type="checkbox" name="penginapan" id="penginapan" value="1000000" <?= $data['layanan_penginapan'] ? 'checked' : '' ?> onchange="hitungTagihan()">
                            <span><strong>Penginapan</strong><small>Rp 1.000.000</small></span>
                        </label>
                        <label class="check-card">
                            <input type="checkbox" name="transportasi" id="transportasi" value="1200000" <?= $data['layanan_transportasi'] ? 'checked' : '' ?> onchange="hitungTagihan()">
                            <span><strong>Transportasi</strong><small>Rp 1.200.000</small></span>
                        </label>
                        <label class="check-card">
                            <input type="checkbox" name="makanan" id="makanan" value="500000" <?= $data['layanan_makanan'] ? 'checked' : '' ?> onchange="hitungTagihan()">
                            <span><strong>Service / Makanan</strong><small>Rp 500.000</small></span>
                        </label>
                    </div>
                </div>

                <div class="form-grid" style="margin-top:16px;">
                    <div class="form-group">
                        <label>Harga Paket Perjalanan (Rp)</label>
                        <input type="text" id="harga_paket_display" readonly>
                    </div>
                    <div class="form-group">
                        <label>Jumlah Tagihan (Rp)</label>
                        <input type="text" id="jumlah_tagihan_display" readonly style="font-weight:700; color:#214d3d; background:#eaf1e9;">
                    </div>
                </div>

                <div class="form-actions">
                    <button type="submit" class="btn-primary">Simpan Perubahan</button>
                </div>
            </form>
        </section>
    </main>
    <script src="script.js"></script>
    <script>hitungTagihan();</script>
</body>
</html>