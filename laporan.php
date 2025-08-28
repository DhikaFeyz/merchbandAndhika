<?php
require 'config.php';

/* --- 1. KPI Ringkas --- */
$penj        = (int)($pdo->query("SELECT SUM(total) FROM transaksi WHERE jumlah < 0")->fetchColumn() ?: 0);
$pemb        = (int)($pdo->query("SELECT SUM(total) FROM transaksi WHERE jumlah > 0")->fetchColumn() ?: 0);
$masuk       = (int)($pdo->query("SELECT SUM(jumlah) FROM keuangan WHERE tipe='Masuk'")->fetchColumn() ?: 0);
$keluar      = (int)($pdo->query("SELECT SUM(jumlah) FROM keuangan WHERE tipe='Keluar'")->fetchColumn() ?: 0);
$profit      = $masuk - $keluar;

$trxCount    = (int)($pdo->query("SELECT COUNT(*) FROM transaksi")->fetchColumn() ?: 0);
$produkSold  = (int)($pdo->query("SELECT SUM(ABS(jumlah)) FROM transaksi WHERE jumlah < 0")->fetchColumn() ?: 0);

/* --- 2. Top 5 Produk Terlaris --- */
$top5 = $pdo->query("
  SELECT p.nama, SUM(ABS(t.jumlah)) AS terjual, SUM(t.total) AS revenue
  FROM transaksi t
  JOIN produk p ON p.id = t.id_produk
  WHERE t.jumlah < 0
  GROUP BY p.id
  ORDER BY terjual DESC
  LIMIT 5
")->fetchAll(PDO::FETCH_ASSOC);

/* --- 3. Semua transaksi keuangan --- */
$keuangan = $pdo->query("
  SELECT * FROM keuangan
  ORDER BY tanggal DESC, id DESC
")->fetchAll(PDO::FETCH_ASSOC);
?>
<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <title>Laporan – Merch Store</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="laporan.css">
</head>
<body>
  <!-- Top Bar -->
  <header class="top-bar">
    <div class="logo">Merch Store</div>
  </header>

  <aside id="sidebar" class="sidebar">
<nav class="nav flex-column p-3">
    <a class="nav-link" href="dashboard.php">🏠 Dashboard</a>
    <a class="nav-link" href="inventory.php">📦 Inventory</a>
    <a class="nav-link" href="keuangan.php">💰 Keuangan</a>
  </nav>
  </nav>
</aside>

  <div class="wrapper">
    <!-- KPI Cards -->
    <div class="kpi-grid">
      <div class="kpi">
        <div class="label">Total Pendapatan</div>
        <div class="value text-green">Rp <?= number_format($penj) ?></div>
      </div>
      <div class="kpi">
        <div class="label">Total Pembelian Barang</div>
        <div class="value text-red">Rp <?= number_format($pemb) ?></div>
      </div>
      <div class="kpi">
        <div class="label">Total Uang Masuk</div>
        <div class="value text-green">Rp <?= number_format($masuk) ?></div>
      </div>
      <div class="kpi">
        <div class="label">Total Uang Keluar</div>
        <div class="value text-red">Rp <?= number_format($keluar) ?></div>
      </div>
      <div class="kpi">
        <div class="label">Profit / Saldo Bersih</div>
        <div class="value <?= $profit >= 0 ? 'text-green' : 'text-red' ?>">
          Rp <?= number_format($profit) ?>
        </div>
      </div>
      <div class="kpi">
        <div class="label">Produk Terjual</div>
        <div class="value"><?= $produkSold ?></div>
      </div>
      <div class="kpi">
        <div class="label">Jumlah Transaksi</div>
        <div class="value"><?= $trxCount ?></div>
      </div>
    </div>

    <!-- Top 5 Produk -->
    <div class="card mt-4">
      <div class="card-header">Top 5 Produk Terlaris</div>
      <div class="card-body p-0">
        <table class="table table-hover mb-0">
          <thead>
            <tr><th>Produk</th><th class="text-center">Terjual</th><th class="text-end">Revenue</th></tr>
          </thead>
          <tbody>
            <?php foreach ($top5 as $item): ?>
              <tr>
                <td><?= htmlspecialchars($item['nama']) ?></td>
                <td class="text-center"><?= $item['terjual'] ?></td>
                <td class="text-end">Rp <?= number_format($item['revenue']) ?></td>
              </tr>
            <?php endforeach; ?>
          </tbody>
        </table>
      </div>
    </div>

    <!-- Semua Transaksi Keuangan -->
    <div class="card mt-4">
      <div class="card-header">Semua Transaksi Keuangan</div>
      <div class="card-body p-0">
        <div class="table-responsive">
          <table class="table table-hover mb-0">
            <thead>
              <tr>
                <th>Tanggal</th><th>Tipe</th><th>Kategori</th><th>Deskripsi</th><th>Metode</th><th>Jumlah</th>
              </tr>
            </thead>
            <tbody>
              <?php foreach ($keuangan as $k): ?>
                <tr>
                  <td><?= $k['tanggal'] ?></td>
                  <td>
                    <span class="<?= $k['tipe'] === 'Masuk' ? 'text-green' : 'text-red' ?>">
                      <?= $k['tipe'] ?>
                    </span>
                  </td>
                  <td><?= htmlspecialchars($k['kategori']) ?></td>
                  <td><?= htmlspecialchars($k['deskripsi']) ?></td>
                  <td><?= htmlspecialchars($k['metode']) ?></td>
                  <td class="<?= $k['tipe'] === 'Masuk' ? 'text-green' : 'text-red' ?>">
                    <?= $k['tipe'] === 'Masuk' ? '+' : '-' ?>Rp <?= number_format($k['jumlah']) ?>
                  </td>
                </tr>
              <?php endforeach; ?>
            </tbody>
          </table>
        </div>
      </div>
    </div>
  </div>
</body>
</html>