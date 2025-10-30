<?php
require_once 'config.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id          = $_POST['id'] ?? '';
    $nama_produk = trim($_POST['nama_produk'] ?? '');
    $deskripsi   = trim($_POST['deskripsi'] ?? '');
    $harga       = $_POST['harga'] ?? '';
    $stok        = $_POST['stok'] ?? '';
    $gambar_url  = trim($_POST['gambar_url'] ?? '');
    $category    = trim($_POST['category'] ?? 'tops');

    $errors = [];
    if ($id === '' || !filter_var($id, FILTER_VALIDATE_INT, ['options'=>['min_range'=>1]])) {
        $errors[] = 'ID tidak valid.';
    }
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
        header('Location: edit.php?id='.(int)$id.'&error='.urlencode(implode(' ', $errors)));
        exit;
    }

    try {
        $sql = 'UPDATE produk SET nama_produk=?, deskripsi=?, harga=?, stok=?, gambar_url=?, category=? WHERE id=?';
        $stmt = $pdo->prepare($sql);
        $stmt->execute([$nama_produk, $deskripsi, (int)$harga, (int)$stok, $gambar_url ?: null, $category ?: 'tops', (int)$id]);
        header('Location: index.php?status=edit_sukses');
        exit;
    } catch (PDOException $e) {
        header('Location: edit.php?id='.(int)$id.'&error='.urlencode('Gagal update data.'));
        exit;
    }
}

header('Location: index.php');
exit;
?>