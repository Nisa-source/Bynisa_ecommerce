<?php
// dashboard/profile-settings.php

// 1. Hubungkan ke file konfigurasi utama
require_once '../config/database.php';
require_once '../config/functions.php';

// 2. Proteksi Akses: Harus Login
checkUserLogin();

$base_url = "http://localhost/bynisa-ecommerce/";
$user_id = $_SESSION['user_id'];

// ==========================================================================
// KONTROLLER BACKEND POST: PROSES UPDATE DATA BIODATA & PASSWORD
// ==========================================================================
$error_msg = '';
$success_msg = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_GET['action'] ?? '';

    // PROSES A: UPDATE PROFIL BIODATA DASAR
    if ($action === 'update_bio') {
        $name  = sanitize($_POST['name'] ?? '');
        $email = sanitize($_POST['email'] ?? '');
        $phone = sanitize($_POST['phone'] ?? '');

        if (empty($name) || empty($email) || empty($phone)) {
            $error_msg = "Semua kolom biodata wajib diisi!";
        } else {
            try {
                // Cek apakah email diubah dan bentrok dengan milik orang lain
                $stmt_email = $pdo->prepare("SELECT id FROM users WHERE email = ? AND id != ?");
                $stmt_email->execute([$email, $user_id]);
                
                if ($stmt_email->fetch()) {
                    $error_msg = "Alamat email tersebut sudah digunakan oleh member lain!";
                } else {
                    // Eksekusi update ke tabel users asli Anda
                    $stmt_update = $pdo->prepare("UPDATE users SET name = ?, email = ?, phone = ?, updated_at = NOW() WHERE id = ?");
                    $stmt_update->execute([$name, $email, $phone, $user_id]);

                    // Perbarui data sesi session agar nama di navbar ikut berubah instan
                    $_SESSION['name'] = $name;
                    $_SESSION['email'] = $email;

                    $success_msg = "Biodata profil Anda berhasil diperbarui.";
                }
            } catch (PDOException $e) {
                $error_msg = "Gagal memperbarui database: " . $e->getMessage();
            }
        }
    }

    // PROSES B: UPDATE KATA SANDI SECARA SECURE
    if ($action === 'update_password') {
        $old_pass = $_POST['old_password'] ?? '';
        $new_pass = $_POST['new_password'] ?? '';
        $conf_pass = $_POST['confirm_password'] ?? '';

        if (empty($old_pass) || empty($new_pass) || empty($conf_pass)) {
            $error_msg = "Seluruh kolom verifikasi kata sandi wajib diisi!";
        } elseif ($new_pass !== $conf_pass) {
            $error_msg = "Konfirmasi kata sandi baru tidak cocok!";
        } else {
            try {
                // Ambil password lama di database untuk dicocokkan
                $stmt_pass = $pdo->prepare("SELECT password FROM users WHERE id = ?");
                $stmt_pass->execute([$user_id]);
                $user = $stmt_pass->fetch();

                if ($user && password_verify($old_pass, $user['password'])) {
                    // Enkripsi kata sandi baru menggunakan Bcrypt
                    $hashed_password = password_hash($new_pass, PASSWORD_BCRYPT);

                    $stmt_change = $pdo->prepare("UPDATE users SET password = ?, updated_at = NOW() WHERE id = ?");
                    $stmt_change->execute([$hashed_password, $user_id]);

                    $success_msg = "Kata sandi akun Anda berhasil diperbarui.";
                } else {
                    $error_msg = "Kata sandi lama yang Anda masukkan salah!";
                }
            } catch (PDOException $e) {
                $error_msg = "Gagal memproses kata sandi baru.";
            }
        }
    }
}

// ==========================================================================
// AMBIL DATA TERBARU USER DARI DATABASE UNTUK POPULASI FORM INPUT
// ==========================================================================
try {
    $stmt_user = $pdo->prepare("SELECT * FROM users WHERE id = ?");
    $stmt_user->execute([$user_id]);
    $member = $stmt_user->fetch();
} catch (PDOException $e) {
    die("Koneksi gagal.");
}
?>

<?php include '../includes/header.php'; ?>

<!-- KONTAINER UTAMA PROFILE SETTINGS -->
<div class="width-container" style="padding-top: 140px; min-height: 90vh; margin-bottom: 60px;">
    
    <div class="section-title-container" style="margin-bottom: 35px;">
        <h2 style="font-size: 2.2rem; font-weight: 800; letter-spacing: -0.8px;">Pengaturan Profil Akun ⚙️</h2>
        <p style="color: var(--text-muted); margin-top: 4px;">Lengkapi data nomor kontak dan amankan akun member premium Anda secara berkala.</p>
    </div>

    <!-- TAMPILAN BANNER NOTIFIKASI ERROR / SUKSES INTERNAL -->
    <?php if (!empty($error_msg)): ?>
        <div style="background: rgba(231, 76, 60, 0.08); border-left: 4px solid var(--danger-color); padding: 14px 20px; border-radius: 8px; margin-bottom: 30px; font-weight: 700; color: var(--text-main); font-size: 0.9rem;">
            ⚠️ <?php echo htmlspecialchars($error_msg); ?>
        </div>
    <?php endif; ?>

    <?php if (!empty($success_msg)): ?>
        <div style="background: rgba(46, 204, 113, 0.08); border-left: 4px solid var(--success-color); padding: 14px 20px; border-radius: 8px; margin-bottom: 30px; font-weight: 700; color: var(--text-main); font-size: 0.9rem;">
            ✨ <?php echo htmlspecialchars($success_msg); ?>
        </div>
    <?php endif; ?>

    <!-- Layout Kisi Dua Grid: Sisi Kiri Edit Bio, Sisi Kanan Ganti Password -->
    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(400px, 1fr)); gap: 35px; align-items: flex-start;">
        
        <!-- BLOK KIRI: FORM PERUBAHAN DATA BIODATA -->
        <div style="background: var(--bg-card); border: 1px solid var(--border-color); padding: 35px; border-radius: 16px; box-shadow: var(--shadow-soft);">
            <h3 style="font-size: 1.2rem; font-weight: 800; border-bottom: 1px solid var(--border-color); padding-bottom: 15px; margin-bottom: 25px; color: var(--text-main);">📋 Data Pribadi Member</h3>
            
            <form action="profile-settings.php?action=update_bio" method="POST">
                <div style="margin-bottom: 18px;">
                    <label style="display:block; font-size:0.85rem; font-weight:700; color:var(--text-muted); margin-bottom:6px;">Nama Lengkap</label>
                    <input type="text" name="name" value="<?php echo htmlspecialchars($member['name']); ?>" required style="width: 100%; padding: 12px; border: 1px solid var(--border-color); background: var(--bg-main); color: var(--text-main); border-radius: 8px; font-weight: 600; outline: none;">
                </div>

                <div style="margin-bottom: 18px;">
                    <label style="display:block; font-size:0.85rem; font-weight:700; color:var(--text-muted); margin-bottom:6px;">Alamat Email Aktif</label>
                    <input type="email" name="email" value="<?php echo htmlspecialchars($member['email']); ?>" required style="width: 100%; padding: 12px; border: 1px solid var(--border-color); background: var(--bg-main); color: var(--text-main); border-radius: 8px; font-weight: 600; outline: none;">
                </div>

                <div style="margin-bottom: 25px;">
                    <label style="display:block; font-size:0.85rem; font-weight:700; color:var(--text-muted); margin-bottom:6px;">No. WhatsApp / Telepon</label>
                    <input type="text" name="phone" value="<?php echo htmlspecialchars($member['phone']); ?>" required style="width: 100%; padding: 12px; border: 1px solid var(--border-color); background: var(--bg-main); color: var(--text-main); border-radius: 8px; font-weight: 600; outline: none;">
                </div>

                <button type="submit" style="width: 100%; background: var(--text-main); color: var(--bg-main); border: none; padding: 14px; border-radius: 8px; font-weight: 700; font-size: 0.9rem; cursor: pointer; transition: var(--transition-lux);">
                    Simpan Perubahan Biodata
                </button>
            </form>
        </div>

        <!-- BLOK KANAN: FORM MODUL PEMBARUAN KATA SANDI -->
        <div style="background: var(--bg-card); border: 1px solid var(--border-color); padding: 35px; border-radius: 16px; box-shadow: var(--shadow-soft);">
            <h3 style="font-size: 1.2rem; font-weight: 800; border-bottom: 1px solid var(--border-color); padding-bottom: 15px; margin-bottom: 25px; color: var(--text-main);">🔒 Perbarui Kata Sandi</h3>
            
            <form action="profile-settings.php?action=update_password" method="POST">
                <div style="margin-bottom: 18px;">
                    <label style="display:block; font-size:0.85rem; font-weight:700; color:var(--text-muted); margin-bottom:6px;">Kata Sandi Lama Anda</label>
                    <input type="password" name="old_password" placeholder="••••••••" required style="width: 100%; padding: 12px; border: 1px solid var(--border-color); background: var(--bg-main); color: var(--text-main); border-radius: 8px; font-weight: 600; outline: none;">
                </div>

                <div style="margin-bottom: 18px;">
                    <label style="display:block; font-size:0.85rem; font-weight:700; color:var(--text-muted); margin-bottom:6px;">Kata Sandi Baru</label>
                    <input type="password" name="new_password" placeholder="Minimal 6 karakter unik" required style="width: 100%; padding: 12px; border: 1px solid var(--border-color); background: var(--bg-main); color: var(--text-main); border-radius: 8px; font-weight: 600; outline: none;">
                </div>

                <div style="margin-bottom: 25px;">
                    <label style="display:block; font-size:0.85rem; font-weight:700; color:var(--text-muted); margin-bottom:6px;">Ulangi Kata Sandi Baru</label>
                    <input type="password" name="confirm_password" placeholder="••••••••" required style="width: 100%; padding: 12px; border: 1px solid var(--border-color); background: var(--bg-main); color: var(--text-main); border-radius: 8px; font-weight: 600; outline: none;">
                </div>

                <button type="submit" style="width: 100%; background: transparent; color: var(--text-main); border: 2px solid var(--text-main); padding: 13px; border-radius: 8px; font-weight: 700; font-size: 0.9rem; cursor: pointer; transition: var(--transition-lux);">
                    Kunci Kata Sandi Baru
                </button>
            </form>
        </div>

    </div>
</div>

<?php include '../includes/footer.php'; ?>