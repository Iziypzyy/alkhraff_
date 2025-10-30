<?php
require_once 'config.php';
session_start();

$status_message = '';
if (!empty($_GET['status'])) {
    switch ($_GET['status']) {
        case 'tambah_sukses': $status_message = 'Produk baru berhasil ditambahkan.'; break;
        case 'edit_sukses': $status_message = 'Produk berhasil diperbarui.'; break;
        case 'hapus_sukses': $status_message = 'Produk berhasil dihapus.'; break;
    }
}

$search = $_GET['search'] ?? '';
$sort   = $_GET['sort'] ?? '';
$search_query = '';
$params = [];
if ($search !== '') {
    $search_query = ' WHERE nama_produk LIKE ?';
    $params[] = "%$search%";
}

$data_per_halaman = 5;
$halaman_aktif = (int)($_GET['page'] ?? 1);
$halaman_aktif = max(1, $halaman_aktif);
$offset = ($halaman_aktif - 1) * $data_per_halaman;

$sql_total = 'SELECT COUNT(id) FROM produk' . $search_query;
$stmt_total = $pdo->prepare($sql_total);
$stmt_total->execute($params);
$total_data = (int)$stmt_total->fetchColumn();
$total_halaman = (int)ceil($total_data / $data_per_halaman);

// Sorting tambahan
$order_by = 'created_at DESC';
if ($sort === 'termurah') $order_by = 'harga ASC, created_at DESC';
if ($sort === 'termahal') $order_by = 'harga DESC, created_at DESC';
if ($sort === 'baru') $order_by = 'created_at DESC';

$sql = 'SELECT id, nama_produk, harga, stok, gambar_url, category FROM produk' . $search_query . " ORDER BY $order_by LIMIT ? OFFSET ?";
$stmt = $pdo->prepare($sql);
$bindIndex = 1;
if ($search !== '') { $stmt->bindValue($bindIndex++, "%$search%", PDO::PARAM_STR); }
$stmt->bindValue($bindIndex++, $data_per_halaman, PDO::PARAM_INT);
$stmt->bindValue($bindIndex++, $offset, PDO::PARAM_INT);
$stmt->execute();
$produks = $stmt->fetchAll();
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ALKHRAFF Streetwear - Katalog</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Dancing+Script:wght@400..700&family=Lora:ital,wght@0,400..700;1,400..700&family=Montserrat:wght@700;900&display=swap" rel="stylesheet">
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
        body{margin:0;font-family:system-ui,-apple-system,Segoe UI,Roboto,Ubuntu,Helvetica,Arial,sans-serif;background:#fff;color:var(--ink);min-height:100vh}
        .container{max-width:1200px;margin:0 auto;padding:24px}
        header{display:flex;align-items:center;justify-content:space-between;padding:12px 0}
        /* Brand ALKHRAFF menyerupai logo referensi: tebal, uppercase, ketat */
        .brand{font-weight:900;letter-spacing:.6px;text-transform:uppercase;font-family:'Montserrat',system-ui,-apple-system,Segoe UI,Roboto,Ubuntu,Helvetica,Arial,sans-serif}
        .brand span{color:var(--accent)}
        a{color:inherit;text-decoration:none}

        .btn{display:inline-flex;align-items:center;gap:8px;background:linear-gradient(45deg,var(--accent),var(--accent2));color:#fff;border:0;border-radius:999px;padding:10px 16px;font-weight:600;cursor:pointer;box-shadow:0 4px 12px rgba(30,136,229,.25);transition:transform .2s ease, box-shadow .2s ease, filter .2s ease}
        .btn.secondary{background:#f5f7fb;color:var(--ink);border:1px solid var(--line);transition:transform .2s ease, box-shadow .2s ease, background .2s ease}
        .btn:hover{transform:scale(1.03);box-shadow:0 8px 18px rgba(30,136,229,.35);filter:brightness(1.05)}
        .btn.secondary:hover{background:#eef2f8;border-color:#dbe1ea;transform:scale(1.03);filter:none;box-shadow:0 4px 10px rgba(0,0,0,.06)}

        .search{display:flex;gap:10px}
        .search input{flex:1;min-width:220px;padding:12px 14px;border-radius:10px;border:1px solid var(--line);background:#fff;color:var(--ink);outline:none}
        .select{padding:12px 14px;border-radius:10px;border:1px solid var(--line);background:#fff;color:var(--ink)}
        .filters{display:flex;gap:10px;flex-wrap:wrap;align-items:center;margin:18px 0}
        .chip{padding:8px 12px;border:1px solid var(--line);border-radius:999px;color:var(--muted);cursor:pointer;user-select:none;background:#fff}
        .chip.active{background:var(--accent);border-color:var(--accent);color:#fff}
        .hero{position:relative;margin:12px 0 18px;border-radius:16px;overflow:hidden;border:1px solid var(--line);background:linear-gradient(180deg,#ffffff, #f6f9fe)}
        .hero .wrap{display:grid;grid-template-columns:1.3fr .7fr}
        .hero .left{padding:26px}
        /* font judul katalog saja (bukan bagian tentang alkhraff) */
        .hero h1{font-size:36px;margin:0 0 10px;font-family:'Dancing Script',cursive}
        .hero p{color:var(--muted);margin:0 0 16px;font-family:'Lora',serif;font-size:1.05em}

        .hero .cta{display:flex;gap:10px}
        .hero .right{background:url('https://i.pinimg.com/736x/9b/27/93/9b2793739819d9cc1f6ddde9fb2bd176.jpg') center/cover;filter:saturate(1.05)}
        .grid{display:grid;grid-template-columns:repeat(5,1fr);gap:14px}
        @media (max-width:1200px){.grid{grid-template-columns:repeat(4,1fr)}}
        @media (max-width:900px){.grid{grid-template-columns:repeat(3,1fr)}}
        @media (max-width:680px){.grid{grid-template-columns:repeat(2,1fr)}}
        .card{background:#fff;border:1px solid var(--line);border-radius:14px;padding:12px;position:relative;overflow:hidden;transition:transform .2s ease, box-shadow .2s ease}
        .card:hover{transform:translateY(-3px);box-shadow:0 14px 30px rgba(30,136,229,.08)}
        .thumb{width:100%;aspect-ratio:1/1.1;background:#f6f9fe;border:1px solid var(--line);border-radius:10px;display:flex;align-items:center;justify-content:center;overflow:hidden;position:relative}
        .thumb::after{content:"";position:absolute;inset:0;background:linear-gradient(120deg,transparent, var(--shine), transparent);transform:translateX(-120%);transition:transform .6s ease}
        .card:hover .thumb::after{transform:translateX(120%)}
        .thumb img{width:100%;height:100%;object-fit:cover}
        .title{font-weight:800;margin:10px 0 4px;letter-spacing:.2px}
        .badge{position:absolute;top:10px;left:10px;background:#ffffffd9;border:1px solid var(--line);padding:6px 10px;border-radius:999px;font-size:12px;color:var(--muted)}
        /* harga kembali normal (warna teks default) */
        .price{color:var(--ink);font-weight:700}
        .muted{color:var(--muted)}
        .row{display:flex;align-items:center;justify-content:space-between;gap:8px}
        .status-message{margin:12px 0 18px;padding:12px 14px;border:1px solid #c8e6c9;background:#e8f5e9;color:#1b5e20;border-radius:10px}
        .pagination{display:flex;gap:8px;flex-wrap:wrap;margin-top:18px}
        .pagination a,.pagination strong{padding:8px 12px;border:1px solid var(--line);border-radius:8px}
        .pill{border:1px dashed var(--line);padding:6px 10px;border-radius:999px}

        /* meta disembunyikan sampai tombol katalog diklik */
        .meta{opacity:0;max-height:0;overflow:hidden;transform:translateY(-6px);transition:opacity .25s ease,max-height .25s ease, transform .25s ease}
        .meta.show{opacity:1;max-height:200px;transform:none}
    </style>
</head>
<body>
<div class="container">
    <header>
        <div class="brand">ALK<span>HRAFF</span></div>
        <div class="row">
            <form class="search" action="index.php" method="GET">
                <input type="text" name="search" placeholder="Cari nama produk..." value="<?php echo e($search); ?>">
                <select class="select" name="sort">
                    <option value="" <?php echo empty($_GET['sort'])?'selected':''; ?>>Urutkan</option>
                    <option value="baru" <?php echo (($_GET['sort']??'')==='baru')?'selected':''; ?>>Terbaru</option>
                    <option value="termurah" <?php echo (($_GET['sort']??'')==='termurah')?'selected':''; ?>>Termurah</option>
                    <option value="termahal" <?php echo (($_GET['sort']??'')==='termahal')?'selected':''; ?>>Termahal</option>
                </select>
                <button class="btn" type="submit">Cari</button>
            </form>
            <?php if (!empty($_SESSION['is_admin'])): ?>
            <a class="btn" href="tambah.php">Tambah Produk</a>
            <?php endif; ?>
        </div>
    </header>

    <section class="hero">
        <div class="wrap">
            <div class="left">
                <h1>Drop Terbaru – Streetwear Essentials</h1>
                <p>Kurasi pilihan terbaik: tee oversized, hoodie premium, dan aksesoris bold. Upgrade fit Anda tanpa kompromi.</p>
                <div class="cta">
                    <a href="#katalog" class="btn" id="lihatKatalog">Lihat Katalog</a>
                    <?php if (!empty($_SESSION['is_admin'])): ?>
                    <a href="tambah.php" class="btn secondary">Tambah Produk</a>
                    <?php endif; ?>
                </div>
            </div>
            <div class="right" aria-hidden="true"></div>
        </div>
    </section>

    <?php if (!empty($status_message)): ?>
        <div class="status-message"><?php echo e($status_message); ?></div>
    <?php endif; ?>

    <div class="filters">
        <div class="chip active" data-cat="all">Semua</div>
        <div class="chip" data-cat="tops">Tops</div>
        <div class="chip" data-cat="outerwear">Outerwear</div>
        <div class="chip" data-cat="bottoms">Bottoms</div>
        <div class="chip" data-cat="accessories">Accessories</div>
        <?php if ($search): ?><div class="pill">Filter: "<?php echo e($search); ?>"</div><?php endif; ?>
    </div>

    <div id="katalog" class="grid">
        <?php $no=$offset+1; foreach ($produks as $produk): ?>
            <?php $cat = $produk['category'] ?? 'tops'; ?>
            <div class="card" data-cat="<?php echo e($cat); ?>">
                <span class="badge">#<?php echo $no++; ?></span>
                <a href="detail.php?id=<?php echo (int)$produk['id']; ?>">
                    <div class="thumb">
                        <?php if (!empty($produk['gambar_url'])): ?>
                            <img loading="lazy" src="<?php echo e($produk['gambar_url']); ?>" alt="<?php echo e($produk['nama_produk']); ?>">
                        <?php else: ?>
                            <span class="muted">No image</span>
                        <?php endif; ?>
                    </div>
                </a>
                <div class="title"><?php echo e($produk['nama_produk']); ?></div>
                <div class="meta">
                    <div class="row">
                        <div class="price">Rp <?php echo number_format((int)$produk['harga'],0,',','.'); ?></div>
                        <div class="muted">Stok <?php echo (int)$produk['stok']; ?></div>
                    </div>
                    <div class="row" style="margin-top:8px">
                        <a class="btn" href="detail.php?id=<?php echo (int)$produk['id']; ?>">Detail</a>
                        <?php if (!empty($_SESSION['is_admin'])): ?>
                        <a class="btn" href="edit.php?id=<?php echo (int)$produk['id']; ?>">Edit</a>
                        <a class="btn" href="hapus.php?id=<?php echo (int)$produk['id']; ?>" onclick="return confirm('Yakin hapus item ini?')">Hapus</a>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>

        <?php if (count($produks) === 0): ?>
            <div class="card" style="grid-column:1/-1;text-align:center">Tidak ada produk ditemukan.</div>
        <?php endif; ?>
    </div>

    <div class="pagination">
        <?php if ($halaman_aktif > 1): ?>
            <a href="?page=<?php echo $halaman_aktif - 1; ?>&search=<?php echo e($search); ?>&sort=<?php echo e($sort); ?>">Prev</a>
        <?php endif; ?>
        <?php for ($i = 1; $i <= $total_halaman; $i++): ?>
            <?php if ($i == $halaman_aktif): ?>
                <strong><?php echo $i; ?></strong>
            <?php else: ?>
                <a href="?page=<?php echo $i; ?>&search=<?php echo e($search); ?>&sort=<?php echo e($sort); ?>"><?php echo $i; ?></a>
            <?php endif; ?>
        <?php endfor; ?>
        <?php if ($halaman_aktif < $total_halaman): ?>
            <a href="?page=<?php echo $halaman_aktif + 1; ?>&search=<?php echo e($search); ?>&sort=<?php echo e($sort); ?>">Next</a>
        <?php endif; ?>
    </div>
</div>

<footer style="margin-top:40px;border-top:1px solid var(--line);padding-top:24px;display:grid;grid-template-columns:2fr 1fr 1fr;gap:20px">
    <div>
        <h3>Alkhraff</h3>
        <p class="muted">Online shop fashion & lifestyle terpercaya</p>
    </div>
    <div>
        <h4>Link Terkait</h4>
        <ul style="list-style:none;padding:0;margin:6px 0;line-height:1.9">
            <li><a href="#" class="muted">Syarat & Ketentuan</a></li>
            <li><a href="#" class="muted">Kebijakan Privasi</a></li>
            <li><a href="#" class="muted">Kebijakan Pengembalian</a></li>
        </ul>
    </div>
    <div>
        <h4>Kontak</h4>
        <p class="muted">Email: partnership@alkhraff.com<br>Telepon: (0541) 2409 106<br>Alamat: Jl. Kebenaran No. 1, Samarinda</p>
    </div>
</footer>

<script>
// Micro animation tilt on cards
const cards = document.querySelectorAll('.card');
cards.forEach(c=>{
  c.addEventListener('mousemove', e=>{
    const r=c.getBoundingClientRect();
    const x=e.clientX - r.left; const y=e.clientY - r.top;
    const rx = ((y/r.height)-.5)*6; const ry = ((x/r.width)-.5)*-6;
    c.style.transform=`perspective(600px) rotateX(${rx}deg) rotateY(${ry}deg)`;
  });
  c.addEventListener('mouseleave', ()=>{c.style.transform='translateY(-0px)';});
});

// Filter katalog via chip
const chips=[...document.querySelectorAll('.chip')];
chips.forEach(ch=>ch.addEventListener('click',()=>{
  chips.forEach(c=>c.classList.remove('active'));
  ch.classList.add('active');
  const cat=ch.dataset.cat;
  document.querySelectorAll('#katalog .card').forEach(card=>{
    card.style.display=(cat==='all'||card.dataset.cat===cat)?'block':'none';
  });
}));

// Tampilkan meta (harga, stok, detail) hanya setelah "Lihat Katalog" diklik
const lihatKatalog=document.getElementById('lihatKatalog');
if(lihatKatalog){
  lihatKatalog.addEventListener('click',()=>{
    document.querySelectorAll('#katalog .meta').forEach(m=>m.classList.add('show'));
  });
}

// Navbar dynamic auth
(function(){
  const header=document.querySelector('header .row');
  const isAdmin=<?php echo !empty($_SESSION['is_admin'])?'true':'false'; ?>;
  const authLink=document.createElement('a');
  authLink.className='btn secondary';
  authLink.href=isAdmin?'logout.php':'login.php';
  authLink.textContent=isAdmin?'Keluar':'Masuk';
  header.appendChild(authLink);
})();
</script>
</body>
</html>