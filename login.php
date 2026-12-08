<?php
require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/includes/layout.php';

if (isLoggedIn()) {
    header('Location: beranda.php');
    exit;
}

$error = '';
$usernameInput = $_COOKIE['vocabify_remember'] ?? '';
$redirectTo = $_GET['redirect'] ?? $_POST['redirect'] ?? 'beranda.php';
// Prevent open redirect
if (!preg_match('/^[a-zA-Z0-9_\-\.\?\=&]+$/', $redirectTo)) {
    $redirectTo = 'beranda.php';
}

if (($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST') {
    $identifier = trim($_POST['username'] ?? '');
    $password   = $_POST['password'] ?? '';
    $remember   = isset($_POST['remember']);
    $usernameInput = $identifier;

    if ($identifier === '' || $password === '') {
        $error = 'Username dan password wajib diisi.';
    } else {
        $pdo = getDB();
        $stmt = $pdo->prepare('SELECT id, username, email, password, full_name FROM users WHERE username = ? OR email = ? LIMIT 1');
        $stmt->execute([$identifier, $identifier]);
        $user = $stmt->fetch();

        if ($user && password_verify($password, $user['password'])) {
            setUserSession($user);
            if ($remember) {
                setcookie('vocabify_remember', $user['username'], time() + (86400 * 30), '/');
            } else {
                setcookie('vocabify_remember', '', time() - 3600, '/');
            }
            header('Location: ' . $redirectTo);
            exit;
        } else {
            $error = 'Username/email atau password salah.';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login — Vocabify</title>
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
            <h1>Hai, siap belajar lagi?</h1>
            <p>Setiap kata baru membawa pengetahuan baru. Masuk untuk menyimpan progres kuis dan lanjutkan petualangan kosakatamu bersama Vocabify!</p>
        </div>

        <?php renderAmicoIllustration(); ?>
    </div>

    <div class="auth-card">
        <h2 class="auth-card-title">Welcome Back!</h2>
        <p class="auth-card-subtitle">Login untuk melanjutkan belajar &amp; menyimpan progres kuis bersama Vocabify.</p>

        <?php if ($error): ?>
            <div class="alert-box alert-error"><?= e($error) ?></div>
        <?php endif; ?>

        <form method="POST" action="login.php">
            <input type="hidden" name="redirect" value="<?= e($redirectTo) ?>">

            <div class="form-group">
                <label for="username" class="form-label">Username atau Email</label>
                <div class="input-box">
                    <img src="assets/figma/icon-user.svg" alt="">
                    <input type="text" id="username" name="username" placeholder="Masukan username atau email" value="<?= e($usernameInput) ?>" required>
                </div>
            </div>

            <div class="form-group">
                <label for="password" class="form-label">Password</label>
                <div class="input-box">
                    <img src="assets/figma/icon-key.svg" alt="">
                    <input type="password" id="password" name="password" placeholder="Masukan Password" required>
                </div>
            </div>

            <div class="auth-row-meta">
                <label class="remember-label">
                    <input type="checkbox" name="remember" <?= $usernameInput !== '' ? 'checked' : '' ?>>
                    <span>Remember Me</span>
                </label>
                <a href="bantuan.php" style="color:var(--brand-blue); font-weight:600;">Lupa password?</a>
            </div>

            <button type="submit" class="btn-pill-submit">Login</button>
        </form>

        <p class="auth-switch">
            Belum punya akun? <a href="register.php">Daftar di sini.</a>
        </p>

        <hr class="auth-divider">

        <p class="auth-footer-note">
            Demo akun: <strong>nabilah</strong> / password: <strong>password123</strong><br>
            atau <a href="beranda.php" style="text-decoration:underline; font-weight:600;">lanjutkan sebagai tamu</a> (progres kuis tidak tersimpan).
        </p>
    </div>
</div>

</body>
</html>
