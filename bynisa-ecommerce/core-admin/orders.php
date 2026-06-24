<?php
// core-admin/orders.php
require_once '../config/database.php';
require_once '../config/functions.php';

if (session_status() == PHP_SESSION_NONE) { session_start(); }
if (!isset($_SESSION['admin_id'])) { header("Location: login.php"); exit(); }

$success_msg = '';
$action = $_GET['action'] ?? '';

// ==========================================================================
// CENTRALIZED CONTROLLER ACTIONS
// ==========================================================================

// ACTION A: UPDATE STATUS KIRIM & KODE RESI KURIR
if ($_SERVER['REQUEST_METHOD'] === 'POST' && $action === 'update') {
    $order_id = (int)$_POST['order_id'];
    $ship_status = sanitize($_POST['shipping_status']);
    $receipt = sanitize($_POST['receipt_number'] ?? '');

    try {
        $pdo->beginTransaction();
        $pdo->prepare("UPDATE orders SET shipping_status = ?, receipt_number = ?, updated_at = NOW() WHERE id = ?")->execute([$ship_status, $receipt, $order_id]);
        
        $desc = "Status operasional paket dimutasi menjadi: **$ship_status** oleh logistik pusat admin.";
        if ($ship_status === 'Shipped') $desc = "Paket busana muslimah diserahkan resmi ke kurir ekspedisi. Nomor Resi: $receipt.";
        elseif ($ship_status === 'Delivered') $desc = "Paket kurir sukses mendarat lunas di alamat pembeli.";

        $pdo->prepare("INSERT INTO tracking_logs (order_id, status, description, created_at) VALUES (?, ?, ?, NOW())")->execute([$order_id, $ship_status, $desc]);
        
        $pdo->commit();
        $success_msg = "Manifestasi log resi nomor kurir order berhasil diperbarui!";
    } catch (PDOException $e) { $pdo->rollBack(); }
}

// ACTION B: KONFIRMASI INSTAN BAYAR DARI BUKTI TRANSFER USER (SINKRONISASI MANUWAL)
if ($action === 'confirm_payment' && isset($_GET['id'])) {
    $order_id = (int)$_GET['id'];
    try {
        $pdo->beginTransaction();
        $pdo->prepare("UPDATE orders SET payment_status = 'Success', updated_at = NOW() WHERE id = ?")->execute([$order_id]);
        $pdo->prepare("INSERT INTO tracking_logs (order_id, status, description, created_at) VALUES (?, 'Pending', 'Pembayaran sukses diverifikasi manual oleh administrasi pusat ByNisa Console.', NOW())")->execute([$order_id]);
        $pdo->commit();
        $success_msg = "Pembayaran invoice sukses diverifikasi lunas!";
    } catch (PDOException $e) { $pdo->rollBack(); }
}

$orders = $pdo->query("SELECT o.*, u.name as customer_name FROM orders o JOIN users u ON o.user_id = u.id ORDER BY o.id DESC")->fetchAll();
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Operasional Orders - ByNisa</title>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="../assets/css/variables.css">
    <style>
        body { font-family: 'Plus Jakarta Sans', sans-serif; background: #fafafa; margin: 0; padding-left: 260px; }
        select, input { padding: 9px 12px; border: 1px solid var(--border-color); background: #fff; color: var(--text-main); border-radius: 8px; font-weight: 600; outline: none; font-size: 0.85rem; box-sizing: border-box; }
        select:focus, input:focus { border-color: var(--text-main); }
        th, td { white-space: nowrap; } /* Mencegah teks melipat ke bawah yang mengacaukan baris layout */
    </style>
</head>
<body>

<?php include '../includes/admin-sidebar.php'; ?>

<div style="padding: 50px 60px;">
    <div style="margin-bottom: 35px;">
        <h1 style="font-size: 2.2rem; font-weight: 800; letter-spacing: -1px; margin: 0; color: #111;">Resi & Operasional Kirim 📦</h1>
        <p style="color: var(--text-muted); margin-top: 5px; font-size: 0.95rem;">Periksa berkas bukti transfer konsumen dan mutasikan status pergerakan logistik kurir.</p>
    </div>

    <?php if(!empty($success_msg)): ?>
        <div style="background:rgba(46,204,113,0.08); border-left:4px solid var(--success-color); padding:15px; border-radius:8px; margin-bottom:25px; font-weight:700; color:var(--text-main);"><?php echo $success_msg; ?></div>
    <?php endif; ?>

    <?php foreach($orders as $o): ?>
        <form action="orders.php?action=update" method="POST" id="form-order-<?php echo $o['id']; ?>">
            <input type="hidden" name="order_id" value="<?php echo $o['id']; ?>">
        </form>
    <?php endforeach; ?>

    <div style="background: white; border: 1px solid var(--border-color); padding: 35px; border-radius: 16px; box-shadow: var(--shadow-soft); overflow-x: auto;">
        <table style="width: 100%; border-collapse: collapse; text-align: left; font-size: 0.85rem;">
            <thead>
                <tr style="border-bottom: 2px solid var(--border-color); color: var(--text-muted); font-weight:700;">
                    <th style="padding:14px 12px;">Data Invoice Pembeli</th>
                    <th style="padding:14px 12px; text-align: center;">Bukti Upload</th>
                    <th style="padding:14px 12px; text-align: center;">Status Bayar</th>
                    <th style="padding:14px 12px;">Ubah Status Kirim</th>
                    <th style="padding:14px 12px;">Input Kode Resi Kurir</th>
                    <th style="padding:14px 12px; text-align:right;">Simpan</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach($orders as $o): ?>
                    <tr style="border-bottom: 1px solid var(--border-color); font-weight: 600; color:#333;">
                        
                        <td style="padding:16px 12px;">
                            <strong><?php echo $o['invoice_number']; ?></strong><br>
                            <small style="color:var(--text-muted); font-weight:700;">An. <?php echo htmlspecialchars($o['customer_name']); ?></small>
                        </td>
                        
                        <td style="padding:16px 12px; text-align: center;">
                            <?php if(!empty($o['payment_proof'])): ?>
                                <a href="../assets/images/banners/<?php echo $o['payment_proof']; ?>" target="_blank" style="background: #232329; color: white; padding: 6px 14px; border-radius: 6px; text-decoration: none; font-size: 0.75rem; font-weight: 700; display: inline-block; box-shadow: var(--shadow-soft);">📁 Bukti</a>
                            <?php else: ?>
                                <span style="color:var(--text-muted); font-size:0.8rem; font-style:italic; font-weight: 500;">Belum kirim</span>
                            <?php endif; ?>
                        </td>
                        
                        <td style="padding:16px 12px; text-align: center;">
                            <?php if($o['payment_status'] === 'Pending' && !empty($o['payment_proof'])): ?>
                                <a href="orders.php?action=confirm_payment&id=<?php echo $o['id']; ?>" style="background: var(--success-color); color: white; padding: 6px 14px; border-radius: 6px; text-decoration: none; font-size: 0.75rem; font-weight: 700; display: inline-block; box-shadow: 0 4px 10px rgba(46,204,113,0.2);">✓ Konfirmasi</a>
                            <?php else: ?>
                                <span style="font-size: 0.85rem; font-weight: 800; color: <?php echo ($o['payment_status'] === 'Success') ? 'var(--success-color)' : (($o['payment_status'] === 'Failed') ? 'var(--danger-color)' : '#e67e22'); ?>;">
                                    <?php echo $o['payment_status']; ?>
                                </span>
                            <?php endif; ?>
                        </td>
                        
                        <td style="padding:16px 12px;">
                            <select name="shipping_status" form="form-order-<?php echo $o['id']; ?>" style="font-size:0.8rem; width: 130px;">
                                <option value="Pending" <?php echo ($o['shipping_status']==='Pending')?'selected':''; ?>>Pending</option>
                                <option value="Packed" <?php echo ($o['shipping_status']==='Packed')?'selected':''; ?>>Packed (Kemas)</option>
                                <option value="Shipped" <?php echo ($o['shipping_status']==='Shipped')?'selected':''; ?>>Shipped (Kirim)</option>
                                <option value="Delivered" <?php echo ($o['shipping_status']==='Delivered')?'selected':''; ?>>Delivered (Sampai)</option>
                            </select>
                        </td>
                        
                        <td style="padding:16px 12px;">
                            <input type="text" name="receipt_number" form="form-order-<?php echo $o['id']; ?>" value="<?php echo htmlspecialchars($o['receipt_number'] ?? ''); ?>" placeholder="JNT9912" style="width:120px; font-size:0.8rem;">
                        </td>
                        
                        <td style="padding:16px 12px; text-align:right;">
                            <button type="submit" form="form-order-<?php echo $o['id']; ?>" style="background:var(--text-main); color:var(--bg-main); padding:8px 16px; border:none; font-weight:800; border-radius:6px; cursor:pointer; font-size:0.75rem; box-shadow: var(--shadow-soft);">Simpan</button>
                        </td>
                        
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

</body>
</html>