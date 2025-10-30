# ALKHRAFF Catalog

Aplikasi katalog produk sederhana untuk menampilkan, menambah, mengedit, dan menghapus produk fashion streetwear. Dibangun dengan PHP (PDO), HTML, CSS, dan sedikit JavaScript murni. Tema aplikasi menggunakan latar putih dengan aksen biru, serta pengalaman katalog yang menampilkan detail (harga, stok, tombol) hanya setelah pengguna menekan tombol "Lihat Katalog".

## Fitur
- Autentikasi sederhana (login/logout admin)
- CRUD Produk:
  - Tambah produk (nama, deskripsi, harga, stok, gambar URL, kategori)
  - Edit produk
  - Hapus produk
  - Detail produk
- Katalog dengan:
  - Pencarian nama produk
  - Filter kategori (chip filter)
  - Sortir (Terbaru/Termurah/Termahal)
  - Paginasi
  - Gaya UI terang (white + blue accents)
  - Harga, stok, dan tombol detail muncul setelah klik "Lihat Katalog"
- Notifikasi status (tambah/edit/hapus) yang ramah pengguna

## Kebutuhan Sistem
- Web Server: Apache/Nginx (Laragon/XAMPP/WAMP atau server setara)
- PHP: 7.4+ (direkomendasikan 8.x)
- Ekstensi PHP: PDO (MySQL)
- Database: MySQL/MariaDB
- Browser modern (Chrome, Firefox, Edge, Safari)

## Cara Instalasi dan Konfigurasi
1. Clone atau salin folder proyek ke direktori web server Anda, misalnya:
   - Laragon (Windows): `C:\\laragon\\www\\alkhraff`
2. Buat database dan import skema:
   - Buka phpMyAdmin atau client MySQL lain
   - Buat database (contoh: `alkhraff`)
   - Import file `databases_alkhraff.sql`
3. Konfigurasi koneksi database pada `config.php`:
   - Isi kredensial host, nama database, username, dan password sesuai environment Anda
4. Jalankan aplikasi:
   - Akses melalui browser ke `http://localhost/alkhraff`
5. Login Admin (jika ada kredensial yang disiapkan dalam implementasi Anda) untuk dapat menambah, edit, dan hapus produk.

## Struktur Folder
```
alkhraff/
├─ index.php              # Halaman utama katalog: pencarian, filter, sort, paginasi, grid produk
├─ tambah.php             # Form untuk menambah produk (admin)
├─ edit.php               # Form untuk mengedit produk (admin)
├─ hapus.php              # Aksi hapus produk (admin)
├─ detail.php             # Halaman detail produk
├─ login.php              # Form login admin
├─ logout.php             # Aksi logout admin
├─ proses_tambah.php      # Handler proses simpan produk baru
├─ proses.edit.php        # Handler proses update produk
├─ config.php             # Koneksi database (PDO) & utilitas
├─ databases_alkhraff.sql # Dump/Skema database
└─ image/                 # Folder aset gambar (opsional)
   └─ download (5).jpeg   # Contoh gambar
```

## Penjelasan Singkat Tiap File
- `config.php`
  - Mengatur koneksi PDO ke database dan helper seperti fungsi `e()` untuk escape output (jika tersedia).
- `index.php`
  - Menampilkan daftar produk dengan fitur pencarian, filter kategori (chip), sorting (Terbaru/Termurah/Termahal), dan paginasi.
  - Memakai tema putih + aksen biru.
  - Informasi harga, stok, dan tombol detail/edit/hapus disembunyikan sampai tombol "Lihat Katalog" ditekan.
  - Menampilkan notifikasi status aksi (tambah/edit/hapus) melalui query string.
- `tambah.php`
  - Form untuk menambah produk baru (admin). Menggunakan style tema putih + biru.
- `proses_tambah.php`
  - Memproses data POST dari tambah.php dan menyimpan ke database.
- `edit.php`
  - Form untuk mengedit produk yang sudah ada (admin).
- `proses.edit.php`
  - Memproses data POST dari edit.php untuk memperbarui data di database.
- `hapus.php`
  - Menghapus produk berdasarkan ID (admin) dengan konfirmasi.
- `detail.php`
  - Menampilkan detail produk (nama, deskripsi, harga, stok, gambar). Tetap mengikuti tema aplikasi.
- `login.php`
  - Form login admin (sesi `$_SESSION['is_admin']`).
- `logout.php`
  - Mengakhiri sesi admin.
- `databases_alkhraff.sql`
  - Skema/tabel database untuk produk (dan tabel lain jika diperlukan oleh autentikasi).
- `image/`
  - Direktori untuk menyimpan aset gambar statis (opsional; gambar produk umumnya menggunakan URL).

## Contoh Environment Config (`config.php`)
```php
<?php
// Sesuaikan kredensial ini dengan environment Anda
$db_host = '127.0.0.1';
$db_name = 'alkhraff';
$db_user = 'root';
$db_pass = '';

$dsn = "mysql:host={$db_host};dbname={$db_name};charset=utf8mb4";
$options = [
    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    PDO::ATTR_EMULATE_PREPARES => false,
];

try {
    $pdo = new PDO($dsn, $db_user, $db_pass, $options);
} catch (PDOException $e) {
    exit('Koneksi database gagal: ' . $e->getMessage());
}

// Helper aman untuk output HTML (jika belum ada)
if (!function_exists('e')) {
    function e($str) { return htmlspecialchars($str ?? '', ENT_QUOTES, 'UTF-8'); }
}
```

## Screenshot
![Screenshot Aplikasi](C:\laragon\www\alkhraff\image\gambar.png)

—

Catatan
- Aplikasi menggunakan sesi untuk membedakan admin dan pengunjung. Pastikan session_start tidak konflik di file lain.
- Sorting, filter, dan paginasi dilakukan pada `index.php`. Pastikan parameter URL (search, sort, page) ditangani sesuai kebutuhan.
- Untuk tampilan konsisten, seluruh halaman menggunakan tema putih dan aksen biru, brand "ALKHRAFF" dengan gaya tebal/uppercase.
