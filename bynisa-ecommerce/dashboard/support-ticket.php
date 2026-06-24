<?php
// dashboard/support-ticket.php
require_once '../config/database.php';
require_once '../config/functions.php';

checkUserLogin();

$base_url = "http://localhost/bynisa-ecommerce/";
$user_id = $_SESSION['user_id'];

$error_msg = '';
$success_msg = '';

// Ambil ID tiket dari parameter URL jika sedang membuka mode chat detail
$ticket_id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

// ==========================================================================
// KONTROLLER BACKEND POST PROCESSING
// ==========================================================================
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_GET['action'] ?? '';

    // KASUS A: PENGGUNA MEMBUAT TIKET BANTUAN BARU
    if ($action === 'create_ticket') {
        $subject  = sanitize($_POST['subject'] ?? '');
        $category = sanitize($_POST['category'] ?? '');
        $message  = sanitize($_POST['message'] ?? '');

        if (empty($subject) || empty($category) || empty($message)) {
            $error_msg = "Seluruh kolom aduan wajib diisi!";
        } else {
            try {
                $pdo->beginTransaction();

                // 1. Suntik ke tabel induk tickets
                $stmt_ticket = $pdo->prepare("INSERT INTO tickets (user_id, subject, category, status, created_at) VALUES (?, ?, ?, 'Open', NOW())");
                $stmt_ticket->execute([$user_id, $subject, $category]);
                $new_ticket_id = $pdo->lastInsertId();

                // 2. Suntik pesan pertama ke tabel detail ticket_messages
                $stmt_msg = $pdo->prepare("INSERT INTO ticket_messages (ticket_id, sender_type, message, created_at) VALUES (?, 'User', ?, NOW())");
                $stmt_msg->execute([$new_ticket_id, $message]);

                $pdo->commit();
                $success_msg = "Tiket bantuan berhasil dibuka. Tim CS kami akan segera membalas.";
            } catch (PDOException $e) {
                $pdo->rollBack();
                $error_msg = "Gagal membuat tiket komplain.";
            }
        }
    }

    // KASUS B: PENGGUNA MENGIRIM BALASAN CHAT BARU
    if ($action === 'send_reply' && $ticket_id > 0) {
        $reply_message = sanitize($_POST['reply_message'] ?? '');

        if (!empty($reply_message)) {
            try {
                $stmt_reply = $pdo->prepare("INSERT INTO ticket_messages (ticket_id, sender_type, message, created_at) VALUES (?, 'User', ?, NOW())");
                $stmt_reply->execute([$ticket_id, $reply_message]);
                $success_msg = "Pesan balasan berhasil terkirim!";
            } catch (PDOException $e) {
                $error_msg = "Gagal mengirimkan pesan.";
            }
        }
    }

    // KASUS C: PENGGUNA MEMBERIKAN RATING KETIKA TIKET CLOSED
    if ($action === 'rate_ticket' && $ticket_id > 0) {
        $rating = (int)($_POST['rating'] ?? 5);
        try {
            $stmt_rate = $pdo->prepare("UPDATE tickets SET rating = ?, status = 'Closed' WHERE id = ? AND user_id = ?");
            $stmt_rate->execute([$rating, $ticket_id, $user_id]);
            $success_msg = "Terima kasih atas penilaian rating layanan kami!";
        } catch (PDOException $e) {
            $error_msg = "Gagal menyimpan rating.";
        }
    }
}

// ==========================================================================
// DATA ACQUISITION LAYER (PENGAMBILAN DATA DARI DATABASE)
// ==========================================================================
$active_ticket = null;
$chat_messages = [];
$my_tickets = [];

try {
    if ($ticket_id > 0) {
        // Mode Detail: Ambil info tiket spesifik milik user
        $stmt_t = $pdo->prepare("SELECT * FROM tickets WHERE id = ? AND user_id = ?");
        $stmt_t->execute([$ticket_id, $user_id]);
        $active_ticket = $stmt_t->fetch();

        if ($active_ticket) {
            // Ambil seluruh log chat riwayat percakapan tiket tersebut
            $stmt_m = $pdo->prepare("SELECT * FROM ticket_messages WHERE ticket_id = ? ORDER BY id ASC");
            $stmt_m->execute([$ticket_id]);
            $chat_messages = $stmt_m->fetchAll();
        }
    } else {
        // Mode List: Ambil semua riwayat tiket komplain milik user
        $stmt_list = $pdo->prepare("SELECT * FROM tickets WHERE user_id = ? ORDER BY id DESC");
        $stmt_list->execute([$user_id]);
        $my_tickets = $stmt_list->fetchAll();
    }
} catch (PDOException $e) {
    die("Gagal memuat data bantuan.");
}
?>

<?php include '../includes/header.php'; ?>

<div class="width-container" style="padding-top: 140px; min-height: 90vh; margin-bottom: 60px;">
    
    <!-- NOTIFIKASI BANNER ALERTS -->
    <?php if(!empty($success_msg)): ?>
        <div style="background:rgba(46,204,113,0.08); border-left:4px solid var(--success-color); padding:15px; border-radius:8px; margin-bottom:25px; font-weight:700; color:var(--text-main); font-size:0.9rem;"><?php echo $success_msg; ?></div>
    <?php endif; ?>

    <?php if ($ticket_id > 0 && $active_ticket): ?>
        <!-- ====================================================================
             TAMPILAN MODE CHAT ROOM DETAIL (JIKA ID DIKLIK)
             ==================================================================== -->
        <a href="support-ticket.php" style="text-decoration:none; color:var(--text-muted); font-weight:700; font-size:0.9rem; display:inline-block; margin-bottom:25px;">← Kembali ke Daftar Tiket</a>
        
        <div style="background:var(--bg-card); border:1px solid var(--border-color); border-radius:16px; padding:35px; box-shadow:var(--shadow-soft);">
            <div style="display:flex; justify-content:space-between; align-items:center; border-bottom:1px solid var(--border-color); padding-bottom:15px; margin-bottom:25px;">
                <div>
                    <span style="font-size:0.8rem; background:var(--bg-hover); padding:4px 10px; border-radius:4px; font-weight:700; color:var(--text-muted);"><?php echo $active_ticket['category']; ?></span>
                    <h3 style="font-size:1.4rem; font-weight:800; margin-top:6px; color:var(--text-main);"><?php echo htmlspecialchars($active_ticket['subject']); ?></h3>
                </div>
                <span style="padding:6px 14px; border-radius:30px; font-size:0.8rem; font-weight:700; color:white; background:<?php echo ($active_ticket['status'] === 'Open') ? 'var(--success-color)' : 'var(--text-muted)'; ?>;">
                    ● Status: <?php echo $active_ticket['status']; ?>
                </span>
            </div>

            <!-- BUBBLE PERCAKAPAN CHAT LOG -->
            <div style="display:flex; flex-direction:column; gap:15px; background:var(--bg-main); padding:20px; border-radius:12px; min-height:250px; max-height:400px; overflow-y:auto; border:1px solid var(--border-color); margin-bottom:25px;">
                <?php foreach($chat_messages as $msg): 
                    $is_admin = ($msg['sender_type'] === 'Admin');
                ?>
                    <div style="max-width:75%; padding:14px; border-radius:12px; font-size:0.9rem; line-height:1.5; 
                                align-self: <?php echo $is_admin ? 'flex-start' : 'flex-end'; ?>; 
                                background: <?php echo $is_admin ? 'var(--bg-card)' : 'var(--text-main)'; ?>; 
                                color: <?php echo $is_admin ? 'var(--text-main)' : 'var(--bg-main)'; ?>;
                                border: <?php echo $is_admin ? '1px solid var(--border-color)' : 'none'; ?>;">
                        <small style="display:block; font-size:0.7rem; font-weight:700; margin-bottom:4px; opacity:0.7;">
                            <?php echo $is_admin ? '💁 TIM CS ADMIN' : '🧕 SAYA (MEMBER)'; ?>
                        </small>
                        <?php echo htmlspecialchars($msg['message']); ?>
                    </div>
                <?php endforeach; ?>
            </div>

            <!-- INPUT BALASAN (HANYA AKTIF JIKA STATUS TIKET MASIH OPEN) -->
            <?php if($active_ticket['status'] === 'Open'): ?>
                <form action="support-ticket.php?action=send_reply&id=<?php echo $ticket_id; ?>" method="POST" style="display:flex; gap:12px;">
                    <input type="text" name="reply_message" placeholder="Ketik pesan balasan klarifikasi Anda di sini..." required style="flex:1; padding:14px; border:1px solid var(--border-color); background:var(--bg-main); color:var(--text-main); border-radius:8px; font-weight:600; outline:none;">
                    <button type="submit" style="background:var(--text-main); color:var(--bg-main); border:none; padding:0 30px; border-radius:8px; font-weight:700; cursor:pointer;">Kirim Pesan</button>
                </form>
            <?php elseif($active_ticket['status'] === 'Closed' && is_null($active_ticket['rating'])): ?>
                <!-- FORM RATING JIKA TIKET SUDAH CLOSED TAPI BELUM DINILAI -->
                <form action="support-ticket.php?action=rate_ticket&id=<?php echo $ticket_id; ?>" method="POST" style="background:var(--bg-main); padding:20px; border-radius:10px; border:1px solid var(--border-color); text-align:center;">
                    <h4 style="margin-bottom:10px; font-size:1rem; font-weight:700;">Bagaimana penilaian Anda terhadap keramahan Tim CS kami?</h4>
                    <select name="rating" style="padding:10px; border-radius:6px; background:var(--bg-card); color:var(--text-main); border:1px solid var(--border-color); font-weight:700; margin-right:10px;">
                        <option value="5">⭐⭐⭐⭐⭐ Sangat Puas</option>
                        <option value="4">⭐⭐⭐⭐ Puas</option>
                        <option value="3">⭐⭐⭐ Cukup Baik</option>
                        <option value="2">⭐⭐ Buruk</option>
                        <option value="1">⭐ Sangat Buruk</option>
                    </select>
                    <button type="submit" style="background:var(--text-main); color:var(--bg-main); border:none; padding:10px 20px; border-radius:6px; font-weight:700; cursor:pointer;">Kirim Penilaian</button>
                </form>
            <?php else: ?>
                <p style="text-align:center; font-size:0.85rem; color:var(--text-muted); font-style:italic;">🔒 Kasus aduan ini telah ditutup & dinilai selesai oleh konsumen.</p>
            <?php endif; ?>
        </div>

    <?php else: ?>
        <!-- ====================================================================
             TAMPILAN UTAMA LIST KELUHAN & FORMULIR PEMBUATAN BARU
             ==================================================================== -->
        <div style="display:grid; grid-template-columns:1.1fr 1.8fr; gap:35px; align-items:flex-start;">
            
            <!-- FORM INPUT TIKET ADUAN BARU -->
            <div style="background:var(--bg-card); border:1px solid var(--border-color); padding:30px; border-radius:16px; box-shadow:var(--shadow-soft);">
                <h3 style="font-size:1.15rem; font-weight:800; border-bottom:1px solid var(--border-color); padding-bottom:12px; margin-bottom:20px; color:var(--text-main);">💬 Buka Tiket Komplain</h3>
                <form action="support-ticket.php?action=create_ticket" method="POST">
                    <div style="margin-bottom:15px;">
                        <label style="display:block; font-size:0.8rem; font-weight:700; color:var(--text-muted); margin-bottom:6px;">Kategori Masalah</label>
                        <select name="category" required style="width:100%; padding:12px; border:1px solid var(--border-color); background:var(--bg-main); color:var(--text-main); border-radius:8px; font-weight:600; outline:none; cursor:pointer;">
                            <option value="Pembayaran">Kendala Pembayaran Sandbox / Dompet Koin</option>
                            <option value="Paket / Pengiriman">Kendala Keterlambatan Paket Kurir</option>
                        </select>
                    </div>
                    <div style="margin-bottom:15px;">
                        <label style="display:block; font-size:0.8rem; font-weight:700; color:var(--text-muted); margin-bottom:6px;">Judul Keluhan (Subject)</label>
                        <input type="text" name="subject" placeholder="Contoh: Gagal konfirmasi koin afiliasi" required style="width:100%; padding:12px; border:1px solid var(--border-color); background:var(--bg-main); color:var(--text-main); border-radius:8px; font-weight:600; outline:none;">
                    </div>
                    <div style="margin-bottom:20px;">
                        <label style="display:block; font-size:0.8rem; font-weight:700; color:var(--text-muted); margin-bottom:6px;">Deskripsi Kronologi Masalah</label>
                        <textarea name="message" required placeholder="Tuliskan detail kronologi masalah agar tim CS dapat membantu secepatnya..." style="width:100%; height:100px; padding:12px; border:1px solid var(--border-color); background:var(--bg-main); color:var(--text-main); border-radius:8px; font-weight:600; outline:none; resize:none; font-family:inherit;"></textarea>
                    </div>
                    <button type="submit" style="width:100%; background:var(--text-main); color:var(--bg-main); padding:14px; border:none; border-radius:8px; font-weight:700; font-size:0.9rem; cursor:pointer;">Ajukan Tiket Keluhan</button>
                </form>
            </div>

            <!-- DAFTAR RIWAYAT TIKET MASALAH -->
            <div style="background:var(--bg-card); border:1px solid var(--border-color); padding:30px; border-radius:16px; box-shadow:var(--shadow-soft);">
                <h3 style="font-size:1.15rem; font-weight:800; border-bottom:1px solid var(--border-color); padding-bottom:12px; margin-bottom:20px; color:var(--text-main);">📋 Riwayat Keluhan CS Saya</h3>
                <?php if (empty($my_tickets)): ?>
                    <p style="color:var(--text-muted); font-size:0.9rem; font-style:italic; text-align:center; padding:40px 0;">🕊️ Anda belum pernah mengajukan keluhan tiket apa pun.</p>
                <?php else: ?>
                    <div style="display:flex; flex-direction:column; gap:12px;">
                        <?php foreach($my_tickets as $t): ?>
                            <a href="support-ticket.php?id=<?php echo $t['id']; ?>" style="display:flex; justify-content:space-between; align-items:center; background:var(--bg-main); padding:16px 20px; border-radius:10px; border:1px solid var(--border-color); text-decoration:none; color:inherit; transition:0.2s;">
                                <div>
                                    <span style="font-size:0.75rem; color:var(--text-muted); font-weight:700;"><?php echo $t['category']; ?></span>
                                    <h4 style="font-size:1rem; font-weight:700; color:var(--text-main); margin-top:2px;"><?php echo htmlspecialchars($t['subject']); ?></h4>
                                </div>
                                <span style="font-size:0.8rem; font-weight:700; color: <?php echo ($t['status'] === 'Open') ? 'var(--success-color)' : 'var(--text-muted)'; ?>;">
                                    <?php echo $t['status']; ?> ›
                                </span>
                            </a>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>
            </div>

        </div>
    <?php endif; ?>

</div>

<?php include '../includes/footer.php'; ?>