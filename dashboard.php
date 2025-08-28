<?php 
require 'config.php';

// Total Pendapatan
$totalPendapatan = $pdo->query("SELECT SUM(total) FROM transaksi WHERE jumlah < 0")->fetchColumn() ?: 0;

// Total Pengeluaran
$totalPengeluaran= $pdo->query("SELECT SUM(total) FROM transaksi WHERE jumlah > 0")->fetchColumn() ?: 0;

// Profit
$profit          = $totalPendapatan - $totalPengeluaran;

// Total Produk
$totalProduk     = $pdo->query("SELECT COUNT(*) FROM produk")->fetchColumn();

// Stok rendah
$stokRendah      = $pdo->query("SELECT COUNT(*) FROM produk WHERE stok < min_stok")->fetchColumn();

// Penjualan hari ini
$penjualanHariIni= $pdo->query("
    SELECT SUM(total) 
    FROM transaksi 
    WHERE jumlah < 0 
      AND DATE(tanggal) = CURDATE()
")->fetchColumn() ?: 0;

// Penjualan bulan ini
$penjualanBulanIni = $pdo->query("
    SELECT SUM(total) 
    FROM transaksi 
    WHERE jumlah < 0 
      AND MONTH(tanggal) = MONTH(CURDATE()) 
      AND YEAR(tanggal) = YEAR(CURDATE())
")->fetchColumn() ?: 0;

// Penjualan bulan lalu
$penjualanBulanLalu = $pdo->query("
    SELECT SUM(total) 
    FROM transaksi 
    WHERE jumlah < 0 
      AND MONTH(tanggal) = MONTH(CURDATE() - INTERVAL 1 MONTH) 
      AND YEAR(tanggal) = YEAR(CURDATE() - INTERVAL 1 MONTH)
")->fetchColumn() ?: 0;

// Hitung persentase perubahan
if ($penjualanBulanLalu > 0) {
    $persentase = (($penjualanBulanIni - $penjualanBulanLalu) / $penjualanBulanLalu) * 100;
} else {
    $persentase = 0;
}

// Transaksi terbaru
$recent = $pdo->query("
  SELECT t.*, p.nama
  FROM transaksi t
  JOIN produk p ON p.id = t.id_produk
  ORDER BY t.id DESC
  LIMIT 5
")->fetchAll();
?>
<!doctype html>
<html>
<head>
  <meta charset="utf-8">
  <title>Dashboard – Merch Store</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="dashboard.css">
</head>
<body>
<header class="top-bar">
  <button id="sidebarToggle" class="btn btn-sm btn-outline-light me-2 d-md-none">
    ☰
  </button>
  <div class="logo">Merch Store</div>
  <div class="ms-auto role">
    Anda masuk sebagai <?= ucfirst($_SESSION['role']) ?> · <?= $_SESSION['user'] ?>
  </div>
  <a href="logout.php" class="btn btn-light btn-sm ms-2">Logout</a>
</header>

<aside id="sidebar" class="sidebar">
  <nav class="nav flex-column p-3">
    <a class="nav-link" href="inventory.php">📦 Inventory</a>
    <a class="nav-link" href="keuangan.php">💰 Keuangan</a>
    <a class="nav-link" href="laporan.php">📊 Laporan</a>
  </nav>
</aside>

<main class="main-content">
  <div class="wrapper">

    <div class="card-grid">
      <div class="card">
        <h3>Total Pendapatan</h3>
        <div class="value">Rp <?= number_format($totalPendapatan) ?></div>
      </div>
      <div class="card">
        <h3>Total Pengeluaran</h3>
        <div class="value">Rp <?= number_format($totalPengeluaran) ?></div>
      </div>
      <div class="card">
        <h3>Total Produk</h3>
        <div class="value"><?= $totalProduk ?></div>
      </div>
      <div class="card">
        <h3>Penjualan Hari Ini</h3>
        <div class="value">Rp <?= number_format($penjualanHariIni) ?></div>
        <div class="sub">
          <?= ($persentase >= 0 ? '+' : '') . number_format($persentase, 1) ?>% dari bulan lalu
        </div>
      </div>
    </div>

    <div class="card">
      <h3>Profit</h3>
      <div class="value">Rp <?= number_format($profit) ?></div>
      <div class="sub"><?= $stokRendah ?> item stok rendah &nbsp;|&nbsp; Target harian: Rp 500.000</div>
    </div>

    <h4 class="section-title">Transaksi Terbaru</h4>
    <div class="transactions">
      <?php foreach($recent as $r): ?>
        <div class="row">
          <div>
            <span class="type <?= $r['jumlah'] > 0 ? 'masuk' : 'keluar' ?>">
              <?= $r['jumlah'] > 0 ? 'Masuk' : 'Keluar' ?>
            </span>
            <div><?= $r['nama'] ?></div>
          </div>
          <div class="details">
            <div class="price">Rp <?= number_format(abs($r['total'])) ?></div>
            <div class="qty">Qty: <?= abs($r['jumlah']) ?> · <?= $r['tanggal'] ?></div>
          </div>
        </div>
      <?php endforeach; ?>
    </div>

  </div>
</body>
</html>
