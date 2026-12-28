<?php
require '../config/koneksi.php';
wajibLogin();
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $b = q('SELECT foto FROM barang WHERE id=?', [(int)$_POST['id']])->fetch();
    if ($b) {
        q('DELETE FROM barang WHERE id=?', [(int)$_POST['id']]);
        hapusFoto($b['foto']);
    }
}
pindah('dashboard.php');
