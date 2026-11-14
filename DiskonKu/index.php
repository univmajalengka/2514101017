




<?php
// =================================
// FUNGSI MENGHITUNG DISKON
// =================================

function hitungDiskon($totalBelanja) {
    $diskon = 0;

    if ($totalBelanja >= 100000) {
        $diskon = 0.10 * $totalBelanja;
    } elseif ($totalBelanja >= 50000) {
        $diskon = 0.05 * $totalBelanja;
    }

    return $diskon;
}

// Format Rupiah
function rupiah($angka) {
    return "Rp " . number_format($angka, 0, ',', '.');
}

// =================================
// PROSES PERHITUNGAN
// =================================

$totalBelanja = 0;
$diskon = 0;
$totalBayar = 0;
$persen = 0;
$hasil = false;
$error = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $input = $_POST["total_belanja"] ?? "";
    $totalBelanja = (int) preg_replace('/\D/', '', $input);

    if ($input === "" || $totalBelanja <= 0) {
        $error = "Silakan masukkan nominal belanja yang valid!";
    } else {

        $diskon = hitungDiskon($totalBelanja);
        $totalBayar = $totalBelanja - $diskon;

        if ($totalBelanja >= 100000) {
            $persen = 10;
        } elseif ($totalBelanja >= 50000) {
            $persen = 5;
        }

        $hasil = true;
    }
}
?>

<!DOCTYPE html>
<html lang="id">

<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>PinkPay - Ringkasan Pembayaran</title>

<link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

<style>

/* RESET */
* {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
}

body {
    font-family: 'Plus Jakarta Sans', sans-serif;
    background: #fff5f7;
    min-height: 100vh;
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;
    padding: 35px 15px;
    color: #493943;
}

/* BACKGROUND DECORATION */
body::before {
    content: "";
    position: fixed;
    width: 350px;
    height: 350px;
    background: #f9dce5;
    border-radius: 50%;
    top: -170px;
    left: -130px;
    z-index: -1;
}

body::after {
    content: "";
    position: fixed;
    width: 300px;
    height: 300px;
    background: #f5e0e9;
    border-radius: 50%;
    bottom: -150px;
    right: -100px;
    z-index: -1;
}

/* NAVBAR */
.navbar {
    width: 100%;
    max-width: 600px;
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 20px;
}

.logo {
    font-size: 21px;
    font-weight: 800;
    color: #c76c8b;
}

.logo span {
    color: #493943;
}

.nav-label {
    font-size: 10px;
    color: #b18b9b;
    font-weight: 700;
    letter-spacing: 1px;
}

/* KARTU UTAMA */
.container {
    width: 100%;
    max-width: 600px;
    background: #ffffff;
    border-radius: 23px;
    overflow: hidden;
    box-shadow: 0 15px 45px rgba(190, 112, 140, 0.13);
    border: 1px solid #f6e5eb;
}

/* HEADER */
.header {
    background: linear-gradient(120deg, #d98da7, #eab1c3);
    padding: 30px 35px;
    color: white;
    position: relative;
    overflow: hidden;
}

.header::after {
    content: "";
    position: absolute;
    width: 180px;
    height: 180px;
    background: rgba(255,255,255,0.12);
    border-radius: 50%;
    right: -55px;
    top: -90px;
}

.header-label {
    display: inline-block;
    background: rgba(255,255,255,0.23);
    padding: 6px 13px;
    border-radius: 20px;
    font-size: 10px;
    font-weight: 700;
    margin-bottom: 13px;
}

.header h1 {
    font-size: 23px;
    font-weight: 800;
    margin-bottom: 6px;
}

.header p {
    font-size: 12px;
    color: #fff3f7;
}

/* KONTEN */
.content {
    padding: 30px 35px;
}

/* INPUT HEADING */
.input-heading {
    display: flex;
    justify-content: space-between;
    align-items: center;
    gap: 10px;
    margin-bottom: 11px;
}

.input-heading label {
    font-size: 13px;
    font-weight: 700;
}

.input-heading span {
    font-size: 10px;
    color: #b09aa3;
}

/* INPUT */
.input-box {
    display: flex;
    align-items: center;
    border: 1.5px solid #f0dce4;
    background: #fffbfc;
    border-radius: 13px;
    padding: 0 17px;
    transition: 0.3s;
}

.input-box:focus-within {
    border-color: #d98da7;
    box-shadow: 0 0 0 4px #d98da71a;
}

.currency {
    color: #c76c8b;
    font-size: 20px;
    font-weight: 800;
}

.input-box input {
    width: 100%;
    padding: 17px 12px;
    border: none;
    outline: none;
    background: transparent;
    font-family: inherit;
    font-size: 23px;
    font-weight: 800;
    color: #493943;
}

.helper {
    font-size: 10px;
    color: #b09aa3;
    margin-top: 9px;
}

/* NOMINAL CEPAT */
.quick-title {
    font-size: 11px;
    font-weight: 700;
    margin: 20px 0 10px;
    color: #806a75;
}

.quick-amount {
    display: grid;
    grid-template-columns: repeat(4, 1fr);
    gap: 9px;
}

.quick-amount button {
    padding: 11px 4px;
    border: 1px solid #f1dce4;
    border-radius: 9px;
    background: #fff7fa;
    color: #b86d87;
    font-family: inherit;
    font-size: 10px;
    font-weight: 700;
    cursor: pointer;
    transition: 0.2s;
}

.quick-amount button:hover {
    background: #f5dce5;
    border-color: #d98da7;
}

/* BUTTON */
.calculate-btn {
    width: 100%;
    padding: 16px;
    margin-top: 22px;
    border: none;
    border-radius: 12px;
    background: linear-gradient(120deg, #d98da7, #c76c8b);
    color: white;
    font-family: inherit;
    font-size: 13px;
    font-weight: 800;
    cursor: pointer;
    transition: 0.3s;
    box-shadow: 0 6px 15px rgba(199,108,139,0.18);
}

.calculate-btn:hover {
    transform: translateY(-2px);
    box-shadow: 0 9px 20px rgba(199,108,139,0.25);
}

/* ERROR */
.error {
    background: #fff0f1;
    color: #bd465c;
    border-radius: 10px;
    padding: 12px;
    margin-top: 15px;
    font-size: 11px;
}

/* NOTIFIKASI DISKON */
.notification {
    margin-top: 22px;
    background: #eff9f1;
    border: 1px solid #d7efdc;
    color: #438454;
    padding: 14px;
    border-radius: 11px;
    font-size: 11px;
    text-align: center;
    line-height: 1.6;
}

.notification.no-discount {
    background: #fff5e8;
    border-color: #f6e5c9;
    color: #a27a3e;
}

/* RINCIAN PEMBAYARAN */
.result-box {
    background: #fffafd;
    border: 1px solid #f1e3e9;
    border-radius: 15px;
    padding: 21px;
    margin-top: 19px;
}

.result-heading {
    font-size: 12px;
    font-weight: 800;
    margin-bottom: 19px;
    color: #493943;
}

.result-row {
    display: flex;
    justify-content: space-between;
    align-items: center;
    gap: 10px;
    margin-bottom: 16px;
    font-size: 12px;
}

.result-row span {
    color: #95838c;
}

.result-row strong {
    color: #493943;
    font-size: 12px;
    text-align: right;
}

.discount-value {
    color: #479765 !important;
}

.percent {
    display: inline-block;
    background: #e5f5e8;
    color: #479765;
    border-radius: 5px;
    padding: 4px 7px;
    font-size: 9px;
    margin-left: 5px;
}

.divider {
    border-top: 1px dashed #e5d4dc;
    margin: 19px 0;
}

.total-row {
    display: flex;
    justify-content: space-between;
    align-items: center;
    gap: 10px;
}

.total-row span {
    font-size: 13px;
    font-weight: 800;
    color: #493943;
}

.total-row strong {
    font-size: 23px;
    font-weight: 800;
    color: #c76c8b;
    text-align: right;
    overflow-wrap: anywhere;
}

/* TAMPILAN KOSONG */
.empty-result {
    margin-top: 22px;
    background: #fffafd;
    border: 1px dashed #e9cbd7;
    border-radius: 14px;
    padding: 26px 15px;
    text-align: center;
    color: #b59ca8;
    font-size: 11px;
    line-height: 1.8;
}

.empty-icon {
    font-size: 30px;
    margin-bottom: 8px;
}

/* KETENTUAN DISKON */
.rules {
    margin-top: 25px;
    padding-top: 19px;
    border-top: 1px solid #f3e8ed;
}

.rules-title {
    font-size: 11px;
    font-weight: 800;
    margin-bottom: 13px;
}

.rules-grid {
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: 8px;
}

.rule-item {
    background: #fff5f8;
    border-radius: 9px;
    padding: 12px 5px;
    text-align: center;
}

.rule-item p {
    font-size: 9px;
    color: #a58c98;
    margin-bottom: 5px;
}

.rule-item strong {
    color: #c76c8b;
    font-size: 15px;
}

/* FOOTER */
.footer {
    text-align: center;
    color: #b49ca8;
    font-size: 10px;
    padding: 20px 10px 0;
}

/* RESPONSIVE */
@media(max-width: 500px) {
    .header {
        padding: 25px 23px;
    }

    .content {
        padding: 24px 22px;
    }

    .header h1 {
        font-size: 20px;
    }

    .input-box input {
        font-size: 20px;
    }

    .quick-amount {
        grid-template-columns: repeat(2, 1fr);
    }

    .total-row strong {
        font-size: 19px;
    }

    .navbar {
        padding: 0 5px;
    }
}

</style>
</head>

<body>

<!-- NAVBAR -->
<nav class="navbar">
    <div class="logo">Pink<span>Pay.</span></div>
    <div class="nav-label">SMART PAYMENT</div>
</nav>

<!-- KARTU UTAMA -->
<div class="container">

    <!-- HEADER -->
    <div class="header">

        <div class="header-label">
            KASIR UTAMA
        </div>

        <h1>Ringkasan Pembayaran</h1>

        <p>
            Rincian total belanja dan potongan harga pelanggan
        </p>

    </div>

    <!-- ISI KARTU -->
    <div class="content">

        <!-- FORM INPUT -->
        <form method="POST" action="">

            <div class="input-heading">
                <label>Total Belanja Anda</label>
                <span>Otomatis format titik</span>
            </div>

            <div class="input-box">

                <span class="currency">Rp</span>

                <input
                    type="text"
                    name="total_belanja"
                    id="totalBelanja"
                    placeholder="0"
                    inputmode="numeric"
                    autocomplete="off"
                    value="<?php
                    echo $hasil
                        ? number_format($totalBelanja, 0, ',', '.')
                        : '';
                    ?>"
                    required
                >

            </div>

            <p class="helper">
                Masukkan nominal tanpa titik atau koma.
            </p>

            <!-- NOMINAL CEPAT -->
            <p class="quick-title">
                Pilih Nominal Belanja
            </p>

            <div class="quick-amount">

                <button type="button" onclick="pilihNominal(30000)">
                    Rp 30.000
                </button>

                <button type="button" onclick="pilihNominal(75000)">
                    Rp 75.000
                </button>

                <button type="button" onclick="pilihNominal(120000)">
                    Rp 120.000
                </button>

                <button type="button" onclick="pilihNominal(250000)">
                    Rp 250.000
                </button>

            </div>

            <!-- TOMBOL HITUNG -->
            <button type="submit" class="calculate-btn">
                Hitung Total Pembayaran &nbsp; →
            </button>

        </form>

        <!-- ERROR -->
        <?php if ($error != ""): ?>

            <div class="error">
                <?php echo htmlspecialchars($error); ?>
            </div>

        <?php endif; ?>

        <!-- HASIL PERHITUNGAN -->
        <?php if ($hasil): ?>

            <div class="notification <?php
                echo $persen == 0 ? 'no-discount' : '';
            ?>">

                <?php if ($persen == 10): ?>

                    🎉 Selamat! Anda mendapatkan
                    <strong>Diskon Maksimal 10%</strong>.

                <?php elseif ($persen == 5): ?>

                    ✨ Selamat! Anda mendapatkan
                    <strong>Diskon 5%</strong>.

                <?php else: ?>

                    🛍️ Belanja lebih banyak untuk mendapatkan diskon!

                <?php endif; ?>

            </div>

            <!-- RINCIAN -->
            <div class="result-box">

                <div class="result-heading">
                    Rincian Pembayaran
                </div>

                <div class="result-row">

                    <span>Subtotal Belanja</span>

                    <strong>
                        <?php echo rupiah($totalBelanja); ?>
                    </strong>

                </div>

                <div class="result-row">

                    <span>
                        Potongan Diskon

                        <span class="percent">
                            <?php echo $persen; ?>%
                        </span>
                    </span>

                    <strong class="discount-value">
                        - <?php echo rupiah($diskon); ?>
                    </strong>

                </div>

                <div class="divider"></div>

                <div class="total-row">

                    <span>Total Bayar</span>

                    <strong>
                        <?php echo rupiah($totalBayar); ?>
                    </strong>

                </div>

            </div>

        <?php else: ?>

            <div class="empty-result">

                <div class="empty-icon">🛍️</div>

                <strong>Belum Ada Perhitungan</strong>

                <p>
                    Masukkan total belanja terlebih dahulu.<br>
                    Hasil pembayaran akan muncul di sini.
                </p>

            </div>

        <?php endif; ?>

        <!-- KETENTUAN DISKON -->
        <div class="rules">

            <div class="rules-title">
                Ketentuan Diskon
            </div>

            <div class="rules-grid">

                <div class="rule-item">
                    <p>Di bawah 50rb</p>
                    <strong>0%</strong>
                </div>

                <div class="rule-item">
                    <p>50rb - 99rb</p>
                    <strong>5%</strong>
                </div>

                <div class="rule-item">
                    <p>100rb ke atas</p>
                    <strong>10%</strong>
                </div>

            </div>

        </div>

    </div>

</div>

<!-- FOOTER -->
<div class="footer">
    © 2026 PinkPay. Smart & Simple Payment Calculator.
</div>

<!-- JAVASCRIPT -->
<script>

// Input nominal
const input = document.getElementById("totalBelanja");

// Format angka otomatis
input.addEventListener("input", function() {

    let angka = this.value.replace(/\D/g, "");

    this.value = angka
        ? Number(angka).toLocaleString("id-ID")
        : "";

});

// Tombol nominal cepat
function pilihNominal(nominal) {

    input.value = nominal.toLocaleString("id-ID");

}

</script>

</body>
</html>
