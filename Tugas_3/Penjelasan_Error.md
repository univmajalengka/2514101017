# Tugas Pertemuan 10–11: Menangani Error di Aplikasi

- **Nama:** Anis Pertiwi
- **NPM:** 2514101017

---

## 1. Identifikasi Error, Pesan Error, Penjelasan, dan Cara Perbaikan

### A. `koneksi.php`

1. **Tag penutup PHP berlebih (`?>`) di awal file**
   - **Simulasi / Pesan Error:** Output tidak terduga atau *warning* `Cannot modify header information - headers already sent by` saat redirect di file lain.
   - **Penjelasan:** Terdapat `?>` sebelum pembuka `<?php`, sehingga karakter *newline*/spasi di antaranya terkirim sebagai output ke *browser* lebih awal.
   - **Perbaikan:** Hapus `?>` yang berada di baris paling atas sebelum `<?php`.

2. **Karakter *backslash* (`\$`) pada nama variabel**
   - **Simulasi / Pesan Error:** `Parse error: syntax error, unexpected '\'`
   - **Penjelasan:** Penulisan variabel PHP menggunakan `\$server`, `\$user`, dan seterusnya tidak valid karena karakter `\` di depan `$` tidak sesuai sintaks variabel PHP.
   - **Perbaikan:** Ubah menjadi variabel standar tanpa *backslash*: `$server`, `$user`, `$password`, `$nama_database`, dan `$db`.

3. **Posisi `die(...)` di luar blok `if (!\$db)`**
   - **Simulasi / Pesan Error:** Aplikasi selalu berhenti di pesan `"Gagal terhubung dengan database: ..."` meskipun koneksi berhasil (atau `mysqli_connect_error()` kosong saat sukses).
   - **Penjelasan:** Kurung kurawal penutup `}` diletakkan sebelum `die(...)`, sehingga fungsi `die()` selalu tereksekusi tanpa syarat.
   - **Perbaikan:** Masukkan `die("Gagal terhubung dengan database: " . mysqli_connect_error());` ke dalam blok `if (!$db)`.

4. **Kredensial & nama database (`$password = "12345"`, `$nama_database = "pendaftaran_siswa"`)**
   - **Simulasi / Pesan Error:** `Warning: mysqli_connect(): (HY000/1045): Access denied for user 'root'@'localhost' (using password: YES)` atau `Unknown database 'pendaftaran_siswa'`.
   - **Penjelasan:** Password default XAMPP/Laragon umumnya kosong (`""`), dan database `pendaftaran_siswa` perlu dibuat terlebih dahulu sebelum koneksi sukses.
   - **Perbaikan:** Sesuaikan `$password` (misalnya `""` jika tanpa password) dan buat database `pendaftaran_siswa` di MySQL/MariaDB.

---

### B. Script SQL (`calon_siswa.sql`)

1. **Nama tabel dan kolom mengandung spasi tanpa *backtick* (`calon siswa`, `sekolah asal`)**
   - **Simulasi / Pesan Error:** `You have an error in your SQL syntax ... near 'siswa'` atau `near 'asal'`.
   - **Penjelasan:** Nama identifier SQL yang dipisah spasi harus diapit tanda *backtick* (`` ` ``) atau lebih baik menggunakan *underscore* (`calon_siswa`, `sekolah_asal`) agar konsisten dengan *query* PHP.
   - **Perbaikan:** Gunakan nama `calon_siswa` dan `sekolah_asal` tanpa spasi.

2. **Sintaks `AUTO INCREMENT` dan `ENGINE` kurang tepat**
   - **Simulasi / Pesan Error:** `You have an error in your SQL syntax ... near 'AUTO INCREMENT'` atau `near 'InnoDB'`.
   - **Penjelasan:** Penulisan `AUTO INCREMENT` yang benar menggunakan *underscore* (`AUTO_INCREMENT`), dan penulisan *storage engine* menggunakan tanda sama dengan (`ENGINE=InnoDB`).
   - **Perbaikan:** Gunakan `AUTO_INCREMENT` dan `ENGINE=InnoDB`.

3. **Tanda *backtick* (`) tidak seimbang pada kolom `nama`**
   - **Simulasi / Pesan Error:** `You have an error in your SQL syntax ... near '`nama VARCHAR (64) NOT NULL'`
   - **Penjelasan:** Ada satu tanda `` ` `` di depan `nama`, tetapi tidak ada pasangannya di akhir nama kolom.
   - **Perbaikan:** Tulis `` `nama` VARCHAR(64) NOT NULL ``.

4. **Penulisan `COLLATE` dan `AUTO_INCREMENT = 13`**
   - **Simulasi / Pesan Error:** `You have an error in your SQL syntax ... near 'latinl swedish_ci'` atau `near '$=13$'`.
   - **Penjelasan:** Nama *collation* yang valid adalah `latin1_swedish_ci` (angka `1`, bukan huruf `l`, dan menggunakan *underscore*), serta nilai awal *auto increment* ditulis `AUTO_INCREMENT=13`.
   - **Perbaikan:** Perbaiki menjadi `COLLATE='latin1_swedish_ci'` dan `AUTO_INCREMENT=13`.

---

### C. `form-daftar.php` (`Form-daftar.php`)

1. **Deklarasi `<!DOCTYPE html>` tidak lengkap**
   - **Simulasi / Pesan Error:** *Browser* masuk ke *Quirks Mode* (tidak memicu *fatal error* PHP, tetapi memengaruhi standar *rendering* HTML).
   - **Penjelasan:** Tertulis `<DOCTYPE>` alih-alih `<!DOCTYPE html>`.
   - **Perbaikan:** Ganti menjadi `<!DOCTYPE html>`.

2. **Posisi tag `<title>` berada di dalam `<body>`**
   - **Simulasi / Pesan Error:** Tidak memunculkan *error* sintaks, namun secara semantik HTML `<title>` seharusnya berada di dalam `<head>`.
   - **Penjelasan:** Elemen metadata judul halaman berada di bagian `<head>`.
   - **Perbaikan:** Pindahkan `<title>Formulir Pendaftaran Siswa Baru | SMK Coding</title>` ke dalam `<head>`.

3. **Penempatan tag penutup `</form>` dan `</fieldset>` tertukar**
   - **Simulasi / Pesan Error:** Struktur DOM HTML tidak rapi/tidak valid secara *markup*.
   - **Penjelasan:** `<fieldset>` dibuka di dalam `<form>`, sehingga `</fieldset>` harus ditutup sebelum `</form>`.
   - **Perbaikan:** Tutup `</fieldset>` terlebih dahulu, lalu tutup `</form>`.

4. **Tag `<p>` kosong yang tidak tertutup dan atribut `value` pada `<option>`**
   - **Simulasi / Pesan Error:** Paragraf kosong berlebih pada tampilan; pada `<select>`, jika atribut `value` tidak ditulis eksplisit, nilai yang terkirim mengikuti teks opsi.
   - **Penjelasan:** Menambahkan atribut `value="..."` pada setiap `<option>` membuat data yang dikirim ke `$_POST['agama']` lebih jelas dan konsisten.
   - **Perbaikan:** Rapikan tag `<p>` dan tambahkan atribut `value` pada elemen `<option>`.

---

### D. `proses-pendaftaran-2.php`

1. **Karakter `\$` pada variabel dan variabel `$sekolah` yang belum didefinisikan**
   - **Simulasi / Pesan Error:** `Parse error: syntax error, unexpected '\'` dan `Undefined variable: sekolah`.
   - **Penjelasan:** Variabel ditulis dengan `\$`, serta baris pengambilan data `sekolah_asal` kehilangan tanda `$` dan nama variabelnya (`$sekolah`) tidak sesuai dengan *query* `'$sekolah'`.
   - **Perbaikan:** Ambil input dengan `$sekolah = $_POST['sekolah_asal'];` dan gunakan variabel tanpa `\$`.

2. **Akses langsung array `$_POST` tanpa pengecekan kunci (`isset` / *null coalescing*)**
   - **Simulasi / Pesan Error:** `Warning: Undefined array key "jenis_kelamin"` jika tombol **Daftar** diklik saat *radio button* jenis kelamin belum dipilih.
   - **Penjelasan:** *Radio button* tidak mengirimkan nilai ke `$_POST` apabila tidak ada opsi yang dipilih pengguna.
   - **Perbaikan:** Gunakan pengecekan aman, misalnya `$_POST['jenis_kelamin'] ?? ''` dan validasi input kosong sebelum menyimpan.

3. **Logika percabangan `if ($query) { } else { }` kosong dan *redirect* selalu berjalan**
   - **Simulasi / Pesan Error:** Tidak ada *error* PHP, tetapi **logika aplikasi keliru** (*logic error*): baik query berhasil maupun gagal, kedua `header('Location: ...')` selalu dijalankan berurutan (yang kedua menimpa yang pertama) dan blok `if ($query)` tidak melakukan apa pun.
   - **Penjelasan:** Kondisi `if ($query)` dan `else` dibiarkan kosong, lalu kode `header(...)` diletakkan di luar percabangan.
   - **Perbaikan:** Letakkan `header('Location: index.php?status=sukses');` di dalam blok `if ($query)` dan `header('Location: index.php?status=gagal');` di dalam blok `else` (sertakan `exit;` setelah `header()`).

4. **Penulisan SQL `VALUE` dan *SQL Injection***
   - **Simulasi / Pesan Error:** *Query* bisa gagal jika data mengandung tanda kutip tunggal (`'`) atau rentan terhadap *SQL Injection*.
   - **Penjelasan:** Kata kunci standar SQL adalah `VALUES`, dan penyisipan variabel langsung ke string SQL berisiko error tanda kutip maupun injeksi SQL.
   - **Perbaikan:** Gunakan `VALUES` serta *prepared statement* (`mysqli_prepare` / `bind_param`) sebagai praktik terbaik penanganan data & error database.

---

## 2. Ringkasan Best Practice Penanganan Error

- Aktifkan pelaporan error saat pengembangan agar *syntax error* dan *warning* cepat terdeteksi.
- Validasi input dan kunci array (`$_POST`) sebelum diproses.
- Pisahkan alur sukses dan gagal pada *redirect* (`header('Location: ...')`) dan akhiri dengan `exit;`.
- Gunakan *prepared statement* untuk keamanan dan konsistensi penyimpanan data.