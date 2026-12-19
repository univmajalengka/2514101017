<?php
session_start();
include 'koneksi.php';

if (isset($_SESSION['admin_id'])) {
    header("Location: admin_index.php");
    exit;
}

$error = "";
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $username = mysqli_real_escape_string($conn, trim($_POST['username']));
    $password = trim($_POST['password']);

    $q = mysqli_query($conn, "SELECT * FROM admin WHERE username='$username' LIMIT 1");
    $admin = mysqli_fetch_assoc($q);

    if ($admin && $password === $admin['password']) {
        $_SESSION['admin_id'] = $admin['id'];
        $_SESSION['admin_nama'] = $admin['nama_lengkap'];
        header("Location: admin_index.php");
        exit;
    } else {
        $error = "Username atau password salah!";
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Admin | Curug Muara Jaya</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Playfair+Display:wght@600;700&display=swap" rel="stylesheet">
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body {
            font-family: 'DM Sans', Arial, sans-serif;
            min-height: 100vh;
            display: grid;
            place-items: center;
            padding: 20px;
            background: radial-gradient(circle at top right, #2e6049, #153126 60%, #0f241c);
            color: #27352f;
        }
        .login-wrapper {
            width: 100%;
            max-width: 880px;
            display: grid;
            grid-template-columns: 1.05fr .95fr;
            background: #fff;
            border-radius: 22px;
            overflow: hidden;
            box-shadow: 0 30px 70px rgba(0, 0, 0, .35);
        }
        .login-visual {
            position: relative;
            background: url('images/curug-utama.jpg') center/cover no-repeat, #18392e;
            padding: 34px;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            color: #fff;
            min-height: 460px;
        }
        .login-visual::before {
            content: '';
            position: absolute;
            inset: 0;
            background: linear-gradient(180deg, rgba(16, 40, 30, .45), rgba(14, 34, 26, .88));
        }
        .visual-top, .visual-bottom { position: relative; z-index: 1; }
        .brand {
            display: inline-flex;
            align-items: center;
            gap: 11px;
            font-size: 20px;
            font-weight: 700;
            letter-spacing: -.5px;
        }
        .brand-icon {
            width: 40px;
            height: 40px;
            display: grid;
            place-items: center;
            border-radius: 12px;
            background: #d99555;
            color: #17392d;
            font-size: 22px;
        }
        .brand-light { color: #e2b17f; }
        .brand small {
            display: block;
            font-size: 9px;
            letter-spacing: 2px;
            color: #cfe0d5;
            font-weight: 600;
            margin-top: 2px;
        }
        .visual-badge {
            display: inline-block;
            background: rgba(255, 255, 255, .16);
            backdrop-filter: blur(8px);
            border: 1px solid rgba(255, 255, 255, .25);
            color: #f4e6d4;
            font-size: 10px;
            font-weight: 700;
            letter-spacing: 1.4px;
            padding: 6px 12px;
            border-radius: 99px;
            margin-bottom: 12px;
        }
        .visual-bottom h2 {
            font: 600 28px/1.2 'Playfair Display', Georgia, serif;
            margin-bottom: 8px;
        }
        .visual-bottom p {
            font-size: 12px;
            color: #d6e2da;
            line-height: 1.65;
            max-width: 300px;
        }
        .login-form-side {
            padding: 44px 38px;
            display: flex;
            flex-direction: column;
            justify-content: center;
            background: #fff;
        }
        .eyebrow {
            font-size: 10px;
            font-weight: 700;
            letter-spacing: 2px;
            color: #9b754f;
            margin-bottom: 6px;
        }
        .login-form-side h1 {
            font-size: 26px;
            color: #18392e;
            letter-spacing: -.6px;
            margin-bottom: 6px;
        }
        .subtitle {
            font-size: 13px;
            color: #7c8980;
            margin-bottom: 24px;
        }
        .alert-error {
            background: #fdeaea;
            color: #9c2f2f;
            border: 1px solid #f5c2c2;
            padding: 11px 14px;
            border-radius: 10px;
            font-size: 12px;
            margin-bottom: 16px;
        }
        .form-group { margin-bottom: 16px; }
        .form-group label {
            display: block;
            font-size: 12px;
            font-weight: 600;
            color: #214d3d;
            margin-bottom: 7px;
        }
        .input-wrap { position: relative; }
        .form-group input {
            width: 100%;
            padding: 12px 14px;
            border: 1.5px solid #dbe3da;
            border-radius: 10px;
            font-family: inherit;
            font-size: 13px;
            color: #27352f;
            background: #fafcfa;
            transition: .2s;
        }
        .form-group input:focus {
            outline: none;
            border-color: #214d3d;
            background: #fff;
            box-shadow: 0 0 0 4px rgba(33, 77, 61, .1);
        }
        .toggle-pass {
            position: absolute;
            right: 12px;
            top: 50%;
            transform: translateY(-50%);
            background: none;
            border: none;
            color: #7c8980;
            font-size: 12px;
            font-weight: 600;
            cursor: pointer;
        }
        .btn-login {
            width: 100%;
            margin-top: 6px;
            padding: 13px 16px;
            border: none;
            border-radius: 10px;
            background: linear-gradient(135deg, #214d3d, #2f6c54);
            color: #fff;
            font-family: inherit;
            font-size: 13px;
            font-weight: 700;
            cursor: pointer;
            transition: .2s;
            box-shadow: 0 8px 20px rgba(33, 77, 61, .22);
        }
        .btn-login:hover {
            transform: translateY(-2px);
            box-shadow: 0 12px 24px rgba(33, 77, 61, .3);
        }
        .back-link {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 100%;
            margin-top: 18px;
            font-size: 12px;
            color: #6c7c70;
            text-decoration: none;
            font-weight: 500;
            transition: .2s;
        }
        .back-link:hover { color: #18392e; }

        @media (max-width: 760px) {
            .login-wrapper { grid-template-columns: 1fr; max-width: 420px; }
            .login-visual { min-height: 210px; padding: 26px; }
            .login-form-side { padding: 30px 26px; }
        }
    </style>
</head>
<body>
    <div class="login-wrapper">
        <div class="login-visual">
            <div class="visual-top">
                <div class="brand">
                    <span class="brand-icon">✦</span>
                    <span>Muara<span class="brand-light">Jaya</span><small>PANEL ADMIN</small></span>
                </div>
            </div>
            <div class="visual-bottom">
                <span class="visual-badge">ADMIN DASHBOARD</span>
                <h2>Kelola Wisata Lebih Mudah</h2>
                <p>Pantau data pemesanan paket wisata, total tagihan, serta ulasan pengunjung Curug Muara Jaya dalam satu tempat.</p>
            </div>
        </div>

        <div class="login-form-side">
            <p class="eyebrow">AUTENTIKASI</p>
            <h1>Masuk Admin</h1>
            <p class="subtitle">Silakan masukkan akun admin untuk melanjutkan.</p>

            <?php if ($error): ?>
                <div class="alert-error"><?= $error ?></div>
            <?php endif; ?>

            <form method="POST">
                <div class="form-group">
                    <label for="username">Username</label>
                    <input type="text" id="username" name="username" placeholder="Masukkan username" required>
                </div>

                <div class="form-group">
                    <label for="password">Password</label>
                    <div class="input-wrap">
                        <input type="password" id="password" name="password" placeholder="Masukkan password" required>
                        <button type="button" class="toggle-pass" onclick="togglePassword(this)">Lihat</button>
                    </div>
                </div>

                <button type="submit" class="btn-login">Masuk ke Dashboard →</button>
                <a href="index.php" class="back-link">← Kembali ke Beranda</a>
            </form>
        </div>
    </div>

    <script>
        function togglePassword(btn) {
            const input = document.getElementById('password');
            if (input.type === 'password') {
                input.type = 'text';
                btn.textContent = 'Sembunyi';
            } else {
                input.type = 'password';
                btn.textContent = 'Lihat';
            }
        }
    </script>
</body>
</html>