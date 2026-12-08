<?php
require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/includes/layout.php';

if (isLoggedIn()) {
    header('Location: beranda.php');
    exit;
}

$error = '';
$username = '';
$email    = '';

if (($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $email    = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

    if ($username === '' || $email === '' || $password === '') {
        $error = 'Semua kolom wajib diisi.';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = 'Format email tidak valid.';
    } elseif (strlen($password) < 8 || !preg_match('/[A-Za-z]/', $password) || !preg_match('/[0-9]/', $password)) {
        $error = 'Password minimal 8 karakter dan harus menggunakan kombinasi huruf serta angka.';
    } else {
        $pdo = getDB();
        $check = $pdo->prepare('SELECT id FROM users WHERE username = ? OR email = ? LIMIT 1');
        $check->execute([$username, $email]);
        if ($check->fetch()) {
            $error = 'Username atau email sudah terdaftar. Silakan login.';
        } else {
            $hash = password_hash($password, PASSWORD_DEFAULT);
            $ins  = $pdo->prepare('INSERT INTO users (username, email, password, full_name) VALUES (?, ?, ?, ?)');
            $ins->execute([$username, $email, $hash, $username]);
            $newId = (int) $pdo->lastInsertId();

            setUserSession([
                'id'        => $newId,
                'username'  => $username,
                'full_name' => $username,
                'email'     => $email,
            ]);

            header('Location: beranda.php');
            exit;
        }
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Akun — Vocabify</title>
    <link rel="stylesheet" href="assets/css/styles.css">
</head>
<body class="auth-page">

<div class="landing-blobs" aria-hidden="true">
    <img src="assets/figma/bg-blobs.svg" alt="" class="blob-layer blob-layer--top">
</div>

<div class="auth-container">
    <div class="auth-left">
        <?php renderBrandLogo(true, 'index.php'); ?>

        <div class="auth-intro">
            <h1>Yuk, belajar vocab!</h1>
            <p>Setiap kata baru membawa pengetahuan baru. Daftar dan mulai petualangan kosakatamu bersama Vocabify!</p>
        </div>

        <?php renderAmicoIllustration(); ?>
    </div>

    <div class="auth-card">
        <h2 class="auth-card-title">Mulai petualanganmu!</h2>
        <p class="auth-card-subtitle">Satu akun untuk menyimpan progres ribuan kata baru.</p>

        <?php if ($error): ?>
            <div class="alert-box alert-error"><?= e($error) ?></div>
        <?php endif; ?>

        <form method="POST" action="register.php">
            <div class="form-group">
                <label for="username" class="form-label">Username</label>
                <div class="input-box">
                    <img src="assets/figma/icon-user.svg" alt="">
                    <input type="text" id="username" name="username" placeholder="Pilih nama pengguna" value="<?= e($username) ?>" required>
                </div>
            </div>

            <div class="form-group">
                <label for="email" class="form-label">Email</label>
                <div class="input-box">
                    <img src="assets/figma/icon-mail.svg" alt="">
                    <input type="email" id="email" name="email" placeholder="nama@email.com" value="<?= e($email) ?>" required>
                </div>
            </div>

            <div class="form-group">
                <label for="password" class="form-label">Password</label>
                <div class="input-box">
                    <img src="assets/figma/icon-key.svg" alt="">
                    <input type="password" id="password" name="password" placeholder="Minimal 8 karakter" minlength="8" required>
                </div>
            </div>

            <p class="form-hint">Gunakan kombinasi huruf dan angka.</p>

            <button type="submit" class="btn-pill-submit">Daftar akun</button>
        </form>

        <p class="auth-switch">
            Sudah punya akun? <a href="login.php">Login di sini</a>
        </p>

        <p class="auth-footer-note" style="margin-top:20px;">
            Belajar sedikit, bertumbuh setiap hari.
        </p>
    </div>
</div>

</body>
</html>
