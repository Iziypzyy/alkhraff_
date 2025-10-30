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
:root{--bg:#0f1215;--card:#171b21;--muted:#9aa4b2;--accent:#e63946;--ink:#e6ebf0;--line:#252b33}
*{box-sizing:border-box}
body{margin:0;font-family:system-ui,-apple-system,Segoe UI,Roboto,Ubuntu,Helvetica,Arial,sans-serif;background:linear-gradient(120deg,#0f1215 0%,#111418 100%);color:var(--ink);min-height:100vh;display:grid;place-items:center}
.card{background:var(--card);border:1px solid var(--line);border-radius:14px;padding:22px;width:min(420px,92vw)}
label{display:block;margin-bottom:6px;color:var(--muted)}
input{width:100%;padding:12px 14px;border-radius:10px;border:1px solid var(--line);background:#0d1014;color:var(--ink);outline:none;margin-bottom:12px}
.btn{display:inline-flex;align-items:center;gap:8px;background:var(--accent);color:white;border:0;border-radius:10px;padding:10px 14px;font-weight:600;cursor:pointer}
.err{margin-bottom:12px;color:#ffb4a8}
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