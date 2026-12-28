<?php
require '../config/koneksi.php';
wajibLogin();
$cari = trim($_GET['cari'] ?? '');
$kat = (int)($_GET['kategori'] ?? 0);
$sql = 'SELECT b.*, k.nama AS kategori FROM barang b JOIN kategori k ON k.id=b.kategori_id WHERE b.nama LIKE ?';
$data = ["%$cari%"];
if ($kat) { $sql .= ' AND b.kategori_id=?'; $data[] = $kat; }
$barang = q("$sql ORDER BY b.nama", $data)->fetchAll();
require '../includes/header.php';
?>
<section>
  <h2>Daftar Barang</h2>
  <form class="baris">
    <input name="cari" placeholder="Cari nama barang" value="<?= e($cari) ?>">
    <select name="kategori">
      <option value="0">Semua kategori</option>
      <?php foreach (q('SELECT * FROM kategori ORDER BY nama') as $k): ?>
      <option value="<?= $k['id'] ?>" <?= $kat == $k['id'] ? 'selected' : '' ?>><?= e($k['nama']) ?></option>
      <?php endforeach; ?>
    </select>
    <button>Cari</button>
    <a class="tombol" href="tambah.php">+ Tambah Barang</a>
  </form>
  <div class="grid">
  <?php foreach ($barang as $b): ?>
    <article>
      <?php if ($b['foto']): ?><img src="../assets/uploads/<?= e($b['foto']) ?>" alt="<?= e($b['nama']) ?>"><?php endif; ?>
      <h3><?= e($b['nama']) ?></h3>
      <p><?= e($b['kategori']) ?> · Stok: <?= $b['stok'] ?></p>
      <p><strong><?= $b['stok'] > 0 ? 'Tersedia' : 'Habis' ?></strong></p>
      <div class="baris">
        <a class="tombol" href="edit.php?id=<?= $b['id'] ?>">Edit</a>
        <form method="post" action="hapus.php" onsubmit="return confirm('Hapus barang ini?')"><?= token() ?>
          <input type="hidden" name="id" value="<?= $b['id'] ?>">
          <button class="merah">Hapus</button>
        </form>
      </div>
    </article>
  <?php endforeach; ?>
  </div>
  <?php if (!$barang): ?><p>Belum ada barang.</p><?php endif; ?>
</section>
<?php require '../includes/footer.php'; ?>
