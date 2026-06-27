<?php

$host = 'db';
$user = 'root';
$pass = 'root';
$db = 'my_first_db';

$conn = mysqli_connect($host, $user, $pass, $db);
?>
<?php
$products = [
    ["id" => 1, "name" => "Kemeja Linen Putih", "price" => 189000, "category" => "Pakaian", "stock" => 12],
    ["id" => 2, "name" => "Celana Chino Krem", "price" => 215000, "category" => "Pakaian", "stock" => 8],
    ["id" => 3, "name" => "Tote Bag Kanvas", "price" => 95000, "category" => "Tas", "stock" => 20],
    ["id" => 4, "name" => "Sepatu Sneaker Putih", "price" => 420000, "category" => "Sepatu", "stock" => 5],
    ["id" => 5, "name" => "Topi Bucket Hitam", "price" => 75000, "category" => "Aksesoris", "stock" => 15],
    ["id" => 6, "name" => "Kaos Polos Navy", "price" => 110000, "category" => "Pakaian", "stock" => 30],
];

$categories = array_unique(array_column($products, "category"));

$filter = $_GET['cat'] ?? 'Semua';
$search = trim($_GET['q'] ?? '');

$filtered = array_filter($products, function($p) use ($filter, $search) {
    $matchCat = $filter === 'Semua' || $p['category'] === $filter;
    $matchSearch = $search === '' || stripos($p['name'], $search) !== false;
    return $matchCat && $matchSearch;
});

function rupiah($n) {
    return 'Rp ' . number_format($n, 0, ',', '.');
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Toko — Koleksi Kami</title>
<style>
  *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

  :root {
    --bg: #f7f5f2;
    --white: #ffffff;
    --ink: #1a1a1a;
    --muted: #7a7570;
    --accent: #2d6a4f;
    --accent-light: #e8f5e9;
    --border: #e2ddd8;
    --radius: 10px;
  }

  body {
    font-family: 'Segoe UI', system-ui, sans-serif;
    background: var(--bg);
    color: var(--ink);
    min-height: 100vh;
  }

  /* HEADER */
  header {
    background: var(--white);
    border-bottom: 1px solid var(--border);
    padding: 0 2rem;
    display: flex;
    align-items: center;
    justify-content: space-between;
    height: 60px;
    position: sticky;
    top: 0;
    z-index: 10;
  }

  .logo {
    font-size: 1.1rem;
    font-weight: 700;
    letter-spacing: -0.5px;
    color: var(--ink);
    text-decoration: none;
  }

  .logo span { color: var(--accent); }

  nav a {
    font-size: 0.85rem;
    color: var(--muted);
    text-decoration: none;
    margin-left: 1.5rem;
  }

  nav a:hover { color: var(--ink); }

  /* HERO */
  .hero {
    text-align: center;
    padding: 3.5rem 2rem 2rem;
  }

  .hero h1 {
    font-size: clamp(1.8rem, 4vw, 2.8rem);
    font-weight: 800;
    letter-spacing: -1px;
    line-height: 1.15;
  }

  .hero p {
    color: var(--muted);
    margin-top: 0.5rem;
    font-size: 0.95rem;
  }

  /* SEARCH & FILTER */
  .controls {
    max-width: 960px;
    margin: 1.5rem auto 0;
    padding: 0 1.5rem;
    display: flex;
    gap: 0.75rem;
    flex-wrap: wrap;
    align-items: center;
  }

  .search-wrap {
    flex: 1;
    min-width: 200px;
    position: relative;
  }

  .search-wrap input {
    width: 100%;
    padding: 0.6rem 1rem 0.6rem 2.4rem;
    border: 1px solid var(--border);
    border-radius: 999px;
    background: var(--white);
    font-size: 0.875rem;
    color: var(--ink);
    outline: none;
  }

  .search-wrap input:focus { border-color: var(--accent); }

  .search-icon {
    position: absolute;
    left: 0.75rem;
    top: 50%;
    transform: translateY(-50%);
    color: var(--muted);
    font-size: 0.9rem;
    pointer-events: none;
  }

  .filters {
    display: flex;
    gap: 0.4rem;
    flex-wrap: wrap;
  }

  .filters a {
    padding: 0.45rem 1rem;
    border-radius: 999px;
    font-size: 0.8rem;
    text-decoration: none;
    border: 1px solid var(--border);
    background: var(--white);
    color: var(--muted);
    transition: all 0.15s;
  }

  .filters a.active,
  .filters a:hover {
    background: var(--accent);
    border-color: var(--accent);
    color: #fff;
  }

  /* GRID */
  .grid-wrap {
    max-width: 960px;
    margin: 2rem auto 3rem;
    padding: 0 1.5rem;
  }

  .count {
    font-size: 0.8rem;
    color: var(--muted);
    margin-bottom: 1rem;
  }

  .grid {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(200px, 1fr));
    gap: 1rem;
  }

  /* CARD */
  .card {
    background: var(--white);
    border: 1px solid var(--border);
    border-radius: var(--radius);
    overflow: hidden;
    transition: box-shadow 0.2s, transform 0.2s;
  }

  .card:hover {
    box-shadow: 0 6px 20px rgba(0,0,0,0.08);
    transform: translateY(-2px);
  }

  .card-img {
    width: 100%;
    aspect-ratio: 1;
    background: var(--bg);
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 2.5rem;
  }

  .card-body {
    padding: 0.85rem;
  }

  .card-cat {
    font-size: 0.7rem;
    color: var(--accent);
    text-transform: uppercase;
    letter-spacing: 0.5px;
    font-weight: 600;
  }

  .card-name {
    font-size: 0.9rem;
    font-weight: 600;
    margin-top: 0.2rem;
    line-height: 1.3;
  }

  .card-footer {
    display: flex;
    align-items: center;
    justify-content: space-between;
    margin-top: 0.75rem;
  }

  .price {
    font-size: 0.95rem;
    font-weight: 700;
    color: var(--accent);
  }

  .stock {
    font-size: 0.7rem;
    color: var(--muted);
  }

  .btn-buy {
    display: block;
    width: 100%;
    margin-top: 0.75rem;
    padding: 0.5rem;
    background: var(--accent);
    color: #fff;
    border: none;
    border-radius: 6px;
    font-size: 0.82rem;
    font-weight: 600;
    cursor: pointer;
    text-align: center;
    text-decoration: none;
    transition: opacity 0.15s;
  }

  .btn-buy:hover { opacity: 0.85; }

  /* EMPTY */
  .empty {
    text-align: center;
    padding: 4rem 1rem;
    color: var(--muted);
  }

  .empty span { font-size: 2rem; display: block; margin-bottom: 0.5rem; }

  /* FOOTER */
  footer {
    text-align: center;
    padding: 1.5rem;
    font-size: 0.78rem;
    color: var(--muted);
    border-top: 1px solid var(--border);
  }

  /* ICONS pakai emoji sederhana */
</style>
</head>
<body>

<header>
  <a href="index.php" class="logo">toko<span>.</span></a>
  <nav>
    <a href="#">Beranda</a>
    <a href="#">Tentang</a>
    <a href="#">Kontak</a>
  </nav>
</header>

<div class="hero">
  <h1>Koleksi Kami</h1>
  <p>Produk pilihan, kualitas terjamin, harga terjangkau.</p>
</div>

<div class="controls">
  <!-- Search -->
  <form method="GET" class="search-wrap" style="display:flex;align-items:center;">
    <?php if ($filter !== 'Semua'): ?>
      <input type="hidden" name="cat" value="<?= htmlspecialchars($filter) ?>">
    <?php endif; ?>
    <span class="search-icon">🔍</span>
    <input type="text" name="q" placeholder="Cari produk..." value="<?= htmlspecialchars($search) ?>">
  </form>

  <!-- Filters -->
  <div class="filters">
    <a href="index.php<?= $search ? '?q='.urlencode($search) : '' ?>"
       class="<?= $filter === 'Semua' ? 'active' : '' ?>">Semua</a>
    <?php foreach ($categories as $cat): ?>
      <a href="?cat=<?= urlencode($cat) ?><?= $search ? '&q='.urlencode($search) : '' ?>"
         class="<?= $filter === $cat ? 'active' : '' ?>"><?= htmlspecialchars($cat) ?></a>
    <?php endforeach; ?>
  </div>
</div>

<div class="grid-wrap">
  <p class="count"><?= count($filtered) ?> produk ditemukan</p>

  <?php if (empty($filtered)): ?>
    <div class="empty">
      <span>🛍️</span>
      Produk tidak ditemukan. Coba kata kunci lain.
    </div>
  <?php else: ?>
    <div class="grid">
      <?php
      // Emoji sederhana per kategori
      $icons = ['Pakaian'=>'👕','Tas'=>'👜','Sepatu'=>'👟','Aksesoris'=>'🧢'];
      foreach ($filtered as $p):
        $icon = $icons[$p['category']] ?? '📦';
      ?>
      <div class="card">
        <div class="card-img"><?= $icon ?></div>
        <div class="card-body">
          <div class="card-cat"><?= htmlspecialchars($p['category']) ?></div>
          <div class="card-name"><?= htmlspecialchars($p['name']) ?></div>
          <div class="card-footer">
            <span class="price"><?= rupiah($p['price']) ?></span>
            <span class="stock">Stok <?= $p['stock'] ?></span>
          </div>
          <a href="#" class="btn-buy">+ Keranjang</a>
        </div>
      </div>
      <?php endforeach; ?>
    </div>
  <?php endif; ?>
</div>

<footer>
  &copy; <?= date('Y') ?> toko. Dibuat dengan 
</footer>

</body>
</html>