<?php
require_once 'config.php';

if (empty($_GET['id'])) { header('Location: index.php'); exit; }
$id = (int)$_GET['id'];

try {
    $stmt = $pdo->prepare('SELECT * FROM produk WHERE id = ?');
    $stmt->execute([$id]);
    $produk = $stmt->fetch();
    if (!$produk) { header('Location: index.php?status=produk_tidak_ditemukan'); exit; }
} catch (PDOException $e) {
    http_response_code(500); die('Terjadi kesalahan.');
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Edit Produk</title>
    <style>
        :root{--bg:#0f1215;--card:#171b21;--muted:#9aa4b2;--accent:#e63946;--accent2:#f1fa8c;--ink:#e6ebf0;--line:#252b33;}
        *{box-sizing:border-box}
        body{margin:0;font-family:system-ui,-apple-system,Segoe UI,Roboto,Ubuntu,Helvetica,Arial,sans-serif;background:linear-gradient(120deg,#0f1215 0%,#111418 100%);color:var(--ink);min-height:100vh}
        .container{max-width:980px;margin:0 auto;padding:24px}
        header{display:flex;align-items:center;justify-content:space-between;padding:12px 0}
        .brand{font-weight:800;letter-spacing:.5px;text-transform:uppercase}
        .brand span{color:var(--accent)}
        a{color:inherit;text-decoration:none}
        .card{background:var(--card);border:1px solid var(--line);border-radius:14px;padding:22px;box-shadow:0 10px 30px rgba(0,0,0,.35)}
        h1{margin:0 0 12px}
        form .group{margin-bottom:14px}
        label{display:block;margin-bottom:6px;color:var(--muted);font-size:14px}
        input[type=text],input[type=number],textarea{width:100%;padding:12px 14px;border-radius:10px;border:1px solid var(--line);background:#0d1014;color:var(--ink);outline:none}
        textarea{min-height:110px;resize:vertical}
        .row{display:grid;grid-template-columns:1fr 1fr;gap:14px}
        .actions{display:flex;gap:10px;align-items:center}
        .btn{display:inline-flex;align-items:center;gap:8px;background:var(--accent);color:white;border:0;border-radius:10px;padding:10px 14px;font-weight:600;cursor:pointer;box-shadow:0 6px 18px rgba(230,57,70,.35);transition:transform .15s ease,box-shadow .15s ease}
        .btn:hover{transform:translateY(-1px);box-shadow:0 10px 22px rgba(230,57,70,.45)}
        .muted{color:var(--muted)}
        .alert{margin:12px 0 18px;padding:12px 14px;border:1px solid #3a231f;background:#1a1211;color:#ffb4a8;border-radius:10px}
        .back{color:var(--muted)}
        .back:hover{color:var(--ink)}
        .shine{position:relative;overflow:hidden}
        .shine::after{content:"";position:absolute;inset:0;transform:translateX(-120%);background:linear-gradient(120deg,transparent 0%,rgba(255,255,255,.06) 50%,transparent 100%);animation:shine 2.8s infinite}
        @keyframes shine{0%{transform:translateX(-120%)}60%{transform:translateX(120%)}100%{transform:translateX(120%)}}
    </style>
</head>
<body>
<div class="container">
    <header>
        <div class="brand">ALK<span>HRAFF</span> Streetwear</div>
        <a href="index.php" class="back">Kembali</a>
    </header>

    <div class="card shine">
        <h1>Edit Produk: <?php echo e($produk['nama_produk']); ?></h1>
        <?php if (!empty($_GET['error'])): ?>
            <div class="alert"><?php echo e($_GET['error']); ?></div>
        <?php endif; ?>
        <form action="proses.edit.php" method="POST">
            <input type="hidden" name="id" value="<?php echo (int)$produk['id']; ?>">
            <div class="group">
                <label for="nama_produk">Nama Produk</label>
                <input type="text" id="nama_produk" name="nama_produk" value="<?php echo e($produk['nama_produk']); ?>" required maxlength="255">
            </div>
            <div class="group">
                <label for="deskripsi">Deskripsi</label>
                <textarea id="deskripsi" name="deskripsi"><?php echo e($produk['deskripsi']); ?></textarea>
            </div>
            <div class="row">
                <div class="group">
                    <label for="harga">Harga</label>
                    <input type="number" id="harga" name="harga" value="<?php echo (int)$produk['harga']; ?>" required min="0" step="1">
                </div>
                <div class="group">
                    <label for="stok">Stok</label>
                    <input type="number" id="stok" name="stok" value="<?php echo (int)$produk['stok']; ?>" required min="0" step="1">
                </div>
            </div>
            <div class="group">
                <label for="gambar_url">URL Gambar Produk (opsional)</label>
                <input type="text" id="gambar_url" name="gambar_url" value="<?php echo e($produk['gambar_url']); ?>" placeholder="https://...">
            </div>
            <div class="group">
                <label for="category">Kategori</label>
                <select id="category" name="category">
                    <?php $cats=['tops','outerwear','bottoms','accessories']; foreach($cats as $c): ?>
                        <option value="<?php echo $c; ?>" <?php echo ($produk['category']===$c)?'selected':''; ?>><?php echo ucfirst($c); ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="actions">
                <button class="btn" type="submit">Update Produk</button>
                <a class="back" href="index.php">Batal</a>
            </div>
        </form>
    </div>
</div>
</body>
</html>