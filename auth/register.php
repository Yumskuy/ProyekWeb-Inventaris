<?php
require '../config/koneksi.php';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $u = trim($_POST['username']);
    $p = $_POST['password'];
    if ($u === '' || strlen($p) < 6) $pesan = 'Username wajib diisi, password minimal 6 karakter.';
    elseif (q('SELECT id FROM users WHERE username=?', [$u])->fetch()) $pesan = 'Username sudah dipakai.';
    else {
        q('INSERT INTO users (username,password) VALUES (?,?)', [$u, password_hash($p, PASSWORD_DEFAULT)]);
        pindah('login.php');
    }
}
require '../includes/header.php';
?>
<section class="kotak">
  <h2>Register</h2>
  <form method="post"><?= token() ?>
    <label>Username <input name="username" maxlength="50" required></label>
    <label>Password <input type="password" name="password" minlength="6" required></label>
    <button>Daftar</button>
  </form>
  <p><a href="login.php">Sudah punya akun? Login</a></p>
</section>
<?php require '../includes/footer.php'; ?>
