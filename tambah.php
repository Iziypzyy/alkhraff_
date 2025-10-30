<?php require_once 'config.php'; ?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Tambah Produk Baru</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@700;900&display=swap" rel="stylesheet">
    <style>
        :root{
            --bg:#ffffff;--card:#ffffff;--muted:#5b7083;--accent:#1e88e5;--accent2:#1565c0;--ink:#1a1a1a;--line:#e6e9ef;--shine:rgba(30,136,229,.08)
        }
        *{box-sizing:border-box}
        body{margin:0;font-family:system-ui,-apple-system,Segoe UI,Roboto,Ubuntu,Helvetica,Arial,sans-serif;background:#fff;color:var(--ink);min-height:100vh}
        .container{max-width:980px;margin:0 auto;padding:24px}
        header{display:flex;align-items:center;justify-content:space-between;padding:12px 0}
        .brand{font-weight:900;letter-spacing:.6px;text-transform:uppercase;font-family:'Montserrat',system-ui,-apple-system,Segoe UI,Roboto,Ubuntu,Helvetica,Arial,sans-serif}
        .brand span{color:var(--accent)}
        a{color:inherit;text-decoration:none}
        .card{background:var(--card);border:1px solid var(--line);border-radius:14px;padding:22px;box-shadow:0 10px 30px rgba(30,136,229,.06)}
        h1{margin:0 0 12px}
        form .group{margin-bottom:14px}
        label{display:block;margin-bottom:6px;color:var(--muted);font-size:14px}
        input[type=text],input[type=number],textarea,select{width:100%;padding:12px 14px;border-radius:10px;border:1px solid var(--line);background:#fff;color:var(--ink);outline:none}
        textarea{min-height:110px;resize:vertical}
        .row{display:grid;grid-template-columns:1fr 1fr;gap:14px}
        @media (max-width:640px){.row{grid-template-columns:1fr}}
        .actions{display:flex;gap:10px;align-items:center}
        .btn{display:inline-flex;align-items:center;gap:8px;background:linear-gradient(45deg,var(--accent),var(--accent2));color:#fff;border:0;border-radius:999px;padding:10px 16px;font-weight:600;cursor:pointer;box-shadow:0 6px 18px rgba(30,136,229,.18);transition:transform .15s ease,box-shadow .15s ease}
        .btn:hover{transform:translateY(-1px);box-shadow:0 10px 22px rgba(30,136,229,.28)}
        .muted{color:var(--muted)}
        .alert{margin:12px 0 18px;padding:12px 14px;border:1px solid #c8e6c9;background:#e8f5e9;color:#1b5e20;border-radius:10px}
        .back{color:var(--muted)}
        .back:hover{color:var(--ink)}
    </style>
</head>
<body>
<div class="container">
    <header>
        <div class="brand">ALK<span>HRAFF</span></div>
        <a href="index.php" class="back">Kembali</a>
    </header>

    <div class="card">
        <h1>Tambah Produk Baru</h1>
        <?php if (!empty($_GET['error'])): ?>
            <div class="alert"><?php echo e($_GET['error']); ?></div>
        <?php endif; ?>

        <form action="proses_tambah.php" method="POST">
            <div class="group">
                <label for="nama_produk">Nama Produk</label>
                <input type="text" id="nama_produk" name="nama_produk" required maxlength="255" autocomplete="off">
            </div>
            <div class="group">
                <label for="deskripsi">Deskripsi</label>
                <textarea id="deskripsi" name="deskripsi" placeholder="Material, cutting, style, dll"></textarea>
            </div>
            <div class="row">
                <div class="group">
                    <label for="harga">Harga</label>
                    <input type="number" id="harga" name="harga" required min="0" step="1">
                </div>
                <div class="group">
                    <label for="stok">Stok</label>
                    <input type="number" id="stok" name="stok" required min="0" step="1">
                </div>
            </div>
            <div class="group">
                <label for="gambar_url">URL Gambar Produk (opsional)</label>
                <input type="text" id="gambar_url" name="gambar_url" placeholder="https://...">
            </div>
            <div class="group">
                <label for="category">Kategori</label>
                <select id="category" name="category">
                    <option value="tops">Tops</option>
                    <option value="outerwear">Outerwear</option>
                    <option value="bottoms">Bottoms</option>
                    <option value="accessories">Accessories</option>
                </select>
            </div>
            <div class="actions">
                <button class="btn" type="submit">Simpan Produk</button>
                <a class="back" href="index.php">Batal</a>
            </div>
        </form>
    </div>
</div>
</body>
</html>