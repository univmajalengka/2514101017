-- CREATE DATABASE IF NOT EXISTS db_wisata;
-- USE db_wisata;

CREATE TABLE IF NOT EXISTS admin (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    nama_lengkap VARCHAR(100) NOT NULL
);

CREATE TABLE IF NOT EXISTS pemesanan (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nama_pemesan VARCHAR(100) NOT NULL,
    no_hp VARCHAR(20) NOT NULL,
    paket_wisata VARCHAR(100) NOT NULL,
    tanggal_pesan DATE NOT NULL,
    waktu_pelaksanaan INT NOT NULL,
    jumlah_peserta INT NOT NULL,
    layanan_penginapan TINYINT(1) DEFAULT 0,
    layanan_transportasi TINYINT(1) DEFAULT 0,
    layanan_makanan TINYINT(1) DEFAULT 0,
    harga_paket INT NOT NULL,
    jumlah_tagihan INT NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS ulasan (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nama_pengunjung VARCHAR(100) NOT NULL,
    rating INT NOT NULL,
    komentar TEXT NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

INSERT INTO admin (username, password, nama_lengkap)
VALUES ('admin', 'admin123', 'Administrator Muara Jaya');