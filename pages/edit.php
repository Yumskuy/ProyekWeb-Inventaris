<?php
require '../config/koneksi.php';
wajibLogin();
$b = q('SELECT * FROM barang WHERE id=?', [(int)($_GET['id'] ?? 0)])->fetch();
if (!$b) pindah('dashboard.php');
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        $nama = trim($_POST['nama']);
        if ($nama === '') throw new Exception('Nama wajib diisi.');
        $baru = uploadFoto($_FILES['foto']);
        q('UPDATE barang SET kategori_id=?, nama=?, foto=? WHERE id=?',
          [(int)$_POST['kategori_id'], $nama, $baru ?? $b['foto'], $b['id']]);
        if ($baru) hapusFoto($b['foto']);
        pindah('dashboard.php');
    } catch (Exception $ex) { $pesan = $ex->getMessage(); }
}
$judul = 'Edit Barang';
require '../includes/header.php';
require '../includes/form_barang.php';
require '../includes/footer.php';
