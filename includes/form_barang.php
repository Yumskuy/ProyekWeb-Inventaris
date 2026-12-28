<section class="kotak">
  <h2><?= e($judul) ?></h2>
  <form method="post" enctype="multipart/form-data"><?= token() ?>
    <label>Nama <input name="nama" maxlength="150" required value="<?= e($b['nama']) ?>"></label>
    <label>Kategori
      <select name="kategori_id" required>
        <?php foreach (q('SELECT * FROM kategori ORDER BY nama') as $k): ?>
        <option value="<?= $k['id'] ?>" <?= $b['kategori_id'] == $k['id'] ? 'selected' : '' ?>><?= e($k['nama']) ?></option>
        <?php endforeach; ?>
      </select>
    </label>
    <?php if (empty($b['id'])): ?>
    <label>Stok awal <input type="number" name="stok" min="0" value="0" required></label>
    <?php endif; ?>
    <label>Foto (JPG/PNG, maks 2 MB) <input type="file" name="foto" accept=".jpg,.jpeg,.png"></label>
    <button>Simpan</button>
  </form>
</section>
