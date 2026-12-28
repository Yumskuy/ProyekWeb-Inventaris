<?php
require '../config/koneksi.php';
wajibLogin();
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = (int)$_POST['barang_id'];
    $jumlah = (int)$_POST['jumlah'];
    $jenis = $_POST['jenis'] === 'keluar' ? 'keluar' : 'masuk';
    $ubah = $jenis === 'masuk' ? $jumlah : -$jumlah;
    $db->beginTransaction();
    // stok tidak boleh jadi minus
    if ($jumlah > 0 && q('UPDATE barang SET stok=stok+? WHERE id=? AND stok+?>=0', [$ubah, $id, $ubah])->rowCount()) {
        q('INSERT INTO transaksi (barang_id,jenis,jumlah) VALUES (?,?,?)', [$id, $jenis, $jumlah]);
        $db->commit();
        pindah('transaksi.php');
    }
    $db->rollBack();
    $pesan = 'Gagal: jumlah tidak valid atau stok tidak cukup.';
}
require '../includes/header.php';
?>
<section>
  <h2>Stok Masuk/Keluar</h2>
  <form method="post" class="baris"><?= token() ?>
    <select name="barang_id" required>
      <?php foreach (q('SELECT * FROM barang ORDER BY nama') as $b): ?>
      <option value="<?= $b['id'] ?>"><?= e($b['nama']) ?> (stok <?= $b['stok'] ?>)</option>
      <?php endforeach; ?>
    </select>
    <select name="jenis"><option value="masuk">Masuk</option><option value="keluar">Keluar</option></select>
    <input type="number" name="jumlah" min="1" placeholder="Jumlah" required>
    <button>Simpan</button>
  </form>
  <div class="geser">
    <table>
      <tr><th>Tanggal</th><th>Barang</th><th>Jenis</th><th>Jumlah</th></tr>
      <?php foreach (q('SELECT t.*, b.nama FROM transaksi t JOIN barang b ON b.id=t.barang_id ORDER BY t.id DESC') as $t): ?>
      <tr><td><?= e($t['tanggal']) ?></td><td><?= e($t['nama']) ?></td><td><?= e($t['jenis']) ?></td><td><?= $t['jumlah'] ?></td></tr>
      <?php endforeach; ?>
    </table>
  </div>
</section>
<?php require '../includes/footer.php'; ?>
