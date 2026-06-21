<?php
require_once 'config.php';
requireGuest(); // Redirect ke dashboard jika sudah login

 $error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

    if (empty($email) || empty($password)) {
        $error = 'Email dan password wajib diisi.';
    } else {
        $result = loginUser($email, $password);
        if ($result['error']) {
            $error = $result['message'];
        } else {
            setUserSession($result['data']);
            header('Location: dashboard.php');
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
    <title>Masuk — Ayam Eyang</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="bg-glow"></div>

<!-- Navbar -->
<nav class="navbar">
    <a href="index.php" class="nav-logo">
        <div class="icon">🍗</div>
        Ayam Eyang
    </a>
    <div class="nav-actions">
        <a href="index.php" class="btn btn-ghost btn-sm">← Kembali</a>
    </div>
</nav>

<!-- Login Form -->
<div class="auth-page">
    <div class="auth-box">
        <div class="logo-center fade-in-up">
            <div class="icon">🍗</div>
            <h1>Selamat Datang</h1>
            <p>Masuk ke akun Ayam Eyang kamu</p>
        </div>

        <div class="auth-card fade-in-up delay-1">
            <?php if ($error): ?>
                <div class="form-error">
                    <span>⚠️</span> <?= htmlspecialchars($error) ?>
                </div>
            <?php endif; ?>

            <form method="POST" action="" autocomplete="off">
                <div class="form-group">
                    <label for="email">Email</label>
                    <input 
                        type="email" 
                        id="email" 
                        name="email" 
                        class="form-input" 
                        placeholder="nama@email.com"
                        value="<?= htmlspecialchars($_POST['email'] ?? '') ?>"
                        required
                    >
                </div>
                <div class="form-group">
                    <label for="password">Password</label>
                    <input 
                        type="password" 
                        id="password" 
                        name="password" 
                        class="form-input" 
                        placeholder="Masukkan password"
                        required
                        minlength="6"
                    >
                </div>
                <button type="submit" class="btn btn-orange" style="width:100%;margin-top:8px;">
                    Masuk
                </button>
            </form>

            <div class="form-footer">
                Belum punya akun? <a href="register.php">Daftar sekarang</a>
            </div>
        </div>
    </div>
</div>

</body>
</html>