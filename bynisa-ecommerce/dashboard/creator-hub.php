<?php
// dashboard/creator-hub.php

// 1. Hubungkan ke fondasi utama database dan fungsi bantuan
require_once '../config/database.php';
require_once '../config/functions.php';

// 2. Proteksi Akses Sesi Login Akun
checkUserLogin();

$base_url = "http://localhost/bynisa-ecommerce/";
$user_id = $_SESSION['user_id'];

$error_msg = '';
$success_msg = '';

// ==========================================================================
// KONTROLLER BACKEND POST: PROSES KLAIM LINK VIDEO TIKTOK BARU
// ==========================================================================
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $tiktok_url = sanitize($_POST['tiktok_video_url'] ?? '');

    if (empty($tiktok_url)) {
        $error_msg = "Kolom URL video TikTok wajib diisi!";
    } elseif (!filter_var($tiktok_url, FILTER_VALIDATE_URL) || !strpos($tiktok_url, 'tiktok.com')) {
        // Validasi format: Memastikan string yang diinput benar-benar link URL TikTok
        $error_msg = "Format link tidak valid! Pastikan Anda memasukkan URL video TikTok yang benar.";
    } else {
        try {
            // Berikan reward koin simulasi (misal: 5000 koin per video ulasan abaya yang diajukan)
            $reward_coins = 5000;
            $initial_status = 'Pending';

            // Masukkan data klaim baru ke tabel affiliate_claims sesuai skema database Anda
            $stmt_claim = $pdo->prepare("INSERT INTO affiliate_claims (user_id, tiktok_video_url, reward_coins_earned, status, created_at) VALUES (?, ?, ?, ?, NOW())");
            $stmt_claim->execute([$user_id, $tiktok_url, $reward_coins, $initial_status]);

            $success_msg = "Link video TikTok Anda berhasil diajukan! Menunggu proses pengecekan dan persetujuan oleh tim admin.";
        } catch (PDOException $e) {
            $error_msg = "Gagal memproses pengajuan ke sistem database.";
        }
    }
}

// ==========================================================================
// AMBIL DATA REAL-TIME USER & HISTORI KLAIM DARI DATABASE MYSQL
// ==========================================================================
try {
    // A. Ambil total koin loyalitas dan kode afiliasi user saat ini
    $stmt_user = $pdo->prepare("SELECT affiliate_code, coins_reward FROM users WHERE id = ?");
    $stmt_user->execute([$user_id]);
    $user_info = $stmt_user->fetch();

    // B. Ambil riwayat pengajuan video TikTok milik user ini (Urutan terbaru di atas)
    $stmt_history = $pdo->prepare("SELECT * FROM affiliate_claims WHERE user_id = ? ORDER BY id DESC");
    $stmt_history->execute([$user_id]);
    $claims_history = $stmt_history->fetchAll();
} catch (PDOException $e) {
    die("Sistem database gagal memuat informasi.");
}
?>

<?php 
// Panggil komponen Navigasi Atas Premium (Otomatis langsung solid karena class pendeteksi)
include '../includes/header.php'; 
?>

<div class="width-container" style="padding-top: 140px; min-height: 90vh; margin-bottom: 60px;">
    
    <div class="section-title-container" style="margin-bottom: 35px;">
        <h2 style="font-size: 2.2rem; font-weight: 800; letter-spacing: -0.8px;">TikTok Creator Hub & Affiliate Event 📱</h2>
        <p style="color: var(--text-muted); margin-top: 4px;">Bagikan pesona ulasan busana ByNisa Anda ke TikTok, kumpulkan koin loyalitas, dan tukarkan dengan potongan diskon belanja belanja.</p>
    </div>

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

    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(320px, 1fr)); gap: 25px; margin-bottom: 40px;">
        
        <div style="background: var(--bg-card); border: 1px solid var(--border-color); padding: 30px; border-radius: 16px; box-shadow: var(--shadow-soft);">
            <div style="display: flex; justify-content: space-between; align-items: center; color: var(--text-muted); font-size: 0.85rem; font-weight: 700; margin-bottom: 15px;">
                <span>SALDO KOIN AKTIF ANDA</span>
                <span style="font-size: 1.3rem;">🪙</span>
            </div>
            <div style="font-size: 2.2rem; font-weight: 800; color: var(--text-main); letter-spacing: -1px;">
                <?php echo number_format($user_info['coins_reward'] ?? 0, 0, ',', '.'); ?>
                <span style="font-size: 1rem; color: var(--text-muted); font-weight: 500; letter-spacing: 0;">Koin</span>
            </div>
            <small style="color: var(--text-muted); display: block; margin-top: 8px;">*1 Koin bernilai Rp 1 potongan harga saat checkout belanja.</small>
        </div>

        <div style="background: var(--bg-card); border: 1px solid var(--border-color); padding: 30px; border-radius: 16px; box-shadow: var(--shadow-soft); display: flex; flex-direction: column; justify-content: space-between;">
            <div style="color: var(--text-muted); font-size: 0.85rem; font-weight: 700; margin-bottom: 10px;">
                KODE REFERRAL REFERAL SAYA 📱
            </div>
            <div style="display: flex; gap: 10px;">
                <input type="text" value="<?php echo htmlspecialchars($user_info['affiliate_code'] ?? 'NISA-MEM123'); ?>" id="affCodeInput" readonly style="flex: 1; padding: 12px; border: 1px solid var(--border-color); background: var(--bg-main); color: var(--text-main); border-radius: 8px; font-weight: 800; font-family: monospace; font-size: 1.1rem; outline: none; text-align: center;">
                <button onclick="copyAffiliateCode()" style="background: var(--text-main); color: var(--bg-main); border: none; padding: 0 20px; border-radius: 8px; font-weight: 700; font-size: 0.85rem; cursor: pointer;">Salin</button>
            </div>
            <small style="color: var(--text-muted); display: block; margin-top: 8px;">Sematkan kode unik di atas pada ulasan video kreatif Anda.</small>
        </div>

    </div>

    <div style="display: grid; grid-template-columns: 1fr 1.8fr; gap: 35px; align-items: flex-start;">
        
        <div style="background: var(--bg-card); border: 1px solid var(--border-color); padding: 30px; border-radius: 16px; box-shadow: var(--shadow-soft);">
            <h3 style="font-size: 1.1rem; font-weight: 800; border-bottom: 1px solid var(--border-color); padding-bottom: 15px; margin-bottom: 20px; color: var(--text-main);">🔗 Ajukan Video Baru</h3>
            
            <form action="creator-hub.php" method="POST">
                <div style="margin-bottom: 20px;">
                    <label style="display:block; font-size:0.85rem; font-weight:700; color:var(--text-muted); margin-bottom:6px;">URL Link Video TikTok</label>
                    <input type="url" name="tiktok_video_url" required placeholder="https://www.tiktok.com/@username/video/..." style="width: 100%; padding: 12px; border: 1px solid var(--border-color); background: var(--bg-main); color: var(--text-main); border-radius: 8px; font-weight: 600; outline: none; font-size: 0.9rem;">
                    <small style="color: var(--text-muted); display:block; margin-top:6px; line-height: 1.4;">*Pastikan video akun Anda diatur publik agar tim kurator admin dapat memvalidasi video ulasan pakaian Anda.</small>
                </div>

                <button type="submit" style="width: 100%; background: var(--text-main); color: var(--bg-main); border: none; padding: 14px; border-radius: 8px; font-weight: 700; font-size: 0.9rem; cursor: pointer; transition: var(--transition-lux);">
                    Ajukan Klaim Hadiah 🚀
                </button>
            </form>
        </div>

        <div style="background: var(--bg-card); border: 1px solid var(--border-color); padding: 30px; border-radius: 16px; box-shadow: var(--shadow-soft); overflow: hidden;">
            <h3 style="font-size: 1.1rem; font-weight: 800; border-bottom: 1px solid var(--border-color); padding-bottom: 15px; margin-bottom: 20px; color: var(--text-main);">📋 Log Status Pengajuan Video</h3>
            
            <?php if (empty($claims_history)): ?>
                <div style="text-align: center; padding: 40px 0; color: var(--text-muted);">
                    <span style="font-size: 2.5rem;">📱</span>
                    <h4 style="margin-top: 10px; font-weight: 700; color: var(--text-main);">Belum Ada Video Pengajuan</h4>
                    <p style="font-size: 0.85rem; margin-top: 2px;">Silahkan buat video kreasi abaya terbaik Anda dan ajukan link-nya di panel sebelah kiri.</p>
                </div>
            <?php else: ?>
                <div style="overflow-x: auto;">
                    <table style="width: 100%; border-collapse: collapse; text-align: left; font-size: 0.9rem;">
                        <thead>
                            <tr style="border-bottom: 2px solid var(--border-color); color: var(--text-muted); font-weight: 700;">
                                <th style="padding: 12px 10px;">Link Video TikTok</th>
                                <th style="padding: 12px 10px; text-align: center;">Estimasi Hadiah</th>
                                <th style="padding: 12px 10px; text-align: right;">Status Peninjauan</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($claims_history as $claim): ?>
                                <tr style="border-bottom: 1px solid var(--border-color); color: var(--text-main); font-weight: 600;">
                                    <td style="padding: 14px 10px; max-width: 240px; white-space: nowrap; overflow: hidden; text-overflow: ellipsis;">
                                        <a href="<?php echo htmlspecialchars($claim['tiktok_video_url']); ?>" target="_blank" style="color: var(--text-main); text-decoration: underline;" title="Klik untuk uji buka link video">
                                            <?php echo htmlspecialchars($claim['tiktok_video_url']); ?>
                                        </a>
                                    </td>
                                    <td style="padding: 14px 10px; text-align: center; color: var(--success-color);">
                                        +<?php echo number_format($claim['reward_coins_earned'], 0, ',', '.'); ?> Poin
                                    </td>
                                    <td style="padding: 14px 10px; text-align: right;">
                                        <?php 
                                        $status = $claim['status'];
                                        $badge_color = '#e67e22'; // Orange untuk Pending
                                        if ($status === 'Approved') $badge_color = 'var(--success-color)'; // Hijau
                                        elseif ($status === 'Rejected') $badge_color = 'var(--danger-color)'; // Merah
                                        ?>
                                        <span style="font-size: 0.75rem; font-weight: 700; color: white; background: <?php echo $badge_color; ?>; padding: 4px 10px; border-radius: 4px; display: inline-block;">
                                            <?php echo $status; ?>
                                        </span>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            <?php endif; ?>
        </div>

    </div>

</div>

<script>
function copyAffiliateCode() {
    const copyText = document.getElementById("affCodeInput");
    copyText.select();
    copyText.setSelectionRange(0, 99999); // Proteksi perangkat mobile
    navigator.clipboard.writeText(copyText.value);
    
    alert("✨ Sukses! Kode Afiliasi Kreator Anda berhasil disalin: " + copyText.value);
}
</script>

<?php include '../includes/footer.php'; ?>