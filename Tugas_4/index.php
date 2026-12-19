<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Curug Muara Jaya | Wisata Alam Majalengka</title>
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
            <a class="active" href="index.php"><span>⌂</span> Beranda</a>
            <a href="#paket-wisata"><span>▣</span> Daftar Paket</a>
            <a href="pemesanan.php"><span>✎</span> Pemesanan</a>
            <a href="pesanan.php"><span>▤</span> Modifikasi Pesanan</a>
            <a href="ulasan.php"><span>★</span> Ulasan & Rating</a>
            <a href="#video"><span>▷</span> Video Wisata</a>
            <a href="admin_login.php"><span>⚿</span> Login Admin</a>
        </nav>
        <div class="sidebar-note">
            <div class="leaf">❧</div>
            <strong>Waktunya healing!</strong>
            <p>Segarkan pikiran dengan keindahan alam Curug Muara Jaya.</p>
            <a href="pemesanan.php">Pesan Sekarang →</a>
        </div>
        <div class="side-footer">JELAJAH ALAM INDONESIA</div>
    </aside>

    <main class="main-content">
        <header class="topbar">
            <div>
                <p class="eyebrow">DESTINASI WISATA ALAM</p>
                <h1>Dashboard Wisata</h1>
            </div>
            <a class="top-location" href="pemesanan.php"><span>●</span> Majalengka, Jawa Barat</a>
        </header>

        <section class="welcome">
            <div class="welcome-copy">
                <span class="pill">HIDDEN NATURAL BEAUTY</span>
                <h2>Temukan ketenangan<br>di <em>Curug Muara Jaya</em></h2>
                <p>Nikmati kesegaran air terjun, hijaunya pepohonan, dan paket wisata lengkap bersama teman atau keluarga.</p>
                <div class="welcome-actions">
                    <a class="btn-primary" href="pemesanan.php">Pesan Paket Wisata <span>→</span></a>
                    <a class="btn-outline" href="ulasan.php">Lihat Ulasan ★</a>
                </div>
            </div>
            <div class="welcome-photo">
                <img src="images/curug-utama.jpg" alt="Air terjun Curug Muara Jaya">
                <div class="photo-caption">
                    <span class="caption-dot"></span>
                    <div><strong>Curug Muara Jaya</strong><small>Keindahan alam yang menyegarkan</small></div>
                </div>
            </div>
        </section>

        <section class="panel" id="paket-wisata">
            <div class="panel-heading">
                <div><p class="eyebrow">PILIHAN LIBURAN</p><h2>Daftar Paket Wisata</h2></div>
                <span class="subheading">Klik Daftar Paket untuk memesan</span>
            </div>
            <div class="paket-grid">
                <article class="paket-card">
                    <div class="paket-img"><img src="images/curug-utama.jpg" alt="Paket Explore Curug"></div>
                    <div class="paket-body">
                        <h3>Paket Explore Curug</h3>
                        <p>Menikmati pesona air terjun utama, tracking ringan, dan spot foto alami.</p>
                        <a href="pemesanan.php?paket=Paket%20Explore%20Curug" class="btn-primary full">Daftar Paket</a>
                    </div>
                </article>
                <article class="paket-card">
                    <div class="paket-img"><img src="images/curug-aktivitas.jpg" alt="Paket Camping Alam"></div>
                    <div class="paket-body">
                        <h3>Paket Camping Alam</h3>
                        <p>Pengalaman bermalam di dekat suara air terjun lengkap dengan fasilitas nyaman.</p>
                        <a href="pemesanan.php?paket=Paket%20Camping%20Alam" class="btn-primary full">Daftar Paket</a>
                    </div>
                </article>
                <article class="paket-card">
                    <div class="paket-img"><img src="images/spot-foto.jpg" alt="Paket Fotografi"></div>
                    <div class="paket-body">
                        <h3>Paket Fotografi & Healing</h3>
                        <p>Jelajah spot foto terbaik di jembatan dan tepian curug bersama pemandu lokal.</p>
                        <a href="pemesanan.php?paket=Paket%20Fotografi%20%26%20Healing" class="btn-primary full">Daftar Paket</a>
                    </div>
                </article>
                <article class="paket-card">
                    <div class="paket-img"><img src="images/wisata-bersama.jpg" alt="Paket Rombongan"></div>
                    <div class="paket-body">
                        <h3>Paket Liburan Rombongan</h3>
                        <p>Cocok untuk outing teman, komunitas, atau keluarga besar dengan layanan lengkap.</p>
                        <a href="pemesanan.php?paket=Paket%20Liburan%20Rombongan" class="btn-primary full">Daftar Paket</a>
                    </div>
                </article>
            </div>
        </section>

        <section class="video-section" id="video">
            <div class="video-copy">
                <p class="eyebrow">LIHAT LANGSUNG</p>
                <h2>Intip keseruan<br>Curug Muara Jaya</h2>
                <p>Tonton video promosi wisata untuk melihat suasana dan keindahan destinasi ini.</p>
                <a class="btn-primary" href="https://youtu.be/QPDFEkdMB1k?si=W4EDFdzHh5zNPrVK" target="_blank" rel="noopener noreferrer">Tonton di YouTube ↗</a>
            </div>
            <div class="video-preview">
                <iframe width="100%" height="100%" style="border:0;"
                    src="https://www.youtube.com/embed/QPDFEkdMB1k"
                    title="Video Promosi Curug Muara Jaya" allowfullscreen>
                </iframe>
            </div>
        </section>

        <footer class="footer">
            <div><strong>Curug Muara Jaya</strong><p>Jelajahi alam, nikmati ceritanya.</p></div>
            <span>Aplikasi Web Paket Wisata · PHP, JS & MariaDB</span>
        </footer>
    </main>
</body>
</html>