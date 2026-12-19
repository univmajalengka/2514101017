<?php
include 'koneksi.php';

$paket_dipilih = isset($_GET['paket']) ? $_GET['paket'] : 'Paket Explore Curug';
$pesan = "";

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

    if (empty($nama) || empty($hp) || empty($tanggal) || $hari <= 0 || $peserta <= 0) {
        $pesan = "<div class='alert error'>Data form pemesanan belum lengkap!</div>";
    } else {
        $query = "INSERT INTO pemesanan (nama_pemesan, no_hp, paket_wisata, tanggal_pesan, waktu_pelaksanaan, jumlah_peserta, layanan_penginapan, layanan_transportasi, layanan_makanan, harga_paket, jumlah_tagihan)
                  VALUES ('$nama', '$hp', '$paket', '$tanggal', '$hari', '$peserta', '$penginapan', '$transportasi', '$makanan', '$harga_paket', '$jumlah_tagihan')";
        if (mysqli_query($conn, $query)) {
            $pesan = "<div class='alert success'>Pemesanan berhasil disimpan! <a href='pesanan.php'><strong>Lihat Daftar Pesanan →</strong></a></div>";
        } else {
            $pesan = "<div class='alert error'>Gagal menyimpan: " . mysqli_error($conn) . "</div>";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pemesanan Paket Wisata | Curug Muara Jaya</title>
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
            <a class="active" href="pemesanan.php"><span>✎</span> Pemesanan</a>
            <a href="pesanan.php"><span>▤</span> Modifikasi Pesanan</a>
            <a href="ulasan.php"><span>★</span> Ulasan & Rating</a>
            <a href="index.php#video"><span>▷</span> Video Wisata</a>
            <a href="admin_login.php"><span>⚿</span> Login Admin</a>
        </nav>
    </aside>

    <main class="main-content">
        <header class="topbar">
            <div>
                <p class="eyebrow">FORMULIR RESERVASI</p>
                <h1>Pemesanan Paket Wisata</h1>
            </div>
            <a class="top-location" href="pesanan.php">Lihat Pesanan →</a>
        </header>

        <section class="panel form-panel">
            <?= $pesan ?>
            <form method="POST" id="formPemesanan" onsubmit="return validasiForm()">
                <div class="form-grid">
                    <div class="form-group">
                        <label>Nama Pemesan</label>
                        <input type="text" name="nama_pemesan" id="nama_pemesan" placeholder="Masukkan nama lengkap">
                    </div>
                    <div class="form-group">
                        <label>Nomor HP / Telp</label>
                        <input type="text" name="no_hp" id="no_hp" placeholder="Contoh: 08123456789">
                    </div>
                    <div class="form-group">
                        <label>Pilihan Paket Wisata</label>
                        <select name="paket_wisata" id="paket_wisata">
                            <option value="Paket Explore Curug" <?= $paket_dipilih == 'Paket Explore Curug' ? 'selected' : '' ?>>Paket Explore Curug</option>
                            <option value="Paket Camping Alam" <?= $paket_dipilih == 'Paket Camping Alam' ? 'selected' : '' ?>>Paket Camping Alam</option>
                            <option value="Paket Fotografi & Healing" <?= $paket_dipilih == 'Paket Fotografi & Healing' ? 'selected' : '' ?>>Paket Fotografi & Healing</option>
                            <option value="Paket Liburan Rombongan" <?= $paket_dipilih == 'Paket Liburan Rombongan' ? 'selected' : '' ?>>Paket Liburan Rombongan</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label>Tanggal Pesan / Kunjungan</label>
                        <input type="date" name="tanggal_pesan" id="tanggal_pesan">
                    </div>
                    <div class="form-group">
                        <label>Waktu Pelaksanaan Perjalanan (Hari)</label>
                        <input type="number" name="waktu_pelaksanaan" id="waktu_pelaksanaan" min="1" value="1" oninput="hitungTagihan()">
                    </div>
                    <div class="form-group">
                        <label>Jumlah Peserta</label>
                        <input type="number" name="jumlah_peserta" id="jumlah_peserta" min="1" value="1" oninput="hitungTagihan()">
                    </div>
                </div>

                <div class="form-group" style="margin-top:16px;">
                    <label>Pelayanan Paket Perjalanan</label>
                    <div class="checkbox-group">
                        <label class="check-card">
                            <input type="checkbox" name="penginapan" id="penginapan" value="1000000" onchange="hitungTagihan()">
                            <span><strong>Penginapan</strong><small>Rp 1.000.000</small></span>
                        </label>
                        <label class="check-card">
                            <input type="checkbox" name="transportasi" id="transportasi" value="1200000" onchange="hitungTagihan()">
                            <span><strong>Transportasi</strong><small>Rp 1.200.000</small></span>
                        </label>
                        <label class="check-card">
                            <input type="checkbox" name="makanan" id="makanan" value="500000" onchange="hitungTagihan()">
                            <span><strong>Service / Makanan</strong><small>Rp 500.000</small></span>
                        </label>
                    </div>
                </div>

                <div class="form-grid" style="margin-top:16px;">
                    <div class="form-group">
                        <label>Harga Paket Perjalanan (Rp)</label>
                        <input type="text" id="harga_paket_display" readonly value="0">
                    </div>
                    <div class="form-group">
                        <label>Jumlah Tagihan (Rp)</label>
                        <input type="text" id="jumlah_tagihan_display" readonly value="0" style="font-weight:700; color:#214d3d; background:#eaf1e9;">
                    </div>
                </div>

                <div class="form-actions">
                    <button type="button" class="btn-outline" onclick="hitungTagihan()">Hitung</button>
                    <button type="reset" class="btn-outline" onclick="setTimeout(hitungTagihan, 10)">Ulangi</button>
                    <button type="submit" class="btn-primary">Simpan Pesanan</button>
                </div>
            </form>
        </section>
    </main>
    <script src="script.js"></script>
</body>
</html>