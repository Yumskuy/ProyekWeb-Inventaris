<?php
require '../config/koneksi.php';
wajibLogin();
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = (int)($_POST['id'] ?? 0);
    $nama = trim($_POST['nama'] ?? '');
    try {
        if ($_POST['aksi'] === 'hapus') q('DELETE FROM kategori WHERE id=?', [$id]);
        elseif ($nama === '') throw new Exception();
        elseif ($id) q('UPDATE kategori SET nama=? WHERE id=?', [$nama, $id]);
        else q('INSERT INTO kategori (nama) VALUES (?)', [$nama]);
        pindah('kategori.php');
    } catch (Exception $ex) { $pesan = 'Gagal: nama kosong/sudah ada, atau kategori masih dipakai barang.'; }
}
require '../includes/header.php';
?>
<section>
  <h2>Kategori</h2>
  <form method="post" class="baris"><?= token() ?>
    <input name="nama" placeholder="Kategori baru" maxlength="100" required>
    <button name="aksi" value="simpan">Tambah</button>
  </form>
  <?php foreach (q('SELECT * FROM kategori ORDER BY nama') as $k): ?>
  <form method="post" class="baris"><?= token() ?>
    <input type="hidden" name="id" value="<?= $k['id'] ?>">
    <input name="nama" value="<?= e($k['nama']) ?>" maxlength="100" required>
    <button name="aksi" value="simpan">Ubah</button>
    <button name="aksi" value="hapus" class="merah" onclick="return confirm('Hapus kategori?')">Hapus</button>
  </form>
  <?php endforeach; ?>
</section>
<?php require '../includes/footer.php'; ?>
