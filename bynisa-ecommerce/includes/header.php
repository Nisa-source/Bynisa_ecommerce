<?php
// includes/header.php
require_once __DIR__ . '/../config/functions.php';
startSession();

$base_url = "http://localhost/bynisa-ecommerce/"; 

// DETEKTOR HALAMAN OTOMATIS: Memeriksa apakah user berada di halaman beranda atau sub-halaman
$current_page = basename($_SERVER['SCRIPT_NAME']);
$is_homepage = ($current_page == 'index.php');
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ByNisa - Premium Modest Fashion</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    
    <link rel="stylesheet" href="<?php echo $base_url; ?>assets/css/variables.css">
    <link rel="stylesheet" href="<?php echo $base_url; ?>assets/css/style.css">
</head>
<body>

<!-- KUNCI BARU: Jika bukan homepage, otomatis berikan class 'scrolled' agar langsung berwarna solid -->
<header id="main-header" class="<?php echo $is_homepage ? 'navbar-transparent' : 'scrolled'; ?>">
    <div class="header-container width-container">
        
        <!-- BRAND LOGO -->
        <a href="<?php echo $base_url; echo isset($_SESSION['user_id']) ? 'dashboard/index.php' : 'index.php'; ?>" class="logo-brand">
            <img src="<?php echo $base_url; ?>assets/images/logo.png" alt="ByNisa Logo" class="logo-img">
            <span class="logo-text">ByNisa</span>
        </a>

        <!-- NAVIGASI UTAMA -->
        <nav class="nav-links">
            <?php if(isset($_SESSION['user_id'])): ?>
                <a href="<?php echo $base_url; ?>dashboard/index.php" class="<?php echo ($current_page == 'index.php') ? 'active' : ''; ?>">Beranda</a>
                <a href="<?php echo $base_url; ?>dashboard/catalog.php" class="<?php echo ($current_page == 'catalog.php' || $current_page == 'detail.php') ? 'active' : ''; ?>">Katalog</a>
                <a href="<?php echo $base_url; ?>dashboard/cart.php" class="<?php echo ($current_page == 'cart.php') ? 'active' : ''; ?>">Keranjang</a>
                <a href="<?php echo $base_url; ?>dashboard/tracking.php" class="<?php echo ($current_page == 'tracking.php') ? 'active' : ''; ?>">Pesanan Saya</a>
                <a href="<?php echo $base_url; ?>dashboard/support-ticket.php" class="<?php echo ($current_page == 'support-ticket.php') ? 'active' : ''; ?>">Bantuan</a>
                <a href="<?php echo $base_url; ?>dashboard/feedback.php" class="<?php echo ($current_page == 'feedback.php') ? 'active' : ''; ?>">Tentang Kami</a>
            <?php else: ?>
                <a href="<?php echo $base_url; ?>index.php" class="active">Beranda</a>
                <a href="#katalog-rekomendasi">Katalog</a>
                <a href="#about-section">Tentang Kami</a>
            <?php endif; ?>
        </nav>

        <!-- MENU AKSI SEBELAH KANAN -->
        <div class="header-actions" style="position: relative;">
            <button id="theme-toggle" class="btn-theme-toggle">🌙 Dark Mode</button>
            
            <?php if(isset($_SESSION['user_id'])): ?>
                <div class="profile-dropdown-container">
                    <button onclick="toggleProfileDropdown()" class="btn-profile-trigger">
                        🧕 <?php echo htmlspecialchars($_SESSION['name']); ?> ▾
                    </button>
                    <div id="profileMenu" class="profile-dropdown-menu">
                        <div class="dropdown-user-header">
                            <strong><?php echo htmlspecialchars($_SESSION['name']); ?></strong>
                            <span>Premium Member ✨</span>
                        </div>
                        <a href="<?php echo $base_url; ?>dashboard/creator-hub.php">📱 Dashboard Affiliate</a>
                        <a href="<?php echo $base_url; ?>dashboard/profile-settings.php">⚙️ Pengaturan Profil</a>
                        <hr style="border: none; border-top: 1px solid var(--border-color); margin: 5px 0;">
                        <a href="<?php echo $base_url; ?>logout.php" style="color: var(--danger-color);">🚪 Keluar Akun</a>
                    </div>
                </div>
            <?php else: ?>
                <button onclick="openAuthModal()" class="btn-login-trigger">Masuk / Daftar</button>
            <?php endif; ?>
        </div>

    </div>
</header>