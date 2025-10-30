<?php
require_once 'config.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Ambil dan sanitasi input dasar
    $nama_produk = trim($_POST['nama_produk'] ?? '');
    $deskripsi   = trim($_POST['deskripsi'] ?? '');
    $harga       = $_POST['harga'] ?? '';
    $stok        = $_POST['stok'] ?? '';
    $gambar_url  = trim($_POST['gambar_url'] ?? '');
    $category    = trim($_POST['category'] ?? 'tops');

    $errors = [];

    // Validasi
    if ($nama_produk === '' || mb_strlen($nama_produk) > 255) {
        $errors[] = 'Nama produk wajib dan maksimal 255 karakter.';
    }
    if ($harga === '' || !filter_var($harga, FILTER_VALIDATE_INT, ['options' => ['min_range' => 0]])) {
        $errors[] = 'Harga harus bilangan bulat >= 0.';
    }
    if ($stok === '' || !filter_var($stok, FILTER_VALIDATE_INT, ['options' => ['min_range' => 0]])) {
        $errors[] = 'Stok harus bilangan bulat >= 0.';
    }
    if ($gambar_url !== '' && !filter_var($gambar_url, FILTER_VALIDATE_URL)) {
        $errors[] = 'URL gambar tidak valid.';
    }

    if ($errors) {
        header('Location: tambah.php?error=' . urlencode(implode(' ', $errors)));
        exit;
    }

    try {
        $sql = 'INSERT INTO produk (nama_produk, deskripsi, harga, stok, gambar_url, category) VALUES (?, ?, ?, ?, ?, ?)';
        $stmt = $pdo->prepare($sql);
        $stmt->execute([$nama_produk, $deskripsi, (int)$harga, (int)$stok, $gambar_url ?: null, $category ?: 'tops']);
        header('Location: index.php?status=tambah_sukses');
        exit;
    } catch (PDOException $e) {
        header('Location: tambah.php?error=' . urlencode('Gagal menyimpan data.'));
        exit;
    }
}

header('Location: index.php');
exit;
?>