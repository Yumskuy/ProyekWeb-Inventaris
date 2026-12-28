<?php
require '../config/koneksi.php';
wajibLogin();
$b = ['nama' => '', 'kategori_id' => 0];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        $nama = trim($_POST['nama']);
        if ($nama === '') throw new Exception('Nama wajib diisi.');
        q('INSERT INTO barang (kategori_id,nama,stok,foto) VALUES (?,?,?,?)',
          [(int)$_POST['kategori_id'], $nama, max(0, (int)$_POST['stok']), uploadFoto($_FILES['foto'])]);
        pindah('dashboard.php');
    } catch (Exception $ex) { $pesan = $ex->getMessage(); }
}
$judul = 'Tambah Barang';
require '../includes/header.php';
require '../includes/form_barang.php';
require '../includes/footer.php';
