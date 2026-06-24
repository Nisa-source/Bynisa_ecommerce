<?php
// process/user-action.php
require_once '../config/database.php';
require_once '../config/functions.php';

startSession();
checkUserLogin();

$action = isset($_GET['action']) ? $_GET['action'] : '';
$user_id = $_SESSION['user_id'];

// ==========================================================================
// 1. API GET LOG TRACKING LINIMASA (AJAX POLLING ENGINE)
// ==========================================================================
if ($action === 'get_tracking') {
    $order_id = isset($_GET['order_id']) ? (int)$_GET['order_id'] : 0;

    try {
        $stmt_verify = $pdo->prepare("SELECT id FROM orders WHERE id = ? AND user_id = ?");
        $stmt_verify->execute([$order_id, $user_id]);
        
        if ($stmt_verify->fetch()) {
            $stmt_logs = $pdo->prepare("SELECT description, DATE_FORMAT(created_at, '%d %b %Y, %H:%i') as created_at FROM tracking_logs WHERE order_id = ? ORDER BY id DESC");
            $stmt_logs->execute([$order_id]);
            $logs = $stmt_logs->fetchAll(PDO::FETCH_ASSOC);
            
            header('Content-Type: application/json');
            echo json_encode($logs);
            exit();
        }
    } catch (PDOException $e) {
        echo json_encode([]);
        exit();
    }
}

// ==========================================================================
// 2. ENGINE SIMULASI PEMBAYARAN SANDBOX (QRIS / VA GATEWAY)
// ==========================================================================
if ($action === 'pay_sandbox') {
    $order_id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

    try {
        $pdo->beginTransaction();

        // Validasi kepemilikan pesanan
        $stmt_check = $pdo->prepare("SELECT invoice_number FROM orders WHERE id = ? AND user_id = ? AND payment_status = 'Pending'");
        $stmt_check->execute([$order_id, $user_id]);
        $order = $stmt_check->fetch();

        if ($order) {
            // Update status pembayaran induk menjadi Success
            $stmt_update = $pdo->prepare("UPDATE orders SET payment_status = 'Success', updated_at = NOW() WHERE id = ?");
            $stmt_update->execute([$order_id]);

            // Suntik log perjalanan baru ke tabel tracking_logs
            $stmt_log = $pdo->prepare("INSERT INTO tracking_logs (order_id, status, description, created_at) VALUES (?, 'Pending', ?, NOW())");
            $log_desc = "Pembayaran untuk Invoice " . $order['invoice_number'] . " berhasil diverifikasi otomatis oleh Sandbox Gateway ByNisa. Antrean pesanan diteruskan ke tim logistik gudang.";
            $stmt_log->execute([$order_id, $log_desc]);

            $pdo->commit();
            header("Location: ../dashboard/tracking.php?status=success&msg=" . urlencode("Simulasi pembayaran berhasil terverifikasi otomatis!"));
            exit();
        } else {
            $pdo->rollBack();
            header("Location: ../dashboard/tracking.php?status=error&msg=" . urlencode("Pesanan tidak valid atau sudah dibayar."));
            exit();
        }
    } catch (PDOException $e) {
        $pdo->rollBack();
        header("Location: ../dashboard/tracking.php?status=error&msg=" . urlencode("Gagal memproses payment gate sandbox."));
        exit();
    }
}

// ==========================================================================
// 3. ENGINE PEMBATALAN INSTAN PESANAN (CANCEL ORDER SYSTEM)
// ==========================================================================
if ($action === 'cancel_order') {
    $order_id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

    try {
        $pdo->beginTransaction();

        // Pembatalan HANYA SAH jika status kirim masih berada di koridor 'Pending'
        $stmt_check = $pdo->prepare("SELECT invoice_number FROM orders WHERE id = ? AND user_id = ? AND shipping_status = 'Pending'");
        $stmt_check->execute([$order_id, $user_id]);
        $order = $stmt_check->fetch();

        if ($order) {
            // Ubah status pembayaran menjadi Failed & status kirim di-lock tetap Pending/Canceled
            $stmt_cancel = $pdo->prepare("UPDATE orders SET payment_status = 'Failed', updated_at = NOW() WHERE id = ?");
            $stmt_cancel->execute([$order_id]);

            // Catat log pembatalan resmi ke sistem
            $stmt_log = $pdo->prepare("INSERT INTO tracking_logs (order_id, status, description, created_at) VALUES (?, 'Pending', ?, NOW())");
            $log_desc = "Pesanan dibatalkan atas permintaan pembeli. Seluruh alur operasional dihentikan secara permanen.";
            $stmt_log->execute([$order_id, $log_desc]);

            $pdo->commit();
            header("Location: ../dashboard/tracking.php?status=success&msg=" . urlencode("Pesanan Anda resmi dibatalkan."));
            exit();
        } else {
            $pdo->rollBack();
            header("Location: ../dashboard/tracking.php?status=error&msg=" . urlencode("Gagal membatalkan. Paket Anda sudah dikemas/dikirim oleh pihak gudang admin!"));
            exit();
        }
    } catch (PDOException $e) {
        $pdo->rollBack();
        header("Location: ../dashboard/tracking.php?status=error&msg=" . urlencode("Gagal memproses pembatalan ke database."));
        exit();
    }
} // <--- 🌟 INI DIA! Kurung kurawal penutup untuk 'cancel_order' yang tadi hilang kini sudah terpasang!

// ==========================================================================
// 4. ENGINE PROSES UNGGHAH BUKTI TRANSFER REAL FILE (TERISOLASI AMAN)
// ==========================================================================
if ($action === 'upload_proof' && $_SERVER['REQUEST_METHOD'] === 'POST') {
    $order_id = (int)$_POST['order_id'];

    if (isset($_FILES['proof_file']) && $_FILES['proof_file']['error'] === UPLOAD_ERR_OK) {
        $file_tmp = $_FILES['proof_file']['tmp_name'];
        $file_name = "PROOF-" . $order_id . "-" . time() . "-" . basename($_FILES['proof_file']['name']);
        $target_dir = "../assets/images/banners/"; 

        // Buat folder otomatis jika seandainya belum ada di komputer lokalmu
        if (!is_dir($target_dir)) {
            mkdir($target_dir, 0777, true);
        }

        if (move_uploaded_file($file_tmp, $target_dir . $file_name)) {
            try {
                // Update nama berkas ke kolom payment_proof database
                $stmt = $pdo->prepare("UPDATE orders SET payment_proof = ? WHERE id = ? AND user_id = ?");
                $stmt->execute([$file_name, $order_id, $user_id]);

                header("Location: ../dashboard/tracking.php?status=success&msg=" . urlencode("Bukti transfer berhasil diunggah!"));
                exit();
            } catch (PDOException $e) {
                header("Location: ../dashboard/tracking.php?status=error&msg=" . urlencode("Gagal menyimpan data berkas ke database."));
                exit();
            }
        }
    }
    
    header("Location: ../dashboard/tracking.php?status=error&msg=" . urlencode("Gagal mengunggah berkas gambar bukti transfer."));
    exit();
}

// Pengaman jika user mencoba menembak URL action yang tidak terdaftar
header("Location: ../dashboard/tracking.php");
exit();