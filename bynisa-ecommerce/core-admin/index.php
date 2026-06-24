<?php
// core-admin/index.php
require_once '../config/database.php';
require_once '../config/functions.php';

if (session_status() == PHP_SESSION_NONE) { session_start(); }
if (!isset($_SESSION['admin_id'])) { header("Location: login.php"); exit(); }

$base_url = "http://localhost/bynisa-ecommerce/";

try {
    $income = $pdo->query("SELECT SUM(total_amount) as total FROM orders WHERE payment_status = 'Success'")->fetch()['total'] ?? 0;
    $total_users = $pdo->query("SELECT COUNT(id) as total FROM users")->fetch()['total'] ?? 0;
    $active_orders = $pdo->query("SELECT COUNT(id) as total FROM orders WHERE shipping_status = 'Pending'")->fetch()['total'] ?? 0;
    $open_tickets = $pdo->query("SELECT COUNT(id) as total FROM tickets WHERE status = 'Open'")->fetch()['total'] ?? 0;
    $recent_users = $pdo->query("SELECT name, email, phone, created_at FROM users ORDER BY id DESC LIMIT 5")->fetchAll();
} catch (PDOException $e) {
    die("Gagal memuat data dashboard.");
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Admin - ByNisa</title>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="../assets/css/variables.css">
    <style>
        body { font-family: 'Plus Jakarta Sans', sans-serif; background: #fafafa; margin: 0; padding-left: 260px; }
        
        /* 🛠️ UPGRADE FIX: Mengunci tata letak 4 kartu dalam 1 baris horizontal penuh (Menghapus Cacat Berkas 1_2.jpg) */
        .grid-stats { 
            display: grid; 
            grid-template-columns: repeat(4, 1fr); 
            gap: 20px; 
            margin-bottom: 40px; 
        }
        
        .card-stat { background: white; border: 1px solid var(--border-color); padding: 22px 20px; border-radius: 16px; box-shadow: var(--shadow-soft); text-decoration: none; color: inherit; display: block; transition: 0.3s cubic-bezier(0.16, 1, 0.3, 1); }
        .card-stat:hover { transform: translateY(-4px); box-shadow: var(--shadow-lux); border-color: var(--text-main); }
        
        /* Responsivitas: Jika layar monitor diuji dalam kondisi dikecilkan oleh dosen */
        @media (max-width: 1200px) { .grid-stats { grid-template-columns: repeat(2, 1fr); } }
        @media (max-width: 640px) { .grid-stats { grid-template-columns: 1fr; } }
    </style>
</head>
<body>

<?php include '../includes/admin-sidebar.php'; ?>

<div style="padding: 50px 60px;">
    <div style="margin-bottom: 40px;">
        <h1 style="font-size: 2.4rem; font-weight: 800; letter-spacing: -1px; margin: 0; color: #111;">Dashboard Admin Console 📊</h1>
        <p style="color: var(--text-muted); margin-top: 6px; font-size: 1rem;">Klik pada salah satu panel widget interaktif untuk menavigasi kelola database terkait.</p>
    </div>

    <!-- METRIK KARTU INTERAKTIF - SEKARANG SEJAJAR 1 BARIS SEMPURNA -->
    <div class="grid-stats">
        <a href="orders.php" class="card-stat">
            <div style="color: var(--text-muted); font-size: 0.75rem; font-weight: 800; margin-bottom: 12px; letter-spacing: 0.5px;">OMZET KEUANGAN LUNAS</div>
            <div style="font-size: 1.6rem; font-weight: 800; color: var(--success-color);"><?php echo formatRupiah($income); ?></div>
            <small style="color: var(--text-muted); display:block; margin-top:10px; font-weight:700;">Lihat pembukuan resmi →</small>
        </a>
        
        <a href="#customer-table" class="card-stat">
            <div style="color: var(--text-muted); font-size: 0.75rem; font-weight: 800; margin-bottom: 12px; letter-spacing: 0.5px;">MEMBER ACCOUNT BASE</div>
            <div style="font-size: 1.6rem; font-weight: 800; color: #111;"><?php echo $total_users; ?> <span style="font-size:0.9rem; color:var(--text-muted); font-weight:600;">Akun</span></div>
            <div style="color: var(--text-muted); margin-top:10px; font-weight:700; font-size:0.8rem;">Scroll ke daftar user ↓</div>
        </a>
        
        <a href="orders.php" class="card-stat">
            <div style="color: var(--text-muted); font-size: 0.75rem; font-weight: 800; margin-bottom: 12px; letter-spacing: 0.5px;">PESANAN BARU PENDING</div>
            <div style="font-size: 1.6rem; font-weight: 800; color: #e67e22;"><?php echo $active_orders; ?> <span style="font-size:0.9rem; color:var(--text-muted); font-weight:600;">Invoice</span></div>
            <small style="color: #e67e22; display:block; margin-top:10px; font-weight:700;">Input nomor resi paket →</small>
        </a>
        
        <a href="support.php" class="card-stat">
            <div style="color: var(--text-muted); font-size: 0.75rem; font-weight: 800; margin-bottom: 12px; letter-spacing: 0.5px;">ADUAN KOMPLAIN TIKET</div>
            <div style="font-size: 1.6rem; font-weight: 800; color: var(--danger-color);"><?php echo $open_tickets; ?> <span style="font-size:0.9rem; color:var(--text-muted); font-weight:600;">Kasus</span></div>
            <small style="color: var(--danger-color); display:block; margin-top:10px; font-weight:700;">Balas keluhan chat CS →</small>
        </a>
    </div>

    <!-- DETAIL KELOLA VIEW USER LENGKAP -->
    <div style="background: white; border: 1px solid var(--border-color); border-radius: 16px; padding: 35px; box-shadow: var(--shadow-soft);" id="customer-table">
        <h3 style="margin: 0 0 25px 0; font-size: 1.2rem; font-weight: 800; border-bottom: 1px solid var(--border-color); padding-bottom: 15px; color: #111;">👥 Registrasi Member Baru Terakhir</h3>
        <table style="width: 100%; border-collapse: collapse; text-align: left; font-size: 0.9rem;">
            <thead>
                <tr style="border-bottom: 2px solid var(--border-color); color: var(--text-muted); font-weight:700;">
                    <th style="padding: 14px 12px;">Nama Lengkap</th>
                    <th style="padding: 14px 12px;">Email Akun</th>
                    <th style="padding: 14px 12px;">Nomor WhatsApp</th>
                    <th style="padding: 14px 12px; text-align: right;">Tanggal Bergabung</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach($recent_users as $ru): ?>
                    <tr style="border-bottom: 1px solid var(--border-color); font-weight: 600; color: #333;">
                        <td style="padding: 16px 12px;"><?php echo htmlspecialchars($ru['name']); ?></td>
                        <td style="padding: 16px 12px;"><?php echo htmlspecialchars($ru['email']); ?></td>
                        <td style="padding: 16px 12px;"><?php echo htmlspecialchars($ru['phone']); ?></td>
                        <td style="padding: 16px 12px; text-align: right; color: var(--text-muted);"><?php echo date('d M Y, H:i', strtotime($ru['created_at'])); ?></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

</body>
</html>