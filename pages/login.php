<?php
if (user()) redirect('dashboard');

$error = null;
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $u = q('SELECT * FROM users WHERE username = ?', [trim($_POST['username'] ?? '')])->fetch();
    if ($u && password_verify($_POST['password'] ?? '', $u['password'])) {
        session_regenerate_id(true);
        unset($u['password']);
        $_SESSION['user'] = $u;
        redirect('dashboard');
    }
    $error = 'Username atau password salah.';
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Masuk · <?= e(setting()['nama_usaha'] ?? 'Booking Futsal') ?></title>
    <meta name="theme-color" content="#B8E3FF">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="assets/css/style.css?v=2">
</head>
<body>
<div class="login-page">
    <form method="post" class="card login-box">
        <?= csrf_field() ?>
        <div class="brand-mark"><?= icon('goal', 24) ?></div>
        <h1>Masuk ke sistem</h1>
        <p><?= e(setting()['nama_usaha'] ?? 'Booking Futsal') ?></p>
        <?php if ($error): ?><div class="alert alert-error"><?= e($error) ?></div><?php endif; ?>
        <div class="field">
            <label for="username">Username</label>
            <input type="text" id="username" name="username" autocomplete="username" required autofocus value="<?= e($_POST['username'] ?? '') ?>">
        </div>
        <div class="field">
            <label for="password">Password</label>
            <input type="password" id="password" name="password" autocomplete="current-password" required>
        </div>
        <button class="btn btn-primary btn-block">Masuk</button>
        <p style="margin:16px 0 0;text-align:center"><a href="<?= url('publik') ?>">Lihat jadwal lapangan (tanpa login)</a></p>
        <div class="demo-note">Akun demo: <b>admin</b> / <b>admin123</b> atau <b>kasir</b> / <b>admin123</b></div>
    </form>
</div>
</body>
</html>
