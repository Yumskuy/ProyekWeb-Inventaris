<?php
session_start();
$db = new PDO('mysql:host=localhost;dbname=db_inventaris;charset=utf8mb4', 'root', '', [
    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
]);

// Jalankan query dengan prepared statement
function q($sql, $data = []) {
    global $db;
    $stmt = $db->prepare($sql);
    $stmt->execute($data);
    return $stmt;
}
// Cegah XSS
function e($teks) { return htmlspecialchars((string)$teks, ENT_QUOTES, 'UTF-8'); }
function pindah($url) { header("Location: $url"); exit; }
function wajibLogin() { if (empty($_SESSION['user'])) pindah('../auth/login.php'); }

// Token CSRF: semua form POST wajib membawanya
$_SESSION['token'] ??= bin2hex(random_bytes(16));
if ($_SERVER['REQUEST_METHOD'] === 'POST' && !hash_equals($_SESSION['token'], $_POST['token'] ?? '')) {
    exit('Permintaan tidak valid.');
}
function token() { return '<input type="hidden" name="token" value="'.$_SESSION['token'].'">'; }

// Upload gambar: cek ekstensi, ukuran, dan isi file
function uploadFoto($file) {
    if ($file['error'] === UPLOAD_ERR_NO_FILE) return null;
    if ($file['error'] !== UPLOAD_ERR_OK || $file['size'] > 2 * 1024 * 1024)
        throw new Exception('Upload gagal. Ukuran maksimal 2 MB.');
    $ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
    if (!in_array($ext, ['jpg', 'jpeg', 'png']) || !getimagesize($file['tmp_name']))
        throw new Exception('File harus gambar JPG atau PNG.');
    $nama = bin2hex(random_bytes(8)) . ".$ext";
    if (!move_uploaded_file($file['tmp_name'], __DIR__ . "/../assets/uploads/$nama"))
        throw new Exception('Gambar tidak bisa disimpan.');
    return $nama;
}
function hapusFoto($nama) {
    $path = __DIR__ . "/../assets/uploads/$nama";
    if ($nama && is_file($path)) unlink($path);
}
