<?php
require '../config/koneksi.php';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $user = q('SELECT * FROM users WHERE username=?', [trim($_POST['username'])])->fetch();
    if ($user && password_verify($_POST['password'], $user['password'])) {
        session_regenerate_id(true);
        $_SESSION['user'] = $user['username'];
        pindah('../pages/dashboard.php');
    }
    $pesan = 'Username atau password salah.';
}
require '../includes/header.php';
?>
<section class="kotak">
  <h2>Login</h2>
  <form method="post"><?= token() ?>
    <label>Username <input name="username" required></label>
    <label>Password <input type="password" name="password" required></label>
    <button>Masuk</button>
  </form>
  <p><a href="register.php">Belum punya akun? Register</a></p>
</section>
<?php require '../includes/footer.php'; ?>
