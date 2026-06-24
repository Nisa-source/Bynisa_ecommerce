<?php
// core-admin/support.php
require_once '../config/database.php';
require_once '../config/functions.php';

if (session_status() == PHP_SESSION_NONE) { session_start(); }
if (!isset($_SESSION['admin_id'])) { header("Location: login.php"); exit(); }

$success_msg = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_GET['action'])) {
    $action = $_GET['action'];

    // MODERASI A: PERSETUJUAN KLAIM EVENT KOIN TIKTOK (SINKRON USER REWARD)
    if ($action === 'claim') {
        $cid = (int)$_POST['claim_id'];
        $status = sanitize($_POST['status']);
        
        try {
            $pdo->beginTransaction();
            $stmt = $pdo->prepare("SELECT * FROM affiliate_claims WHERE id = ? AND status = 'Pending'");
            $stmt->execute([$cid]);
            $claim = $stmt->fetch();

            if ($claim) {
                $pdo->prepare("UPDATE affiliate_claims SET status = ? WHERE id = ?")->execute([$status, $cid]);
                if ($status === 'Approved') {
                    $pdo->prepare("UPDATE users SET coins_reward = coins_reward + ? WHERE id = ?")->execute([$claim['reward_coins_earned'], $claim['user_id']]);
                }
                $pdo->commit();
                $success_msg = "Keputusan klaim koin berhasil dikunci!";
            }
        } catch (PDOException $e) { $pdo->rollBack(); }
    }

    // MODERASI B: BALAS PESAN CHAT TIKET KELUHAN PELANGGAN
    if ($action === 'ticket') {
        $tid = (int)$_POST['ticket_id'];
        $msg = sanitize($_POST['message'] ?? '');
        try {
            $pdo->prepare("INSERT INTO ticket_messages (ticket_id, sender_type, message, created_at) VALUES (?, 'Admin', ?, NOW())")->execute([$tid, $msg]);
            if (isset($_POST['close_case'])) {
                $pdo->prepare("UPDATE tickets SET status = 'Closed' WHERE id = ?")->execute([$tid]);
            }
            $success_msg = "Balasan pesan resolusi CS terkirim!";
        } catch (PDOException $e) {}
    }

    // MODERASI C: BALAS JAWABAN KOTAK SARAN WEBSITE
    if ($action === 'feedback') {
        $fid = (int)$_POST['feedback_id'];
        $reply = sanitize($_POST['admin_reply'] ?? '');
        try {
            $pdo->prepare("UPDATE feedbacks SET admin_reply = ?, replied_at = NOW() WHERE id = ?")->execute([$reply, $fid]);
            $success_msg = "Balasan kritik saran berhasil ditayangkan lunas!";
        } catch (PDOException $e) {}
    }
}

// AMBIL SEMUA ANTREAN DATA MASUK DARI DATABASE MYSQL
$claims = $pdo->query("SELECT ac.*, u.name as user_name FROM affiliate_claims ac JOIN users u ON ac.user_id = u.id WHERE ac.status = 'Pending'")->fetchAll();
$tickets = $pdo->query("SELECT t.*, u.name as user_name FROM tickets t JOIN users u ON t.user_id = u.id WHERE t.status = 'Open'")->fetchAll();
$feedbacks = $pdo->query("SELECT f.*, u.name as user_name FROM feedbacks f JOIN users u ON f.user_id = u.id WHERE f.admin_reply IS NULL")->fetchAll();
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Support Resolution - ByNisa Admin</title>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="../assets/css/variables.css">
    <style>
        body { font-family: 'Plus Jakarta Sans', sans-serif; background: #fafafa; margin: 0; padding-left: 260px; }
        .box-panel { background: white; border: 1px solid var(--border-color); padding: 25px; border-radius: 12px; margin-bottom: 30px; box-shadow: var(--shadow-soft); }
        textarea, input { padding: 10px; border: 1px solid var(--border-color); border-radius: 6px; background: #fafafa; color: var(--text-main); font-weight: 600; font-family: inherit; outline: none; }
    </style>
</head>
<body>

<?php include '../includes/admin-sidebar.php'; ?>

<div style="padding: 50px 60px;">
    <div style="margin-bottom: 35px;">
        <h1 style="font-size: 2.2rem; font-weight: 800; letter-spacing: -1px; margin: 0;">🎧 Pusat Resolusi Keluhan Pelanggan</h1>
        <p style="color: var(--text-muted); margin-top: 5px;">Moderasi persetujuan koin afiliasi TikTok, balas tiket CS, dan verifikasi kritik saran sistem.</p>
    </div>

    <?php if(!empty($success_msg)): ?>
        <div style="background:rgba(46,204,113,0.08); border-left:4px solid var(--success-color); padding:15px; border-radius:8px; margin-bottom:25px; font-weight:700; color:var(--text-main);"><?php echo $success_msg; ?></div>
    <?php endif; ?>

    <!-- MODUL MODERASI 1: PENILAIAN VIDEO AFFILIATE EVENT -->
    <div class="box-panel">
        <h3 style="margin:0 0 15px 0; font-size:1.1rem; font-weight:800;">📱 Antrean Pencairan Koin Klaim Video TikTok</h3>
        <?php if(empty($claims)): ?><p style="color:var(--text-muted); font-size:0.85rem; font-style:italic;">Antrean kosong bersih.</p><?php else: ?>
            <table style="width:100%; font-size:0.85rem; text-align:left;">
                <tr style="color:var(--text-muted); border-bottom:1px solid var(--border-color);"><th style="padding:10px;">Kreator Member</th><th style="padding:10px;">URL Tautan Video</th><th style="padding:10px; text-align:right;">Opsi Keputusan</th></tr>
                <?php foreach($claims as $c): ?>
                    <tr style="border-bottom:1px solid var(--border-color); font-weight:600;">
                        <td style="padding:12px;"><?php echo htmlspecialchars($c['user_name']); ?></td>
                        <td style="padding:12px;"><a href="<?php echo htmlspecialchars($c['tiktok_video_url']); ?>" target="_blank" style="color:var(--text-main);"><?php echo htmlspecialchars($c['tiktok_video_url']); ?></a></td>
                        <td style="padding:12px; text-align:right;">
                            <form action="support.php?action=claim" method="POST" style="display:inline;">
                                <input type="hidden" name="claim_id" value="<?php echo $c['id']; ?>">
                                <button type="submit" name="status" value="Approved" style="background:var(--success-color); color:white; border:none; padding:6px 12px; border-radius:4px; font-weight:700; cursor:pointer; font-size:0.75rem; margin-right:5px;">✓ Setuju</button>
                                <button type="submit" name="status" value="Rejected" style="background:var(--danger-color); color:white; border:none; padding:6px 12px; border-radius:4px; font-weight:700; cursor:pointer; font-size:0.75rem;">✕ Tolak</button>
                            </form>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </table>
        <?php endif; ?>
    </div>

    <!-- MODUL MODERASI 2: DISKUSI BALAS TIKET CS CHAT -->
    <div class="box-panel">
        <h3 style="margin:0 0 15px 0; font-size:1.1rem; font-weight:800;">💬 Tiket Keluhan CS Aktif (Open)</h3>
        <?php if(empty($tickets)): ?><p style="color:var(--text-muted); font-size:0.85rem; font-style:italic;">Seluruh keluhan pelanggan nihil teratasi.</p><?php else: ?>
            <?php foreach($tickets as $t): ?>
                <div style="background:var(--bg-main); padding:15px; border-radius:8px; border:1px solid var(--border-color); margin-bottom:15px; font-size:0.85rem;">
                    <div style="font-weight:700; margin-bottom:8px;">[<?php echo $t['category']; ?>] Konsumen: <?php echo htmlspecialchars($t['user_name']); ?></div>
                    <p style="margin:0 0 12px 0; color:var(--text-muted); font-style:italic;">Subjek Aduan: "<?php echo htmlspecialchars($t['subject']); ?>"</p>
                    <form action="support.php?action=ticket" method="POST" style="display:flex; flex-direction:column; gap:8px;">
                        <input type="hidden" name="ticket_id" value="<?php echo $t['id']; ?>">
                        <textarea name="message" required placeholder="Tulis tanggapan solusi resmi CS di sini..." style="height:50px; padding:10px; font-family:inherit; font-size:0.8rem; resize:none;"></textarea>
                        <div>
                            <label style="font-weight:700; font-size:0.8rem; margin-right:15px; cursor:pointer;"><input type="checkbox" name="close_case" value="1"> Sekaligus Kunci & Tutup Kasus Komplain Ini</label>
                            <button type="submit" style="background:var(--text-main); color:var(--bg-main); border:none; padding:6px 14px; font-weight:700; border-radius:4px; cursor:pointer; font-size:0.75rem;">Balas Chat</button>
                        </div>
                    </form>
                </div>
            <?php endforeach; ?>
        <?php endif; ?>
    </div>

    <!-- MODUL MODERASI 3: BALAS KRITIK SARAN -->
    <div class="box-panel">
        <h3 style="margin:0 0 15px 0; font-size:1.1rem; font-weight:800;">⚙️ Kritik & Kotak Masukan Platform</h3>
        <?php if(empty($feedbacks)): ?><p style="color:var(--text-muted); font-size:0.85rem; font-style:italic;">Semua aspirasi pengguna lunas ditinjau.</p><?php else: ?>
            <?php foreach($feedbacks as $f): ?>
                <div style="background:var(--bg-main); padding:15px; border-radius:8px; border:1px solid var(--border-color); margin-bottom:15px; font-size:0.85rem;">
                    <div style="color:var(--text-muted); margin-bottom:4px;">Saran dari: <strong><?php echo htmlspecialchars($f['user_name']); ?></strong></div>
                    <p style="margin:0 0 12px 0; font-weight:600;">"<?php echo htmlspecialchars($f['message']); ?>"</p>
                    <form action="support.php?action=feedback" method="POST" style="display:flex; gap:10px;">
                        <input type="hidden" name="feedback_id" value="<?php echo $f['id']; ?>">
                        <input type="text" name="admin_reply" required placeholder="Tulis balasan apresiasi developer admin..." style="flex:1; font-size:0.8rem; padding:8px;">
                        <button type="submit" style="background:var(--text-main); color:var(--bg-main); border:none; padding:0 15px; font-weight:700; border-radius:4px; cursor:pointer; font-size:0.75rem;">Kirim Balasan</button>
                    </form>
                </div>
            <?php endforeach; ?>
        <?php endif; ?>
    </div>
</div>

</body>
</html>