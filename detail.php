<?php
require_once 'config.php';
if (empty($_GET['id']) || !filter_var($_GET['id'], FILTER_VALIDATE_INT, ['options'=>['min_range'=>1]])) { header('Location: index.php'); exit; }
$id=(int)$_GET['id'];
try{
    $stmt=$pdo->prepare('SELECT * FROM produk WHERE id=?');
    $stmt->execute([$id]);
    $produk=$stmt->fetch();
    if(!$produk){ header('Location:index.php?status=produk_tidak_ditemukan'); exit; }
}catch(PDOException $e){ http_response_code(500); die('Terjadi kesalahan.'); }
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Detail Produk</title>
    <style>
        :root{
            --bg:#ffffff; /* latar putih */
            --card:#ffffff; /* kartu putih */
            --muted:#5b7083; /* teks sekunder abu */
            --accent:#1e88e5; /* biru utama */
            --accent2:#1565c0; /* biru gelap sebagai aksen */
            --ink:#1a1a1a; /* teks utama */
            --line:#e6e9ef; /* garis border terang */
            --shine:rgba(30,136,229,.08); /* efek kilau biru */
        }
        *{box-sizing:border-box}
        body{margin:0;font-family:system-ui,-apple-system,Segoe UI,Roboto,Ubuntu,Helvetica,Arial,sans-serif;background:var(--bg);color:var(--ink);min-height:100vh}
        .container{max-width:980px;margin:0 auto;padding:24px}
        header{display:flex;align-items:center;justify-content:space-between;padding:12px 0}
        .brand{font-weight:800;letter-spacing:.5px;text-transform:uppercase}
        .brand span{color:var(--accent)}
        a{color:inherit;text-decoration:none} /* Diubah dari 'white' menjadi 'inherit' */
        .card{background:var(--card);border:1px solid var(--line);border-radius:14px;padding:22px;box-shadow:0 10px 30px rgba(0,0,0,.08)} /* Shadow disesuaikan untuk tema terang */
        .product{display:grid;grid-template-columns:360px 1fr;gap:20px;align-items:start}
        .img{width:100%;aspect-ratio:1/1.2;background:#f5f7fb;border:1px solid var(--line);border-radius:12px;display:flex;align-items:center;justify-content:center;overflow:hidden} /* Background diubah dari gelap ke terang */
        .img img{width:100%;height:100%;object-fit:cover}
        .price{font-size:20px;color:var(--accent2)} /* Sekarang menjadi biru tua sesuai palet */
        .muted{color:var(--muted)}
        .badge{display:inline-block;border:1px dashed var(--line);padding:6px 10px;border-radius:999px;margin:8px 0;color:var(--muted)}
    </style>

</head>
<body>
<div class="container">
    <header>
        <div class="brand">ALK<span>HRAFF</div>
        <a href="index.php" class="muted">Kembali</a>
    </header>

    <div class="card">
        <div class="product">
            <div class="img">
                <?php if (!empty($produk['gambar_url'])): ?>
                    <img src="<?php echo e($produk['gambar_url']); ?>" alt="<?php echo e($produk['nama_produk']); ?>">
                <?php else: ?>
                    <span class="muted">Belum ada gambar</span>
                <?php endif; ?>
            </div>
            <div>
                <h1><?php echo e($produk['nama_produk']); ?></h1>
                <div class="price">Rp <?php echo number_format((int)$produk['harga'],0,',','.'); ?></div>
                <div class="badge">Stok: <?php echo (int)$produk['stok']; ?> pcs</div>
                <p class="muted">Ditambahkan: <?php echo e($produk['created_at']); ?></p>
                <h3>Deskripsi</h3>
                <p><?php echo nl2br(e($produk['deskripsi'])); ?></p>
            </div>
        </div>
    </div>
</div>
</body>
</html>