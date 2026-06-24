<?php
// process/auth.php

// 1. Menghubungkan ke file konfigurasi yang benar sesuai folder config milikmu
require_once '../config/database.php';
require_once '../config/functions.php';

// 2. Memulai session menggunakan fungsi bawaan dari config/functions.php
startSession();

// Tangkap rute aksi form (login atau register)
$action = isset($_GET['action']) ? $_GET['action'] : '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    
    // ==========================================================================
    // A. ENGINE DAFTAR MEMBER BARU (REGISTER) - VERSI PDO RESMI
    // ==========================================================================
    if ($action === 'register') {
        // Menggunakan fungsi sanitize() asli dari config/functions.php milikmu
        $name     = sanitize($_POST['name'] ?? '');
        $email    = sanitize($_POST['email'] ?? '');
        $phone    = sanitize($_POST['phone'] ?? '');
        $password = $_POST['password'] ?? ''; // Tidak disanitasi agar tidak merusak karakter unik password

        // Validasi internal: pastikan data input tidak ada yang kosong
        if (empty($name) || empty($email) || empty($phone) || empty(password)) {
            header("Location: ../index.php?status=error&msg=Semua kolom pendaftaran wajib diisi!");
            exit();
        }

        try {
            // Cek duplikasi email menggunakan Prepared Statement PDO (Sangat Aman dari SQL Injection)
            $stmt_check = $pdo->prepare("SELECT id FROM users WHERE email = ?");
            $stmt_check->execute([$email]);
            
            if ($stmt_check->fetch()) {
                header("Location: ../index.php?status=error&msg=Alamat email tersebut sudah terdaftar di sistem!");
                exit();
            }

            // Mengamankan password menggunakan enkripsi Bcrypt hash standard
            $hashed_password = password_hash($password, PASSWORD_BCRYPT);

            // Otomatisasi pembuatan kode afiliasi unik untuk fitur Creator Hub TikTok
            $clean_name = strtoupper(preg_replace("/[^A-Za-z0-9]/", "", $name));
            $prefix = (strlen($clean_name) >= 3) ? substr($clean_name, 0, 3) : "MEM";
            $affiliate_code = "NISA-" . $prefix . rand(100, 999);

            // Proses memasukkan data ke dalam tabel users menggunakan driver PDO ($pdo)
            $query_insert = "INSERT INTO users (name, email, password, phone, affiliate_code, coins_reward) 
                             VALUES (?, ?, ?, ?, ?, 0)";
            $stmt_insert = $pdo->prepare($query_insert);
            $stmt_insert->execute([$name, $email, $hashed_password, $phone, $affiliate_code]);

            // Jika sukses, lempar kembali ke landing page dengan parameter notifikasi hijau
            header("Location: ../index.php?status=success&msg=Pendaftaran akun berhasil! Silahkan masuk menggunakan tab Masuk Akun.");
            exit();

        } catch (PDOException $e) {
            // Jika ada masalah kueri database SQL, tangkap pesan galatnya
            header("Location: ../index.php?status=error&msg=Gagal menyimpan data ke database: " . urlencode($e->getMessage()));
            exit();
        }
    }

    // ==========================================================================
    // B. ENGINE MASUK MEMBER (LOGIN) - VERSI PDO RESMI
    // ==========================================================================
    if ($action === 'login') {
        $email    = sanitize($_POST['email'] ?? '');
        $password = $_POST['password'] ?? '';

        if (empty($email) || empty($password)) {
            header("Location: ../index.php?status=error&msg=Email dan kata sandi wajib diisi!");
            exit();
        }

        try {
            // Mencari baris data user berdasarkan email menggunakan prepared statement PDO
            $stmt_user = $pdo->prepare("SELECT * FROM users WHERE email = ?");
            $stmt_user->execute([$email]);
            $user = $stmt_user->fetch();

            // Verifikasi kecocokan password menggunakan fungsi bawaan password_verify
            if ($user && password_verify($password, $user['password'])) {
                
                // Set penanda identitas data user ke dalam Session server browser
                $_SESSION['user_id']   = $user['id'];
                $_SESSION['name']      = $user['name'];
                $_SESSION['email']     = $user['email'];
                $_SESSION['affiliate'] = $user['affiliate_code'];

                // Alihkan paksa rute masuk ke dalam folder halaman utama area dashboard customer
                header("Location: ../dashboard/index.php");
                exit();
            } else {
                header("Location: ../index.php?status=error&msg=Alamat email atau kata sandi yang Anda masukkan salah!");
                exit();
            }

        } catch (PDOException $e) {
            header("Location: ../index.php?status=error&msg=Gagal memproses login sistem: " . urlencode($e->getMessage()));
            exit();
        }
    }

} else {
    // Tindakan pengamanan jika ada yang mencoba mengakses URL file langsung tanpa form POST
    header("Location: ../index.php");
    exit();
}