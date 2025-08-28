<?php
require 'config.php';

/* ---------- 1. Simpan transaksi baru ---------- */
if ($_POST && isset($_POST['tipe'])) {
    $tipe   = $_POST['tipe'];
    $kat    = $_POST['kategori'];
    $desc   = $_POST['deskripsi'];
    $metode = $_POST['metode'];
    $jml    = (int) preg_replace('/[^0-9]/', '', $_POST['jumlah']);

    $pdo->prepare("INSERT INTO keuangan(tanggal,tipe,kategori,deskripsi,metode,jumlah)
                   VALUES (CURDATE(),?,?,?,?,?)")
         ->execute([$tipe,$kat,$desc,$metode,$jml]);

    echo "<script>alert('Tersimpan');location='keuangan.php';</script>";
}

/* ---------- 2. Ambil data ---------- */
$transaksi = $pdo->query("
    SELECT * FROM keuangan
    ORDER BY tanggal DESC, id DESC
")->fetchAll(PDO::FETCH_ASSOC);

$totalMasuk  = (int) ($pdo->query("SELECT SUM(jumlah) FROM keuangan WHERE tipe='Masuk'")->fetchColumn() ?: 0);
$totalKeluar = (int) ($pdo->query("SELECT SUM(jumlah) FROM keuangan WHERE tipe='Keluar'")->fetchColumn() ?: 0);
$profit      = $totalMasuk - $totalKeluar;
?>
<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <title>Manajemen Keuangan – Merch Store</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="keuangan.css">
</head>
<body>

<!-- ===== TOP BAR ===== -->
<header class="top-bar">
  <button class="btn btn-outline-light d-lg-none me-2" onclick="toggleSidebar()">☰</button>
  <div class="logo">Merch Store</div>
</header>

<!-- ===== SIDEBAR ===== -->
<aside id="sidebar" class="sidebar">
<nav class="nav flex-column p-3">
    <a class="nav-link" href="dashboard.php">🏠 Dashboard</a>
    <a class="nav-link" href="inventory.php">📦 Inventory</a>
    <a class="nav-link" href="laporan.php">📊 Laporan</a>
  </nav>
</aside>

<!-- ===== MAIN CONTENT ===== -->
<main class="main">
  <div class="container-fluid">

    <!-- KPI Cards -->
    <div class="row mb-4">
      <div class="col-md-4">
        <div class="kpi-card">
          <div class="label">Total Pemasukan</div>
          <div class="value text-green">Rp <?= number_format($totalMasuk) ?></div>
        </div>
      </div>
      <div class="col-md-4">
        <div class="kpi-card">
          <div class="label">Total Pengeluaran</div>
          <div class="value text-red">Rp <?= number_format($totalKeluar) ?></div>
        </div>
      </div>
      <div class="col-md-4">
        <div class="kpi-card">
          <div class="label">Saldo / Profit</div>
          <div class="value <?= $profit >= 0 ? 'text-green' : 'text-red' ?>">
            Rp <?= number_format($profit) ?>
          </div>
        </div>
      </div>
    </div>

    <!-- Form Tambah Transaksi (lebar penuh di atas) -->
    <div class="card mb-4">
      <div class="card-header">Tambah Transaksi Keuangan</div>
      <div class="card-body">
        <form method="post" autocomplete="off">
          <div class="row g-3">
            <div class="col-md-3">
              <label class="form-label">Tipe</label>
              <select class="form-select" name="tipe" required>
                <option value="Masuk">Uang Masuk</option>
                <option value="Keluar">Uang Keluar</option>
              </select>
            </div>
            <div class="col-md-3">
              <label class="form-label">Kategori</label>
              <input class="form-control" name="kategori" required placeholder="Penjualan / Biaya">
            </div>
            <div class="col-md-3">
              <label class="form-label">Deskripsi</label>
              <input class="form-control" name="deskripsi" placeholder="Restock T-Shirt">
            </div>
            <div class="col-md-3">
              <label class="form-label">Metode</label>
              <select class="form-select" name="metode" required>
                <option>Cash</option>
                <option>Transfer Bank</option>
                <option>E-wallet</option>
                <option>Credit Card</option>
              </select>
            </div>
          </div>

          <div class="row g-3 mt-1">
            <div class="col-md-9">
              <label class="form-label">Jumlah (Rp)</label>
              <input class="form-control" name="jumlah" placeholder="1000000" required
                     onkeyup="this.value = this.value.replace(/\D/g, '').replace(/\B(?=(\d{3})+(?!\d))/g, '.')">
            </div>
            <div class="col-md-3 d-flex align-items-end">
              <button class="btn btn-pink w-100">Simpan</button>
            </div>
          </div>
        </form>
      </div>
    </div>

    <!-- Tabel Transaksi -->
    <div class="card">
      <div class="card-header">Semua Transaksi</div>
      <div class="card-body p-0">
        <div class="table-responsive">
          <table class="table table-hover mb-0">
            <thead>
              <tr>
                <th>Tanggal</th><th>Tipe</th><th>Kategori</th><th>Deskripsi</th><th>Metode</th><th>Jumlah</th>
              </tr>
            </thead>
            <tbody>
            <?php foreach($transaksi as $t): ?>
              <tr>
                <td><?= $t['tanggal'] ?></td>
                <td>
                  <span class="<?= $t['tipe']==='Masuk'?'text-green':'text-red' ?>">
                    <?= $t['tipe'] ?>
                  </span>
                </td>
                <td><?= htmlspecialchars($t['kategori']) ?></td>
                <td><?= htmlspecialchars($t['deskripsi']) ?></td>
                <td><?= htmlspecialchars($t['metode']) ?></td>
                <td class="<?= $t['tipe']==='Masuk'?'text-green':'text-red' ?>">
                  <?= $t['tipe']==='Masuk'?'+':'-' ?>Rp <?= number_format($t['jumlah']) ?>
                </td>
              </tr>
            <?php endforeach; ?>
            </tbody>
          </table>
        </div>
      </div>
    </div>

  </div>
</main>

<script>
  function toggleSidebar() {
    document.getElementById('sidebar').classList.toggle('show');
  }
</script>
</body>
</html>