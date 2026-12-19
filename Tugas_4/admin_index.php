<?php
session_start();
if (!isset($_SESSION['admin_id'])) {
    header("Location: admin_login.php");
    exit;
}

include 'koneksi.php';

if (isset($_GET['hapus_pesanan'])) {
    $id = (int)$_GET['hapus_pesanan'];
    mysqli_query($conn, "DELETE FROM pemesanan WHERE id=$id");
    header("Location: admin_index.php?status=pesanan_dihapus");
    exit;
}

if (isset($_GET['hapus_ulasan'])) {
    $id = (int)$_GET['hapus_ulasan'];
    mysqli_query($conn, "DELETE FROM ulasan WHERE id=$id");
    header("Location: admin_index.php?status=ulasan_dihapus#ulasan");
    exit;
}

$stat_pesanan = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) AS total, COALESCE(SUM(jumlah_tagihan),0) AS omzet, COALESCE(SUM(jumlah_peserta),0) AS total_peserta FROM pemesanan"));
$stat_ulasan  = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) AS total, COALESCE(AVG(rating),0) AS rata FROM ulasan"));

$pesanan = mysqli_query($conn, "SELECT * FROM pemesanan ORDER BY id DESC");
$ulasan  = mysqli_query($conn, "SELECT * FROM ulasan ORDER BY id DESC");

$status = $_GET['status'] ?? '';
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Admin | Curug Muara Jaya</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Playfair+Display:wght@600;700&display=swap" rel="stylesheet">
    <style>
        :root {
            --bg: #f3f6f4;
            --surface: #ffffff;
            --forest-dark: #132c23;
            --forest: #1f4b3b;
            --forest-light: #2d6a53;
            --gold: #d99555;
            --gold-soft: #fdf3e7;
            --sage: #e8f1ec;
            --text: #1f2d27;
            --muted: #6e7d75;
            --line: #e4ebe7;
            --danger: #c0392b;
            --danger-bg: #fdeceb;
            --shadow: 0 10px 30px rgba(19, 44, 35, .05);
            --radius: 16px;
        }

        * { margin: 0; padding: 0; box-sizing: border-box; }
        html { scroll-behavior: smooth; }
        body {
            font-family: 'DM Sans', Arial, sans-serif;
            background: var(--bg);
            color: var(--text);
            min-height: 100vh;
        }
        a { text-decoration: none; color: inherit; }

        /* Sidebar */
        .sidebar {
            width: 260px;
            background: linear-gradient(180deg, #132c23 0%, #0e221b 100%);
            color: #fff;
            position: fixed;
            inset: 0 auto 0 0;
            padding: 28px 20px 22px;
            display: flex;
            flex-direction: column;
            z-index: 20;
            border-right: 1px solid rgba(255,255,255,.06);
        }
        .brand {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 4px 8px;
        }
        .brand-icon {
            width: 42px;
            height: 42px;
            border-radius: 12px;
            background: linear-gradient(135deg, #e2a568, #c9803f);
            color: #132c23;
            display: grid;
            place-items: center;
            font-size: 21px;
            font-weight: 700;
            box-shadow: 0 6px 16px rgba(217,149,85,.3);
        }
        .brand-text strong {
            display: block;
            font-size: 19px;
            letter-spacing: -.4px;
            line-height: 1.1;
        }
        .brand-text strong span { color: #e2b17f; }
        .brand-text small {
            display: block;
            font-size: 9px;
            letter-spacing: 2px;
            color: #96b0a3;
            margin-top: 3px;
            font-weight: 600;
        }

        .nav-label {
            font-size: 10px;
            font-weight: 700;
            letter-spacing: 1.8px;
            color: #749183;
            margin: 34px 12px 10px;
        }
        .side-nav { display: grid; gap: 6px; }
        .side-nav a {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 12px 14px;
            border-radius: 11px;
            font-size: 13px;
            font-weight: 500;
            color: #c2d4ca;
            transition: .2s ease;
            cursor: pointer;
        }
        .side-nav a .ico {
            width: 22px;
            text-align: center;
            font-size: 16px;
        }
        .side-nav a:hover {
            background: rgba(255,255,255,.08);
            color: #fff;
        }
        .side-nav a.active {
            background: linear-gradient(90deg, rgba(217,149,85,.22), rgba(217,149,85,.05));
            color: #fff;
            border-left: 3px solid var(--gold);
            font-weight: 600;
        }

        .admin-profile {
            margin-top: auto;
            background: rgba(255,255,255,.06);
            border: 1px solid rgba(255,255,255,.08);
            border-radius: 14px;
            padding: 14px;
            display: flex;
            align-items: center;
            gap: 12px;
        }
        .avatar {
            width: 38px;
            height: 38px;
            border-radius: 50%;
            background: #2b614b;
            color: #f3d2b0;
            display: grid;
            place-items: center;
            font-weight: 700;
            font-size: 14px;
            flex-shrink: 0;
        }
        .admin-profile strong { display: block; font-size: 12px; color: #fff; }
        .admin-profile small { display: block; font-size: 10px; color: #9cb5a8; }

        /* Main Area */
        .main {
            margin-left: 260px;
            padding: 28px clamp(20px, 3.5vw, 44px) 40px;
            max-width: 1500px;
        }

        /* Topbar */
        .topbar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 16px;
            flex-wrap: wrap;
            margin-bottom: 24px;
        }
        .topbar .eyebrow {
            font-size: 10px;
            font-weight: 700;
            letter-spacing: 2px;
            color: #9c744c;
            margin-bottom: 4px;
        }
        .topbar h1 {
            font-size: 26px;
            color: var(--forest-dark);
            letter-spacing: -.6px;
        }
        .topbar-actions {
            display: flex;
            align-items: center;
            gap: 10px;
        }
        .btn {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 10px 16px;
            border-radius: 10px;
            font-size: 12px;
            font-weight: 600;
            cursor: pointer;
            transition: .2s;
            border: 1px solid transparent;
        }
        .btn-primary {
            background: linear-gradient(135deg, var(--forest), var(--forest-light));
            color: #fff;
            box-shadow: 0 6px 16px rgba(31,75,59,.18);
        }
        .btn-primary:hover { transform: translateY(-1px); }
        .btn-outline {
            background: #fff;
            color: var(--forest-dark);
            border-color: var(--line);
        }
        .btn-outline:hover { background: var(--sage); }

        /* Alert Toast */
        .alert {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 13px 16px;
            border-radius: 12px;
            background: #e6f4ea;
            border: 1px solid #b9e0c5;
            color: #1f5c34;
            font-size: 12px;
            font-weight: 600;
            margin-bottom: 20px;
        }

        /* KPI Stats */
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
            gap: 18px;
            margin-bottom: 24px;
        }
        .stat-card {
            background: var(--surface);
            border: 1px solid var(--line);
            border-radius: var(--radius);
            padding: 20px;
            box-shadow: var(--shadow);
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            transition: .2s ease;
        }
        .stat-card:hover {
            transform: translateY(-3px);
            box-shadow: 0 14px 34px rgba(19, 44, 35, .08);
        }
        .stat-card p {
            font-size: 12px;
            color: var(--muted);
            font-weight: 500;
            margin-bottom: 6px;
        }
        .stat-card h3 {
            font-size: 24px;
            color: var(--forest-dark);
            letter-spacing: -.5px;
            margin-bottom: 4px;
        }
        .stat-card small {
            font-size: 11px;
            color: #8b9991;
        }
        .stat-icon {
            width: 46px;
            height: 46px;
            border-radius: 13px;
            display: grid;
            place-items: center;
            font-size: 20px;
            flex-shrink: 0;
        }
        .ico-green { background: #e6f2ea; color: #24643f; }
        .ico-gold  { background: var(--gold-soft); color: #bd7831; }
        .ico-blue  { background: #e7f0f5; color: #2e6782; }
        .ico-amber { background: #fff6df; color: #c78b18; }

        /* Panels */
        .panel {
            background: var(--surface);
            border: 1px solid var(--line);
            border-radius: var(--radius);
            box-shadow: var(--shadow);
            margin-bottom: 24px;
            overflow: hidden;
        }
        .panel-head {
            padding: 20px 24px;
            border-bottom: 1px solid var(--line);
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 14px;
            flex-wrap: wrap;
        }
        .panel-head .eyebrow {
            font-size: 9px;
            font-weight: 700;
            letter-spacing: 1.8px;
            color: #9c744c;
            margin-bottom: 3px;
        }
        .panel-head h2 {
            font-size: 18px;
            color: var(--forest-dark);
            letter-spacing: -.3px;
        }
        .search-box {
            position: relative;
            min-width: 240px;
        }
        .search-box input {
            width: 100%;
            padding: 9px 14px 9px 36px;
            border: 1.5px solid var(--line);
            border-radius: 10px;
            font-family: inherit;
            font-size: 12px;
            background: #f9fbfa;
            color: var(--text);
            transition: .2s;
        }
        .search-box input:focus {
            outline: none;
            border-color: var(--forest);
            background: #fff;
        }
        .search-box span {
            position: absolute;
            left: 12px;
            top: 50%;
            transform: translateY(-50%);
            font-size: 13px;
            color: #8b9991;
        }

        /* Table */
        .table-wrap { overflow-x: auto; }
        table {
            width: 100%;
            border-collapse: collapse;
            font-size: 12.5px;
        }
        th, td {
            padding: 14px 18px;
            text-align: left;
            border-bottom: 1px solid #eef2ef;
            vertical-align: middle;
        }
        thead th {
            background: #f7faf8;
            font-size: 11px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: .6px;
            color: #5c6e64;
            white-space: nowrap;
        }
        tbody tr { transition: background .15s; }
        tbody tr:hover { background: #f8fbf9; }
        tbody tr:last-child td { border-bottom: none; }

        .cell-main { font-weight: 600; color: var(--forest-dark); display: block; }
        .cell-sub { font-size: 11px; color: var(--muted); display: block; margin-top: 2px; }

        .badges { display: flex; flex-wrap: wrap; gap: 5px; }
        .badge {
            display: inline-block;
            padding: 3px 9px;
            border-radius: 99px;
            font-size: 10px;
            font-weight: 600;
            background: var(--sage);
            color: #24573b;
        }
        .badge-paket {
            background: #eef4f1;
            color: var(--forest-dark);
            border: 1px solid #dce6e0;
        }
        .rating-pill {
            display: inline-flex;
            align-items: center;
            gap: 4px;
            background: #fff6e0;
            color: #b7770d;
            font-weight: 700;
            font-size: 11px;
            padding: 4px 10px;
            border-radius: 99px;
            white-space: nowrap;
        }
        .price {
            font-weight: 700;
            color: var(--forest);
            white-space: nowrap;
        }

        .actions { display: flex; gap: 7px; }
        .btn-sm {
            padding: 6px 11px;
            border-radius: 8px;
            font-size: 11px;
            font-weight: 600;
            transition: .15s;
        }
        .btn-edit {
            background: #e7f3ec;
            color: #1f5c39;
        }
        .btn-edit:hover { background: #d4eade; }
        .btn-del {
            background: var(--danger-bg);
            color: var(--danger);
        }
        .btn-del:hover { background: #f9d8d5; }

        .empty-row {
            text-align: center;
            padding: 34px 20px;
            color: var(--muted);
            font-size: 13px;
        }

        @media (max-width: 900px) {
            .sidebar {
                position: relative;
                width: 100%;
                inset: auto;
                padding: 16px 20px;
            }
            .nav-label, .admin-profile { display: none; }
            .side-nav {
                display: flex;
                overflow-x: auto;
                margin-top: 14px;
                padding-bottom: 4px;
            }
            .side-nav a { white-space: nowrap; padding: 9px 12px; font-size: 12px; }
            .main { margin-left: 0; padding: 20px 16px 36px; }
        }
    </style>
</head>
<body>
    <aside class="sidebar">
        <a class="brand" href="admin_index.php">
            <span class="brand-icon">✦</span>
            <div class="brand-text">
                <strong>Muara<span>Jaya</span></strong>
                <small>ADMIN PANEL</small>
            </div>
        </a>

        <p class="nav-label">NAVIGASI</p>
        <nav class="side-nav">
            <a class="active" href="#" onclick="showTab('overview', this); return false;"><span class="ico">⌂</span> Overview</a>
            <a href="#" onclick="showTab('pesanan', this); return false;"><span class="ico">▤</span> Data Pesanan</a>
            <a href="#" onclick="showTab('ulasan', this); return false;"><span class="ico">★</span> Ulasan & Rating</a>
            <a href="index.php" target="_blank"><span class="ico">↗</span> Lihat Website</a>
            <a href="admin_logout.php"><span class="ico">⎋</span> Keluar</a>
        </nav>

        <div class="admin-profile">
            <div class="avatar"><?= strtoupper(substr($_SESSION['admin_nama'], 0, 1)) ?></div>
            <div>
                <strong><?= htmlspecialchars($_SESSION['admin_nama']) ?></strong>
                <small>Administrator Aktif</small>
            </div>
        </div>
    </aside>

    <main class="main">
        <header class="topbar">
            <div>
                <p class="eyebrow">SELAMAT DATANG, <?= htmlspecialchars(strtoupper($_SESSION['admin_nama'])) ?></p>
                <h1>Dashboard Admin</h1>
            </div>
            <div class="topbar-actions">
                <a class="btn btn-outline" href="index.php" target="_blank">↗ Website</a>
                <a class="btn btn-primary" href="admin_logout.php">Logout</a>
            </div>
        </header>

        <?php if ($status === 'pesanan_dihapus'): ?>
            <div class="alert">✓ Data pemesanan berhasil dihapus.</div>
        <?php elseif ($status === 'ulasan_dihapus'): ?>
            <div class="alert">✓ Ulasan pengunjung berhasil dihapus.</div>
        <?php endif; ?>

        <section class="stats-grid">
            <article class="stat-card">
                <div>
                    <p>Total Pesanan</p>
                    <h3><?= (int)$stat_pesanan['total'] ?></h3>
                    <small>Reservasi tercatat</small>
                </div>
                <div class="stat-icon ico-green">▤</div>
            </article>

            <article class="stat-card">
                <div>
                    <p>Total Pendapatan</p>
                    <h3 style="font-size:20px;">Rp <?= number_format($stat_pesanan['omzet'], 0, ',', '.') ?></h3>
                    <small>Akumulasi tagihan</small>
                </div>
                <div class="stat-icon ico-gold">Rp</div>
            </article>

            <article class="stat-card">
                <div>
                    <p>Total Peserta</p>
                    <h3><?= (int)$stat_pesanan['total_peserta'] ?></h3>
                    <small>Orang terdaftar</small>
                </div>
                <div class="stat-icon ico-blue">☺</div>
            </article>

            <article class="stat-card">
                <div>
                    <p>Rating Rata-rata</p>
                    <h3><?= number_format((float)$stat_ulasan['rata'], 1) ?> / 5</h3>
                    <small><?= (int)$stat_ulasan['total'] ?> ulasan masuk</small>
                </div>
                <div class="stat-icon ico-amber">★</div>
            </article>
        </section>

        <!-- Panel Pemesanan -->
        <section class="panel" id="pesanan">
            <div class="panel-head">
                <div>
                    <p class="eyebrow">KELOLA RESERVASI</p>
                    <h2>Daftar Pemesanan Paket</h2>
                </div>
                <div class="search-box">
                    <span>⌕</span>
                    <input type="text" id="searchPesanan" placeholder="Cari nama atau paket..." onkeyup="filterTable('searchPesanan', 'tabelPesanan')">
                </div>
            </div>

            <div class="table-wrap">
                <table id="tabelPesanan">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Pemesan</th>
                            <th>Paket Wisata</th>
                            <th>Durasi</th>
                            <th>Layanan</th>
                            <th>Total Tagihan</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php $no = 1; while ($row = mysqli_fetch_assoc($pesanan)) : ?>
                        <tr>
                            <td><?= $no++ ?></td>
                            <td>
                                <span class="cell-main"><?= htmlspecialchars($row['nama_pemesan']) ?></span>
                                <span class="cell-sub"><?= htmlspecialchars($row['no_hp']) ?></span>
                            </td>
                            <td>
                                <span class="badge badge-paket"><?= htmlspecialchars($row['paket_wisata']) ?></span>
                                <span class="cell-sub">Tgl: <?= date('d M Y', strtotime($row['tanggal_pesan'])) ?></span>
                            </td>
                            <td>
                                <span class="cell-main"><?= (int)$row['waktu_pelaksanaan'] ?> Hari</span>
                                <span class="cell-sub"><?= (int)$row['jumlah_peserta'] ?> Peserta</span>
                            </td>
                            <td>
                                <div class="badges">
                                    <?= $row['layanan_penginapan'] ? '<span class="badge">Penginapan</span>' : '' ?>
                                    <?= $row['layanan_transportasi'] ? '<span class="badge">Transport</span>' : '' ?>
                                    <?= $row['layanan_makanan'] ? '<span class="badge">Makanan</span>' : '' ?>
                                </div>
                            </td>
                            <td class="price">Rp <?= number_format($row['jumlah_tagihan'], 0, ',', '.') ?></td>
                            <td>
                                <div class="actions">
                                    <a href="edit.php?id=<?= $row['id'] ?>" class="btn-sm btn-edit">Edit</a>
                                    <a href="admin_index.php?hapus_pesanan=<?= $row['id'] ?>" class="btn-sm btn-del" onclick="return confirm('Yakin ingin menghapus pesanan ini?')">Hapus</a>
                                </div>
                            </td>
                        </tr>
                        <?php endwhile; ?>
                        <?php if (mysqli_num_rows($pesanan) == 0): ?>
                        <tr><td colspan="7" class="empty-row">Belum ada data pemesanan masuk.</td></tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </section>

        <!-- Panel Ulasan -->
        <section class="panel" id="ulasan">
            <div class="panel-head">
                <div>
                    <p class="eyebrow">MODERASI PENGUNJUNG</p>
                    <h2>Daftar Ulasan & Rating</h2>
                </div>
                <div class="search-box">
                    <span>⌕</span>
                    <input type="text" id="searchUlasan" placeholder="Cari pengunjung atau komentar..." onkeyup="filterTable('searchUlasan', 'tabelUlasan')">
                </div>
            </div>

            <div class="table-wrap">
                <table id="tabelUlasan">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Pengunjung</th>
                            <th>Rating</th>
                            <th>Komentar</th>
                            <th>Tanggal</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php $no = 1; while ($u = mysqli_fetch_assoc($ulasan)) : ?>
                        <tr>
                            <td><?= $no++ ?></td>
                            <td><span class="cell-main"><?= htmlspecialchars($u['nama_pengunjung']) ?></span></td>
                            <td><span class="rating-pill">★ <?= (int)$u['rating'] ?>/5</span></td>
                            <td style="max-width:340px; color:#4b5c53;"><?= htmlspecialchars($u['komentar']) ?></td>
                            <td style="white-space:nowrap; color:var(--muted); font-size:11.5px;"><?= date('d M Y', strtotime($u['created_at'])) ?></td>
                            <td>
                                <a href="admin_index.php?hapus_ulasan=<?= $u['id'] ?>" class="btn-sm btn-del" onclick="return confirm('Yakin ingin menghapus ulasan ini?')">Hapus</a>
                            </td>
                        </tr>
                        <?php endwhile; ?>
                        <?php if (mysqli_num_rows($ulasan) == 0): ?>
                        <tr><td colspan="6" class="empty-row">Belum ada ulasan pengunjung.</td></tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </section>
    </main>

    <script>
        function filterTable(inputId, tableId) {
            const filter = document.getElementById(inputId).value.toLowerCase();
            const rows = document.querySelectorAll('#' + tableId + ' tbody tr');
            rows.forEach(row => {
                if (row.querySelector('.empty-row')) return;
                row.style.display = row.textContent.toLowerCase().includes(filter) ? '' : 'none';
            });
        }

        function showTab(tab, el) {
            const stats = document.querySelector('.stats-grid');
            const pesanan = document.getElementById('pesanan');
            const ulasan = document.getElementById('ulasan');

            document.querySelectorAll('.side-nav a').forEach(a => a.classList.remove('active'));
            if (el) el.classList.add('active');

            if (tab === 'overview') {
                stats.style.display = 'grid';
                pesanan.style.display = 'block';
                ulasan.style.display = 'block';
            } else if (tab === 'pesanan') {
                stats.style.display = 'none';
                pesanan.style.display = 'block';
                ulasan.style.display = 'none';
            } else if (tab === 'ulasan') {
                stats.style.display = 'none';
                pesanan.style.display = 'none';
                ulasan.style.display = 'block';
            }

            window.scrollTo({ top: 0, behavior: 'smooth' });
        }

        if (window.location.hash === '#ulasan') {
            const ulasanLink = document.querySelectorAll('.side-nav a')[2];
            showTab('ulasan', ulasanLink);
        }
    </script>
</body>
</html>