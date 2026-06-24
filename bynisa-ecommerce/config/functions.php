<?php
// config/functions.php

// 1. Memulai session secara aman jika belum dimulai
function startSession() {
    if (session_status() == PHP_SESSION_NONE) {
        session_start();
    }
}

// 2. Anti-XSS (Cross-Site Scripting) / Sanitasi Input
function sanitize($data) {
    return htmlspecialchars(trim($data), ENT_QUOTES, 'UTF-8');
}

// 3. Format Angka ke Rupiah (Sangat berguna untuk harga abaya/gamis)
function formatRupiah($angka) {
    return "Rp " . number_format($angka, 0, ',', '.');
}

// 4. Proteksi Rute User (Menendang user jika belum login)
function checkUserLogin() {
    startSession();
    if (!isset($_SESSION['user_id'])) {
        header("Location: ../index.php?msg=silahkan_login");
        exit();
    }
}

// 5. Proteksi Rute Admin (Isolasi ketat halaman admin)
function checkAdminLogin() {
    startSession();
    if (!isset($_SESSION['admin_id'])) {
        header("Location: login.php?msg=akses_ditolak");
        exit();
    }
}

// 6. Generate Token Acak (Untuk simulasi Lupa Password / Token CSRF)
function generateToken($length = 32) {
    return bin2hex(random_bytes($length));
}
?>