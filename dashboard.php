<?php
require_once 'config.php';
requireLogin(); // Wajib login

 $user = getUser();
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard — Ayam Eyang</title>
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
        <a href="index.php" class="btn btn-ghost btn-sm">← Beranda</a>
        <a href="logout.php" class="btn btn-secondary btn-sm">Keluar</a>
    </div>
</nav>

<!-- Dashboard Content -->
<div class="dashboard">
    <div class="dash-header fade-in-up">
        <h1>Halo, <?= htmlspecialchars($user['nama']) ?> 👋</h1>
        <p>Selamat datang di dashboard Ayam Eyang</p>
    </div>

    <div class="dash-grid">
        <div class="dash-card fade-in-up delay-1">
            <div class="label">Total Pesanan</div>
            <div class="value orange">0</div>
            <div class="sub">Belum ada pesanan</div>
        </div>
        <div class="dash-card fade-in-up delay-2">
            <div class="label">Poin Reward</div>
            <div class="value">0</div>
            <div class="sub">Belum terkumpul</div>
        </div>
        <div class="dash-card fade-in-up delay-3">
            <div class="label">Status</div>
            <div class="value" style="font-size:22px;">🟢 Aktif</div>
            <div class="sub">Akun terverifikasi</div>
        </div>
    </div>

    <div class="dash-profile fade-in-up delay-4">
        <h2>Profil Saya</h2>
        <div class="profile-row">
            <span class="key">Nama</span>
            <span class="val"><?= htmlspecialchars($user['nama']) ?></span>
        </div>
        <div class="profile-row">
            <span class="key">Email</span>
            <span class="val"><?= htmlspecialchars($user['email']) ?></span>
        </div>
        <div class="profile-row">
            <span class="key">User ID</span>
            <span class="val" style="font-family:monospace;font-size:12px;color:rgb(115,115,115);"><?= htmlspecialchars(substr($user['uid'], 0, 20)) ?>...</span>
        </div>
        <div class="profile-row">
            <span class="key">Role</span>
            <span class="val">Customer</span>
        </div>
    </div>
</div>

<!-- Toast -->
<div id="toast" class="toast"></div>

<script>
const params = new URLSearchParams(window.location.search);
if (params.get('welcome') === '1') {
    const toast = document.getElementById('toast');
    toast.className = 'toast success';
    toast.innerHTML = '✅ Login berhasil!';
    toast.classList.add('show');
    setTimeout(() => toast.classList.remove('show'), 4000);
}
</script>

</body>
</html>