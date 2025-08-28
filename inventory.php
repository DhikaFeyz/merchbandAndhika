<?php
require 'config.php';

$prods = $pdo->query("SELECT * FROM produk ORDER BY nama")->fetchAll(PDO::FETCH_ASSOC);

if ($_POST) {
    $id_produk = (int)($_POST['id_produk'] ?? 0);
    $jumlah    = (int)($_POST['jumlah']  ?? 0);
    $tipe      = $_POST['tipe'] === 'Barang Keluar' ? 'Keluar' : 'Masuk';
    $catatan   = trim($_POST['catatan'] ?? '');

    $pdo->beginTransaction();

    $row = $pdo->prepare("SELECT stok,harga FROM produk WHERE id=?");
    $row->execute([$id_produk]);
    $prod = $row->fetch();

    if ($prod) {
        $stokBaru = $tipe === 'Masuk' ? $prod['stok'] + $jumlah : $prod['stok'] - $jumlah;
        $pdo->prepare("UPDATE produk SET stok=? WHERE id=?")->execute([$stokBaru, $id_produk]);

        $total = $jumlah * $prod['harga'];
        $sign  = $tipe === 'Masuk' ? 1 : -1;
        $pdo->prepare("INSERT INTO transaksi(id_produk,jumlah,total,catatan,tanggal)
                       VALUES (?,?,?,?,CURDATE())")
              ->execute([$id_produk, $sign * $jumlah, $total, $catatan]);
    }

    $pdo->commit();
    echo "<script>alert('Transaksi tersimpan!');location='inventory.php';</script>";
}
?>
<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <title>Manajemen Inventory – Merch Store</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="inventory.css">
</head>
<body>
  <header class="top-bar">
    <div class="logo">Merch Store</div>
  </header>

  <aside id="sidebar" class="sidebar">
<nav class="nav flex-column p-3">
    <a class="nav-link" href="dashboard.php">🏠 Dashboard</a>
    <a class="nav-link" href="keuangan.php">💰 Keuangan</a>
    <a class="nav-link" href="laporan.php">📊 Laporan</a>
  </nav>
  </nav>
</aside>

  <!-- ===== WRAPPER ===== -->
  <div class="wrapper">
    <div class="row g-4">
      <!-- ===== DAFTAR PRODUK ===== -->
      <div class="col-md-8">
        <div class="card">
          <div class="card-header">Daftar Produk</div>
          <div class="card-body p-0">
            <table class="table table-hover mb-0">
              <thead>
                <tr>
                  <th>Nama Produk</th><th>Kategori</th><th>Stok</th>
                  <th>Min. Stok</th><th>Harga</th><th>Status</th>
                </tr>
              </thead>
              <tbody>
                <?php foreach ($prods as $p): ?>
                  <tr>
                    <td><?= htmlspecialchars($p['nama']) ?></td>
                    <td><?= htmlspecialchars($p['kategori']) ?></td>
                    <td><?= $p['stok'] ?></td>
                    <td><?= $p['min_stok'] ?></td>
                    <td>Rp <?= number_format($p['harga']) ?></td>
                    <td>
                      <?php if ($p['stok'] < $p['min_stok']): ?>
                        <span class="status-low">Stok Rendah</span>
                      <?php else: ?>
                        <span class="status-normal">Normal</span>
                      <?php endif; ?>
                    </td>
                  </tr>
                <?php endforeach; ?>
              </tbody>
            </table>
          </div>
        </div>
      </div>

      <!-- ===== TAMBAH TRANSAKSI BARANG ===== -->
      <div class="col-md-4">
        <div class="card">
          <div class="card-header">Tambah Transaksi Barang</div>
          <div class="card-body">
            <form method="post">
              <label class="form-label">Produk</label>
              <select class="form-select" name="id_produk" required>
  <option value="" disabled selected>Pilih produk</option>


  <?php foreach ($prods as $p): ?>
    <option value="<?=$p['id']?>"><?=htmlspecialchars($p['nama'])?></option>
  <?php endforeach; ?>
</select>

              <label class="form-label">Tipe Transaksi</label>
              <select class="form-select mb-2" name="tipe" required>
                <option>Barang Masuk</option>
                <option>Barang Keluar</option>
              </select>

              <label class="form-label">Jumlah</label>
              <input class="form-control mb-2" type="number" min="1" name="jumlah" required>

              <label class="form-label">Catatan (opsional)</label>
              <input class="form-control mb-3" name="catatan" placeholder="Contoh: restock dari supplier">

              <button class="btn btn-pink w-100">Simpan Transaksi</button>
            </form>
          </div>
        </div>
      </div>
    </div>
  </div>
</body>
</html>