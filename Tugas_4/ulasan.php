<?php
include 'koneksi.php';

$pesan = "";

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nama = mysqli_real_escape_string($conn, trim($_POST['nama_pengunjung']));
    $rating = (int)$_POST['rating'];
    $komentar = mysqli_real_escape_string($conn, trim($_POST['komentar']));

    if (empty($nama) || empty($komentar) || $rating < 1 || $rating > 5) {
        $pesan = "<div class='alert error'>Nama, rating bintang (1–5), dan komentar wajib diisi!</div>";
    } else {
        $query = "INSERT INTO ulasan (nama_pengunjung, rating, komentar) VALUES ('$nama', '$rating', '$komentar')";
        if (mysqli_query($conn, $query)) {
            $pesan = "<div class='alert success'>Terima kasih! Ulasan dan rating kamu berhasil ditambahkan.</div>";
        } else {
            $pesan = "<div class='alert error'>Gagal menyimpan ulasan: " . mysqli_error($conn) . "</div>";
        }
    }
}

$summary = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) AS total, COALESCE(AVG(rating), 0) AS rata FROM ulasan"));
$total_ulasan = (int)$summary['total'];
$rata_rating = number_format((float)$summary['rata'], 1);

$result = mysqli_query($conn, "SELECT * FROM ulasan ORDER BY id DESC");
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ulasan & Rating | Curug Muara Jaya</title>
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
            <a href="pesanan.php"><span>▤</span> Modifikasi Pesanan</a>
            <a class="active" href="ulasan.php"><span>★</span> Ulasan & Rating</a>
            <a href="index.php#video"><span>▷</span> Video Wisata</a>
            <a href="admin_login.php"><span>⚿</span> Login Admin</a>
        </nav>
    </aside>

    <main class="main-content">
        <header class="topbar">
            <div>
                <p class="eyebrow">PENGALAMAN PENGUNJUNG</p>
                <h1>Ulasan & Rating Wisata</h1>
            </div>
            <div class="top-location"><span>★</span> <?= $rata_rating ?> / 5.0 (<?= $total_ulasan ?> ulasan)</div>
        </header>

        <section class="panel form-panel">
            <div class="panel-heading">
                <div><p class="eyebrow">BAGIKAN CERITAMU</p><h2>Tulis Ulasan</h2></div>
            </div>
            <?= $pesan ?>
            <form method="POST" id="formUlasan" onsubmit="return validasiUlasan()">
                <div class="form-grid">
                    <div class="form-group">
                        <label>Nama Pengunjung</label>
                        <input type="text" name="nama_pengunjung" id="nama_pengunjung" placeholder="Masukkan nama kamu">
                    </div>
                    <div class="form-group">
                        <label>Pilih Rating Bintang</label>
                        <div class="star-picker" id="starPicker">
                            <span class="star" data-value="1">★</span>
                            <span class="star" data-value="2">★</span>
                            <span class="star" data-value="3">★</span>
                            <span class="star" data-value="4">★</span>
                            <span class="star" data-value="5">★</span>
                            <small id="ratingText" class="rating-label">Klik bintang untuk menilai</small>
                        </div>
                        <input type="hidden" name="rating" id="ratingValue" value="0">
                    </div>
                </div>
                <div class="form-group" style="margin-top:15px;">
                    <label>Komentar / Ulasan</label>
                    <textarea name="komentar" id="komentar" rows="3" placeholder="Ceritakan pengalaman liburanmu di Curug Muara Jaya..."></textarea>
                </div>
                <div class="form-actions">
                    <button type="submit" class="btn-primary">Kirim Ulasan</button>
                </div>
            </form>
        </section>

        <section class="panel">
            <div class="panel-heading">
                <div><p class="eyebrow">KATA MEREKA</p><h2>Daftar Ulasan Pengunjung</h2></div>
                <span class="subheading"><?= $total_ulasan ?> ulasan masuk</span>
            </div>

            <div class="review-list">
                <?php while ($row = mysqli_fetch_assoc($result)) : ?>
                    <article class="review-card">
                        <div class="review-head">
                            <div>
                                <strong><?= htmlspecialchars($row['nama_pengunjung']) ?></strong>
                                <small><?= date('d M Y · H:i', strtotime($row['created_at'])) ?></small>
                            </div>
                            <div class="review-stars" aria-label="Rating <?= $row['rating'] ?> dari 5">
                                <?php for ($i = 1; $i <= 5; $i++) : ?>
                                    <span class="<?= $i <= $row['rating'] ? 'filled' : '' ?>">★</span>
                                <?php endfor; ?>
                            </div>
                        </div>
                        <p><?= nl2br(htmlspecialchars($row['komentar'])) ?></p>
                    </article>
                <?php endwhile; ?>

                <?php if ($total_ulasan == 0) : ?>
                    <p style="color:#849087; font-size:12px; text-align:center; padding:20px 0;">Belum ada ulasan. Jadilah pengunjung pertama yang memberi rating!</p>
                <?php endif; ?>
            </div>
        </section>
    </main>

    <script>
        const stars = document.querySelectorAll('#starPicker .star');
        const ratingInput = document.getElementById('ratingValue');
        const ratingText = document.getElementById('ratingText');
        const labels = ['', '1/5 · Kurang', '2/5 · Cukup', '3/5 · Bagus', '4/5 · Sangat Bagus', '5/5 · Mantap Sekali!'];

        function updateStars(value, isHover = false) {
            stars.forEach((star) => {
                const starVal = parseInt(star.dataset.value);
                star.classList.toggle('active', !isHover && starVal <= value);
                star.classList.toggle('hover', isHover && starVal <= value);
            });
        }

        stars.forEach((star) => {
            star.addEventListener('click', () => {
                const val = parseInt(star.dataset.value);
                ratingInput.value = val;
                ratingText.textContent = labels[val];
                updateStars(val, false);
            });
            star.addEventListener('mouseenter', () => {
                updateStars(parseInt(star.dataset.value), true);
            });
        });

        document.getElementById('starPicker').addEventListener('mouseleave', () => {
            const current = parseInt(ratingInput.value) || 0;
            stars.forEach((star) => star.classList.remove('hover'));
            updateStars(current, false);
        });

        function validasiUlasan() {
            const nama = document.getElementById('nama_pengunjung').value.trim();
            const rating = parseInt(ratingInput.value) || 0;
            const komentar = document.getElementById('komentar').value.trim();

            if (!nama || !komentar) {
                alert("Nama pengunjung dan komentar wajib diisi!");
                return false;
            }
            if (rating < 1 || rating > 5) {
                alert("Klik minimal 1 bintang untuk memberikan rating!");
                return false;
            }
            return true;
        }
    </script>
</body>
</html>