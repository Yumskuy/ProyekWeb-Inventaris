<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Inventaris Barang</title>
  <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>
<header>
  <h1>Inventaris Barang</h1>
  <?php if (!empty($_SESSION['user'])): ?>
  <nav>
    <a href="../pages/dashboard.php">Barang</a>
    <a href="../pages/kategori.php">Kategori</a>
    <a href="../pages/transaksi.php">Stok Masuk/Keluar</a>
    <a href="../auth/logout.php">Logout (<?= e($_SESSION['user']) ?>)</a>
  </nav>
  <?php endif; ?>
</header>
<main>
<?php if (!empty($pesan)): ?><p class="pesan"><?= e($pesan) ?></p><?php endif; ?>
