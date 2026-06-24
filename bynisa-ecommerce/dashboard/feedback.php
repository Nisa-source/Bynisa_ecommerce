<?php
// dashboard/feedback.php
require_once '../config/database.php';
require_once '../config/functions.php';

checkUserLogin();

$base_url = "http://localhost/bynisa-ecommerce/";
$user_id = $_SESSION['user_id'];

$error_msg = '';
$success_msg = '';

// ==========================================================================
// KONTROLLER BACKEND POST PROCESSING
// ==========================================================================
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_GET['action'] ?? '';

    // KASUS A: INPUT SARAN PENGGUNA BARU
    if ($action === 'submit_feedback') {
        $message = sanitize($_POST['message'] ?? '');

        if (empty($message)) {
            $error_msg = "Kolom teks saran tidak boleh dikirim kosong!";
        } else {
            try {
                $stmt = $pdo->prepare("INSERT INTO feedbacks (user_id, message, admin_reply, user_reaction, created_at) VALUES (?, ?, NULL, NULL, NOW())");
                $stmt->execute([$user_id, $message]);
                $success_msg = "Kritik & saran berharga Anda berhasil diteruskan ke tim pengembang ByNisa!";
            } catch (PDOException $e) {
                $error_msg = "Gagal mengirimkan pesan feedback.";
            }
        }
    }

    // KASUS B: USER MEMBERIKAN EMOJI REAKSI ATAS JAWABAN BALASAN ADMIN
    if ($action === 'submit_reaction') {
        $feedback_id = (int)($_POST['feedback_id'] ?? 0);
        $reaction    = sanitize($_POST['user_reaction'] ?? '');

        if ($feedback_id > 0 && ($reaction === 'Sangat Puas' || $reaction === 'Tidak Puas')) {
            try {
                $stmt_react = $pdo->prepare("UPDATE feedbacks SET user_reaction = ? WHERE id = ? AND user_id = ?");
                $stmt_react->execute([$reaction, $feedback_id, $user_id]);
                $success_msg = "Terima kasih atas kiriman feedback penilaian respon admin!";
            } catch (PDOException $e) {
                $error_msg = "Gagal memperbarui reaksi.";
            }
        }
    }
}

// ==========================================================================
// AMBIL SELURUH LOG HISTORI FEEDBACK USER INI DARI DATABASE
// ==========================================================================
try {
    $stmt_feed = $pdo->prepare("SELECT * FROM feedbacks WHERE user_id = ? ORDER BY id DESC");
    $stmt_feed->execute([$user_id]);
    $my_feedbacks = $stmt_feed->fetchAll();
} catch (PDOException $e) {
    $my_feedbacks = [];
}
?>

<?php include '../includes/header.php'; ?>

<div class="width-container" style="padding-top: 140px; min-height: 90vh; margin-bottom: 60px;">
    
    <!-- BRAND PRESENTATION CARD (TENTANG KAMI LAYER) -->
    <div style="background:var(--bg-card); border:1px solid var(--border-color); padding:45px; border-radius:16px; box-shadow:var(--shadow-soft); margin-bottom:40px; text-align:center;">
        <span style="font-size: 3rem;">🕊️</span>
        <h2 style="font-size:2.2rem; font-weight:800; letter-spacing:-1px; margin-top:10px; color:var(--text-main);">Tentang Butik Premium ByNisa</h2>
        <p style="color:var(--text-muted); font-size:1.05rem; max-width:750px; margin:10px auto 0 auto; line-height:1.7;">
            ByNisa berkomitmen menghadirkan mahakarya busana modestwear muslimah premium kelas dunia. Memadukan kemewahan kain Sutra Arab murni pilihan dan kenyamanan potongan syar'i modern untuk mendukung produktivitas aktivitas harian Anda.
        </p>
    </div>

    <!-- NOTIFIKASI ALERTS BANNER -->
    <?php if(!empty($success_msg)): ?>
        <div style="background:rgba(46,204,113,0.08); border-left:4px solid var(--success-color); padding:15px; border-radius:8px; margin-bottom:25px; font-weight:700; color:var(--text-main); font-size:0.9rem;"><?php echo $success_msg; ?></div>
    <?php endif; ?>

    <!-- GRID LAYOUT BAWAH -->
    <div style="display:grid; grid-template-columns:1.1fr 1.8fr; gap:35px; align-items:flex-start;">
        
        <!-- PANEL FORMULIR SUBMIT MASUKAN -->
        <div style="background:var(--bg-card); border:1px solid var(--border-color); padding:35px; border-radius:16px; box-shadow:var(--shadow-soft);">
            <h3 style="font-size:1.15rem; font-weight:800; border-bottom:1px solid var(--border-color); padding-bottom:12px; margin-bottom:20px; color:var(--text-main);">⚙️ Berikan Kotak Saran</h3>
            <form action="feedback.php?action=submit_feedback" method="POST">
                <div style="margin-bottom:20px;">
                    <label style="display:block; font-size:0.8rem; font-weight:700; color:var(--text-muted); margin-bottom:6px;">Pesan Kritik, Aspirasi, atau Saran</label>
                    <textarea name="message" required placeholder="Tuliskan masukan atau fitur idaman yang ingin Anda hadirkan di platform ByNisa selanjutnya..." style="width:100%; height:120px; padding:12px; border:1px solid var(--border-color); background:var(--bg-main); color:var(--text-main); border-radius:8px; font-weight:600; outline:none; resize:none; font-family:inherit;"></textarea>
                </div>
                <button type="submit" style="width:100%; background:var(--text-main); color:var(--bg-main); padding:14px; border:none; border-radius:8px; font-weight:700; font-size:0.9rem; cursor:pointer;">Kirim Aspirasi Saya</button>
            </form>
        </div>

        <!-- PANEL DAFTAR FEEDBACK YANG SUDAH TERKIRIM & BALASAN ADMIN -->
        <div style="background:var(--bg-card); border:1px solid var(--border-color); padding:35px; border-radius:16px; box-shadow:var(--shadow-soft);">
            <h3 style="font-size:1.15rem; font-weight:800; border-bottom:1px solid var(--border-color); padding-bottom:12px; margin-bottom:20px; color:var(--text-main);">📋 Riwayat Kotak Saran Saya</h3>
            <?php if(empty($my_feedbacks)): ?>
                <p style="color:var(--text-muted); font-size:0.9rem; font-style:italic; text-align:center; padding:40px 0;">🕊️ Anda belum pernah mengirimkan pesan masukan.</p>
            <?php else: ?>
                <div style="display:flex; flex-direction:column; gap:20px;">
                    <?php foreach($my_feedbacks as $f): ?>
                        <div style="background:var(--bg-main); padding:20px; border-radius:12px; border:1px solid var(--border-color);">
                            <span style="font-size:0.75rem; color:var(--text-muted); font-weight:700; display:block; margin-bottom:4px;">DIKIRIM: <?php echo date('d M Y', strtotime($f['created_at'])); ?></span>
                            <p style="font-size:0.95rem; font-weight:600; color:var(--text-main); line-height:1.4;">"<?php echo htmlspecialchars($f['message']); ?>"</p>
                            
                            <!-- LOGIKA TAMPILKAN JIKA SUDAH DIBALAS OLEH PIHAK ADMIN -->
                            <?php if(!empty($f['admin_reply'])): ?>
                                <div style="margin-top:15px; padding-top:15px; border-top:1px dashed var(--border-color); background:var(--bg-card); padding:15px; border-radius:8px;">
                                    <strong style="font-size:0.8rem; color:var(--text-main); display:block; margin-bottom:4px;">💁 BALASAN TIM DEVELOPER ADMIN:</strong>
                                    <p style="font-size:0.9rem; color:var(--text-muted); line-height:1.4; font-style:italic;"><?php echo htmlspecialchars($f['admin_reply']); ?></p>
                                    
                                    <!-- JIKA BELUM MEMBERIKAN PENILAIAN REAKSI EMOJI E-COMMERCE -->
                                    <?php if(is_null($f['user_reaction'])): ?>
                                        <form action="feedback.php?action=submit_reaction" method="POST" style="margin-top:12px; display:flex; align-items:center; gap:10px;">
                                            <input type="hidden" name="feedback_id" value="<?php echo $f['id']; ?>">
                                            <span style="font-size:0.8rem; font-weight:700; color:var(--text-muted);">Apakah balasan ini membantu?</span>
                                            <button type="submit" name="user_reaction" value="Sangat Puas" style="background:none; border:none; cursor:pointer; font-size:1.1rem;" title="Sangat Puas 😍">😍</button>
                                            <button type="submit" name="user_reaction" value="Tidak Puas" style="background:none; border:none; cursor:pointer; font-size:1.1rem;" title="Tidak Puas 😞">😞</button>
                                        </form>
                                    <?php else: ?>
                                        <span style="display:block; font-size:0.8rem; font-weight:700; color:var(--success-color); margin-top:10px;">➔ Anda menilai balasan ini: <?php echo $f['user_reaction']; ?></span>
                                    <?php endif; ?>
                                </div>
                            <?php else: ?>
                                <small style="display:block; margin-top:10px; color:var(--text-muted); font-style:italic;">⏳ Menunggu peninjauan balasan dari pihak admin developer...</small>
                            <?php endif; ?>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </div>

    </div>
</div>

<?php include '../includes/footer.php'; ?>