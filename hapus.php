<?php
require_once 'config.php';

if (empty($_GET['id']) || !filter_var($_GET['id'], FILTER_VALIDATE_INT, ['options'=>['min_range'=>1]])) {
    header('Location: index.php');
    exit;
}

$id = (int)$_GET['id'];

try {
    $stmt = $pdo->prepare('DELETE FROM produk WHERE id = ?');
    $stmt->execute([$id]);
    header('Location: index.php?status=hapus_sukses');
    exit;
} catch (PDOException $e) {
    header('Location: index.php?status=hapus_gagal');
    exit;
}
?>