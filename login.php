<?php
require 'config.php';
$pesan = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    cekToken();
    $user = trim($_POST['user'] ?? '');
    $pass = $_POST['password'] ?? '';

    $admin = query('SELECT * FROM admin WHERE username = ?', [$user])->fetch();
    if ($admin && password_verify($pass, $admin['password'])) {
        session_regenerate_id(true);
        $_SESSION['peran'] = 'admin';
        $_SESSION['id'] = $admin['username'];
        header('Location: admin.php'); exit;
    }
    $siswa = query('SELECT * FROM siswa WHERE nis = ?', [$user])->fetch();
    if ($siswa && password_verify($pass, $siswa['password'])) {
        session_regenerate_id(true);
        $_SESSION['peran'] = 'siswa';
        $_SESSION['id'] = $siswa['nis'];
        header('Location: index.php'); exit;
    }
    $pesan = 'NIS/username atau password salah. Coba lagi.';
}
kepala('Masuk');
?>
<form method="post" class="kotak sempit">
    <?= inputToken() ?>
    <?php if ($pesan): ?><p class="pesan salah"><?= e($pesan) ?></p><?php endif ?>
    <label>NIS (siswa) atau username (admin)<input name="user" required autofocus></label>
    <label>Password<input type="password" name="password" required></label>
    <button>Masuk</button>
</form>
<?php kaki();
