<?php
session_start();
$users = [
    'adi'   => ['pass'=>'adi123',   'role'=>'admin'],
    'bagas' => ['pass'=>'bagas51',  'role'=>'pegawai'],
    'nila'  => ['pass'=>'nila098',  'role'=>'manager'],
];

if ($_POST) {
    $u = $_POST['username'] ?? '';
    $p = $_POST['password'] ?? '';
    if (isset($users[$u]) && $users[$u]['pass'] === $p) {
        $_SESSION['user'] = $u;
        $_SESSION['role'] = $users[$u]['role'];
        header('Location: dashboard.php');
        exit;
    }
    $error = "Login salah!";
}
?>
<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <title>Login – Merch Store</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="login.css">
</head>
<body>
  <div class="card-login">
    <!-- Header -->
    <div class="header">
      <h4>Merch Store</h4>
      <small>Masuk ke sistem manajemen toko</small>
    </div>

    <!-- Form -->
    <div class="body">
      <form method="post">
        <div class="mb-3">
          <label class="form-label">Username</label>
          <input class="form-control" name="username" placeholder="Masukkan username" required>
        </div>
        <div class="mb-3">
          <label class="form-label">Password</label>
          <input class="form-control" type="password" name="password" placeholder="Masukkan password" required>
        </div>
        <?php if (!empty($error)): ?>
          <div class="alert alert-danger"><?= $error ?></div>
        <?php endif; ?>
        <button class="btn btn-pink">Login</button>
      </form>

    </div>
  </div>
</body>
</html>