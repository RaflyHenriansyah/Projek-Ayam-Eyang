<?php
require_once 'config.php';
 $user = getUser();
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ayam Eyang — Lada Menggoda</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="style.css">
    <style>
        /* ===== MOBILE HAMBURGER ===== */
        .hamburger {
            display: none;
            flex-direction: column;
            gap: 5px;
            background: none;
            border: none;
            padding: 8px;
            cursor: pointer;
            z-index: 1100;
        }
        .hamburger span {
            display: block;
            width: 22px;
            height: 2px;
            background: #ffffff;
            border-radius: 2px;
            transition: all 0.3s;
        }
        .hamburger.open span:nth-child(1) {
            transform: rotate(45deg) translate(5px, 5px);
        }
        .hamburger.open span:nth-child(2) { opacity: 0; }
        .hamburger.open span:nth-child(3) {
            transform: rotate(-45deg) translate(5px, -5px);
        }

        /* Mobile nav overlay */
        .mobile-nav {
            display: none;
            position: fixed;
            inset: 0;
            background: rgba(5, 5, 5, 0.96);
            backdrop-filter: blur(24px);
            -webkit-backdrop-filter: blur(24px);
            z-index: 1050;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            gap: 12px;
            opacity: 0;
            transition: opacity 0.3s;
        }
        .mobile-nav.show {
            display: flex;
            opacity: 1;
        }
        .mobile-nav a {
            font-size: 24px;
            font-weight: 400;
            color: rgb(163,163,163);
            padding: 14px 32px;
            border-radius: 16px;
            transition: all 0.3s;
            text-align: center;
            width: 260px;
        }
        .mobile-nav a:hover,
        .mobile-nav a.active {
            color: #ffffff;
            background: rgba(255,255,255,0.06);
        }
        .mobile-nav .mobile-actions {
            margin-top: 24px;
            display: flex;
            flex-direction: column;
            gap: 12px;
            width: 260px;
        }
        .mobile-nav .mobile-actions .btn {
            width: 100%;
            justify-content: center;
        }

        @media (max-width: 768px) {
            .hamburger { display: flex; }
            .nav-links { display: none !important; }
            .nav-actions .btn { display: none; }
        }

        /* ===== MAP RESPONSIVE ===== */
        .location-map iframe {
            display: block;
        }
        @media (max-width: 768px) {
            .location-map iframe {
                border-radius: 24px 24px 0 0 !important;
            }
        }
        @media (min-width: 769px) {
            .location-map iframe {
                border-radius: 24px 0 0 24px !important;
            }
        }
    </style>
</head>
<body>

<!-- Background Glow -->
<div class="bg-glow"></div>

<!-- Mobile Nav Overlay -->
<div class="mobile-nav" id="mobileNav">
    <a href="#home" class="active" onclick="closeMobile()">Home</a>
    <a href="#menu" onclick="closeMobile()">Menu</a>
    <a href="#about" onclick="closeMobile()">About</a>
    <a href="#gallery" onclick="closeMobile()">Gallery</a>
    <a href="#location" onclick="closeMobile()">Location</a>
    <div class="mobile-actions">
        <?php if ($user): ?>
            <a href="dashboard.php" class="btn btn-secondary"><?= htmlspecialchars($user['nama']) ?></a>
            <a href="logout.php" class="btn btn-ghost">Keluar</a>
        <?php else: ?>
            <a href="login.php" class="btn btn-secondary">Masuk</a>
            <a href="register.php" class="btn btn-primary">Daftar</a>
        <?php endif; ?>
    </div>
</div>

<!-- Navbar -->
<nav class="navbar">
    <a href="index.php" class="nav-logo">
        <div class="icon">🍗</div>
        <span class="nav-logo-text">Ayam Eyang</span>
    </a>
    <ul class="nav-links">
        <li><a href="#home" class="active">Home</a></li>
        <li><a href="#menu">Menu</a></li>
        <li><a href="#about">About</a></li>
        <li><a href="#gallery">Gallery</a></li>
        <li><a href="#location">Location</a></li>
    </ul>
    <div class="nav-actions">
        <?php if ($user): ?>
            <a href="dashboard.php" class="btn btn-secondary btn-sm"><?= htmlspecialchars($user['nama']) ?></a>
            <a href="logout.php" class="btn btn-ghost btn-sm">Keluar</a>
        <?php else: ?>
            <a href="login.php" class="btn btn-ghost btn-sm">Masuk</a>
            <a href="register.php" class="btn btn-primary btn-sm">Daftar</a>
        <?php endif; ?>
        <button class="hamburger" id="hamburgerBtn" aria-label="Menu">
            <span></span><span></span><span></span>
        </button>
    </div>
</nav>

<!-- Hero -->
<section class="hero" id="home">
    <div class="hero-content">
        <div class="hero-badge fade-in-up">
            <span>🔥</span> Est. 2019
        </div>
        <h1 class="hero-title fade-in-up delay-1">
            Ayam <em>Eyang</em>
        </h1>
        <p class="hero-subtitle fade-in-up delay-2">Lada Menggoda</p>
        <p class="hero-est fade-in-up delay-3">Resep keluarga sejak 2019, rasa yang tak pernah berubah</p>
        <div class="hero-actions fade-in-up delay-4">
            <a href="#menu" class="btn btn-primary btn-lg">Lihat Menu</a>
            <a href="#about" class="btn btn-secondary btn-lg">Tentang Kami</a>
        </div>
    </div>
</section>

<div class="section-divider"></div>

<!-- Menu -->
<section class="section" id="menu">
    <div class="section-label"><span class="line"></span> Menu Kami</div>
    <h2 class="section-title">Pilihan <em style="font-style:normal;background:linear-gradient(135deg,#f97316,#dc2626);-webkit-background-clip:text;-webkit-text-fill-color:transparent;background-clip:text;">Terbaik</em></h2>
    <p class="section-desc">Setiap hidangan dimasak dengan bumbu racikan eyang yang telah turun-temurun.</p>

    <div class="menu-grid">
        <div class="menu-card">
            <img src="foto/ayam bakar.jfif" alt="Ayam Bakar" class="menu-card-img" loading="lazy">
            <div class="menu-card-body">
                <h3 class="menu-card-name">Ayam Bakar</h3>
                <p class="menu-card-desc">Ayam bakar dengan bumbu kecap khas eyang, dibakar sempurna hingga aromanya menggoda.</p>
                <span class="menu-card-price">Rp 25.000</span>
            </div>
        </div>
        <div class="menu-card">
            <img src="foto/ayam goreng.jfif" alt="Ayam Goreng" class="menu-card-img" loading="lazy">
            <div class="menu-card-body">
                <h3 class="menu-card-name">Ayam Goreng</h3>
                <p class="menu-card-desc">Ayam goreng renyah di luar, empuk di dalam dengan taburan bumbu gurih.</p>
                <span class="menu-card-price">Rp 22.000</span>
            </div>
        </div>
        <div class="menu-card">
            <img src="foto/ayam geprek.jfif" alt="Ayam Geprek" class="menu-card-img" loading="lazy">
            <div class="menu-card-body">
                <h3 class="menu-card-name">Ayam Geprek</h3>
                <p class="menu-card-desc">Ayam crispy digeprek dengan sambal lada pedas yang bikin ketagihan.</p>
                <span class="menu-card-price">Rp 23.000</span>
            </div>
        </div>
        <div class="menu-card">
            <img src="foto/es teh manis.jfif" alt="Es Teh Manis" class="menu-card-img" loading="lazy">
            <div class="menu-card-body">
                <h3 class="menu-card-name">Es Teh Manis</h3>
                <p class="menu-card-desc">Teh manis segar dingin, pelengkap sempurna untuk setiap hidangan ayam.</p>
                <span class="menu-card-price">Rp 5.000</span>
            </div>
        </div>
    </div>
</section>

<div class="section-divider"></div>

<!-- About -->
<section class="section" id="about">
    <div class="section-label"><span class="line"></span> Tentang Kami</div>
    <h2 class="section-title">Dapur <em style="font-style:normal;background:linear-gradient(135deg,#f97316,#dc2626);-webkit-background-clip:text;-webkit-text-fill-color:transparent;background-clip:text;">Eyang</em></h2>
    <p class="section-desc">Ayam Eyang menyajikan ayam dengan resep keluarga yang terus dijaga. Rasa tetap konsisten dengan bahan segar dan proses yang teratur.</p>

    <div class="about-grid">
        <div class="about-card">
            <div class="about-card-icon">📜</div>
            <h3>Awal Mula</h3>
            <p>Resep keluarga yang telah diwariskan turun-temurun, menjaga rasa otentik sejak pertama kali dibuat. Setiap sajian menyimpan cerita dan cinta dari dapur eyang.</p>
        </div>
        <div class="about-card">
            <div class="about-card-icon">🌿</div>
            <h3>Keunggulan</h3>
            <p>Bahan segar tanpa pengawet, dipilih langsung dari petani terpercaya. Kami percaya kualitas bahan menentukan kualitas rasa di setiap gigitan.</p>
        </div>
        <div class="about-card">
            <div class="about-card-icon">🔥</div>
            <h3>Proses</h3>
            <p>Empuk dan bumbu meresap sempurna. Setiap ayam dimasak dengan proses yang teliti — dari marinasi hingga penyajian, semuanya terukur.</p>
        </div>
    </div>
</section>

<div class="section-divider"></div>

<!-- Gallery -->
<section class="section" id="gallery">
    <div class="section-label"><span class="line"></span> Gallery</div>
    <h2 class="section-title">Momen <em style="font-style:normal;background:linear-gradient(135deg,#f97316,#dc2626);-webkit-background-clip:text;-webkit-text-fill-color:transparent;background-clip:text;">Kami</em></h2>
    <p class="section-desc">Intip suasana dan sajian lezat dari Ayam Eyang.</p>

    <div class="gallery-grid">
        <div class="gallery-item">
            <img src="foto/suasana restoran.jfif" alt="Gallery 1" loading="lazy">
            <div class="overlay"><span>Suasana Restoran</span></div>
        </div>
        <div class="gallery-item">
            <img src="foto/ayam bakar special.jfif" alt="Gallery 2" loading="lazy">
            <div class="overlay"><span>Ayam Bakar Spesial</span></div>
        </div>
        <div class="gallery-item">
            <img src="foto/sambal lada.jfif" alt="Gallery 3" loading="lazy">
            <div class="overlay"><span>Sambal Lada</span></div>
        </div>
        <div class="gallery-item">
            <img src="foto/nasi ayam komlit.jfif" alt="Gallery 4" loading="lazy">
            <div class="overlay"><span>Nasi Ayam Komplit</span></div>
        </div>
        <div class="gallery-item">
            <img src="foto/es teh manis.jfif" alt="Gallery 5" loading="lazy">
            <div class="overlay"><span>Es Teh Manis</span></div>
        </div>
    </div>
</section>

<div class="section-divider"></div>

<!-- Location — UPDATED: Bandung -->
<section class="section" id="location">
    <div class="section-label"><span class="line"></span> Lokasi</div>
    <h2 class="section-title">Temukan <em style="font-style:normal;background:linear-gradient(135deg,#f97316,#dc2626);-webkit-background-clip:text;-webkit-text-fill-color:transparent;background-clip:text;">Kami</em></h2>
    <p class="section-desc">Datang dan nikmati langsung kelezatan Ayam Eyang di Bandung.</p>

<div class="location-map">
    <iframe 
        src="https://maps.google.com/maps?q=Jl.+Karees+Kulon+No+11%2F33+Kota+Bandung+Jawa+Barat&t=&z=16&ie=UTF8&iwloc=&output=embed"
        width="100%" 
        height="100%" 
        style="border:0;" 
        allowfullscreen="" 
        loading="lazy">
    </iframe>
</div>
        <div class="location-info">
            <h3>Ayam Eyang</h3>
            <div class="location-detail">
                <div class="icon">📍</div>
                <div class="text">
                    <h4>Alamat</h4>
                    <p>Jl. Karees Kulon No. 11/33, Kota Bandung, Jawa Barat</p>
                </div>
            </div>
            <div class="location-detail">
                <div class="icon">🕐</div>
                <div class="text">
                    <h4>Jam Buka</h4>
                    <p>Senin – Jumat, 10.00 – 16.00 WIB</p>
                </div>
            </div>
            <div class="location-detail">
                <div class="icon">📞</div>
                <div class="text">
                    <h4>Telepon</h4>
                    <p><a href="tel:+6287714525452" style="color:#f97316;transition:color .3s;" onmouseover="this.style.color='#fb923c'" onmouseout="this.style.color='#f97316'">+62 877 1452 5452</a></p>
                </div>
            </div>
            <div class="location-detail">
                <div class="icon">📱</div>
                <div class="text">
                    <h4>Instagram</h4>
                    <p><a href="https://instagram.com/ayameyang" target="_blank" rel="noopener" style="color:#f97316;transition:color .3s;" onmouseover="this.style.color='#fb923c'" onmouseout="this.style.color='#f97316'">@ayameyang</a></p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Footer -->
<footer class="footer">
    <p>&copy; 2024 <span class="brand">Ayam Eyang</span> — Lada Menggoda. Est. 2019</p>
</footer>

<!-- Toast -->
<div id="toast" class="toast"></div>

<script>
// ===== HAMBURGER MENU =====
const hamburger = document.getElementById('hamburgerBtn');
const mobileNav = document.getElementById('mobileNav');
let menuOpen = false;

hamburger.addEventListener('click', () => {
    menuOpen = !menuOpen;
    hamburger.classList.toggle('open', menuOpen);
    mobileNav.classList.toggle('show', menuOpen);
    document.body.style.overflow = menuOpen ? 'hidden' : '';
});

function closeMobile() {
    menuOpen = false;
    hamburger.classList.remove('open');
    mobileNav.classList.remove('show');
    document.body.style.overflow = '';
}

// ===== SMOOTH SCROLL =====
document.querySelectorAll('a[href^="#"]').forEach(a => {
    a.addEventListener('click', e => {
        e.preventDefault();
        const target = document.querySelector(a.getAttribute('href'));
        if (target) {
            closeMobile();
            setTimeout(() => {
                target.scrollIntoView({ behavior: 'smooth' });
            }, menuOpen ? 300 : 0);
        }
    });
});

// ===== ACTIVE NAV ON SCROLL =====
const sections = document.querySelectorAll('section[id]');
const navLinks = document.querySelectorAll('.nav-links a');

function updateActiveNav() {
    let current = '';
    sections.forEach(sec => {
        if (window.scrollY >= sec.offsetTop - 200) current = sec.id;
    });
    navLinks.forEach(link => {
        link.classList.remove('active');
        if (link.getAttribute('href') === '#' + current) link.classList.add('active');
    });
    // Mobile nav
    document.querySelectorAll('.mobile-nav a[href^="#"]').forEach(link => {
        link.classList.remove('active');
        if (link.getAttribute('href') === '#' + current) link.classList.add('active');
    });
}
window.addEventListener('scroll', updateActiveNav);
updateActiveNav();

// ===== TOAST =====
function showToast(message, type = 'success') {
    const toast = document.getElementById('toast');
    toast.className = 'toast ' + type;
    toast.innerHTML = (type === 'success' ? '✅ ' : '❌ ') + message;
    toast.classList.add('show');
    setTimeout(() => toast.classList.remove('show'), 4000);
}

// ===== URL PARAMS =====
const params = new URLSearchParams(window.location.search);
if (params.get('registered') === '1') showToast('Registrasi berhasil! Silakan login.', 'success');
if (params.get('loggedout') === '1') showToast('Anda telah keluar.', 'success');
</script>

</body>
</html>