<?php
// config/database.php

$host     = "localhost";
$db_name  = "bynisa_db";
$username = "root";
$password = ""; // Kosongkan jika menggunakan XAMPP bawaan
$charset  = "utf8mb4";

$dsn = "mysql:host=$host;dbname=$db_name;charset=$charset";

$options = [
    PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION, // Mengubah error menjadi Exception
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,       // Hasil query otomatis berupa array asosiatif
    PDO::ATTR_EMULATE_PREPARES   => false,                  // Memakai prepared statements murni bawaan MySQL
];

try {
    $pdo = new PDO($dsn, $username, $password, $options);
} catch (PDOException $e) {
    // Jika koneksi gagal, hentikan aplikasi dan tampilkan pesan (bisa disesuaikan saat production)
    die("Koneksi database gagal: " . $e->getMessage());
}
?>