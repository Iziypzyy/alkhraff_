<?php
require_once 'config.php';
session_start();

$err = $_GET['error'] ?? '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $password = trim($_POST['password'] ?? '');

    // Demo credential (sebaiknya gunakan tabel users dan password_hash di produksi)
    $ADMIN_USER = 'admin';
    $ADMIN_PASS = 'admin123';

    if ($username === $ADMIN_USER && $password === $ADMIN_PASS) {
        $_SESSION['is_admin'] = true;
        header('Location: index.php');
        exit;
    } else {
        header('Location: login.php?error=' . urlencode('Kredensial salah'));
        exit;
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Masuk Admin - ALKHRAFF</title>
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
    
    /* Latar diubah ke putih, tapi peletakan 'display:grid' tetap dipertahankan */
    body{margin:0;font-family:system-ui,-apple-system,Segoe UI,Roboto,Ubuntu,Helvetica,Arial,sans-serif;background:var(--bg);color:var(--ink);min-height:100vh;display:grid;place-items:center}
    
    /* Kartu diubah ke putih dengan border dan shadow terang */
    .card{background:var(--card);border:1px solid var(--line);border-radius:14px;padding:22px;width:min(420px,92vw); box-shadow: 0 10px 30px rgba(0,0,0,.08);}
    
    /* Label menggunakan warna teks sekunder (abu tua) */
    label{display:block;margin-bottom:6px;color:var(--muted)}
    
    /* Input diubah ke style terang */
    input{width:100%;padding:12px 14px;border-radius:10px;border:1px solid var(--line);background:#fff;color:var(--ink);outline:none;margin-bottom:12px}
    
    /* Tombol disamakan dengan style modern (biru, pill, gradien) */
    .btn{
        display:inline-flex;align-items:center;gap:8px;
        background: linear-gradient(45deg, var(--accent), var(--accent2));
        color:white;
        border:0;
        border-radius: 999px; /* Diubah ke pill */
        padding:10px 16px; /* Disesuaikan */
        font-weight:600;
        cursor:pointer;
        box-shadow: 0 4px 12px rgba(30,136,229,.25);
        transition: transform .2s ease, box-shadow .2s ease, filter .2s ease;
    }
    .btn:hover {
        transform: scale(1.03);
        box-shadow: 0 8px 18px rgba(30,136,229,.35);
        filter: brightness(1.05);
    }

    /* Teks error diubah menjadi warna merah yang terlihat di latar terang */
    .err{margin-bottom:12px;color:#e63946}
</style>
</head>
<body>
    <div class="card">
        <h2>Masuk Admin</h2>
        <?php if ($err): ?><div class="err"><?php echo e($err); ?></div><?php endif; ?>
        <form method="post">
            <label>Username</label>
            <input name="username" required>
            <label>Password</label>
            <input name="password" type="password" required>
            <button class="btn" type="submit">Masuk</button>
        </form>
    </div>
</body>
</html>