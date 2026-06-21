<?php
require_once 'config.php';
requireGuest(); // Redirect ke dashboard jika sudah login

 $error = '';
 $success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nama = trim($_POST['nama'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    $confirm = $_POST['confirm_password'] ?? '';

    // Validasi
    if (empty($nama) || empty($email) || empty($password) || empty($confirm)) {
        $error = 'Semua field wajib diisi.';
    } elseif (strlen($password) < 6) {
        $error = 'Password minimal 6 karakter.';
    } elseif ($password !== $confirm) {
        $error = 'Konfirmasi password tidak cocok.';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = 'Format email tidak valid.';
    } else {
        $result = registerUser($email, $password, $nama);
        if ($result['error']) {
            $error = $result['message'];
        } else {
            // Registrasi sukses, redirect ke login dengan pesan
            header('Location: login.php?registered=1');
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
    <title>Daftar — Ayam Eyang</title>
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

<!-- Register Form -->
<div class="auth-page">
    <div class="auth-box">
        <div class="logo-center fade-in-up">
            <div class="icon">🍗</div>
            <h1>Buat Akun</h1>
            <p>Bergabung bersama Ayam Eyang</p>
        </div>

        <div class="auth-card fade-in-up delay-1">
            <?php if ($error): ?>
                <div class="form-error">
                    <span>⚠️</span> <?= htmlspecialchars($error) ?>
                </div>
            <?php endif; ?>

            <form method="POST" action="" autocomplete="off">
                <div class="form-group">
                    <label for="nama">Nama Lengkap</label>
                    <input 
                        type="text" 
                        id="nama" 
                        name="nama" 
                        class="form-input" 
                        placeholder="Nama lengkap kamu"
                        value="<?= htmlspecialchars($_POST['nama'] ?? '') ?>"
                        required
                    >
                </div>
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
                        placeholder="Minimal 6 karakter"
                        required
                        minlength="6"
                    >
                </div>
                <div class="form-group">
                    <label for="confirm_password">Konfirmasi Password</label>
                    <input 
                        type="password" 
                        id="confirm_password" 
                        name="confirm_password" 
                        class="form-input" 
                        placeholder="Ulangi password"
                        required
                        minlength="6"
                    >
                </div>
                <button type="submit" class="btn btn-orange" style="width:100%;margin-top:8px;">
                    Daftar Sekarang
                </button>
            </form>

            <div class="form-footer">
                Sudah punya akun? <a href="login.php">Masuk di sini</a>
            </div>
        </div>
    </div>
</div>

</body>
</html>