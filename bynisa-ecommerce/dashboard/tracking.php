<?php
// dashboard/tracking.php
require_once '../config/database.php';
require_once '../config/functions.php';

checkUserLogin();

$base_url = "http://localhost/bynisa-ecommerce/";
$user_id = $_SESSION['user_id'];

// Ambil kumpulan invoice transaksi milik customer
try {
    $stmt = $pdo->prepare("SELECT * FROM orders WHERE user_id = ? ORDER BY id DESC");
    $stmt->execute([$user_id]);
    $orders = $stmt->fetchAll();
} catch (PDOException $e) {
    $orders = [];
}
?>

<?php include '../includes/header.php'; ?>

<div class="width-container" style="padding-top: 140px; min-height: 90vh; margin-bottom: 60px;">
    
    <div class="section-title-container" style="margin-bottom: 35px;">
        <h2 style="font-size: 2.2rem; font-weight: 800; letter-spacing: -0.8px;">Pesanan Saya & Pelacakan Paket 📦</h2>
        <p style="color: var(--text-muted); margin-top: 4px;">Pantau pembayaran sandbox, daftar item kain, dan pergerakan logistik kurir secara real-time.</p>
    </div>

    <?php if (isset($_GET['status']) && $_GET['status'] === 'success'): ?>
        <div style="background: var(--bg-card); border-left: 4px solid var(--success-color); padding: 16px 22px; border-radius: 8px; margin-bottom: 35px; box-shadow: var(--shadow-soft); font-weight: 700; color: var(--text-main); animation: slideUpEffect 0.4s ease;">
            🎉 <?php echo htmlspecialchars(urldecode($_GET['msg'])); ?>
        </div>
    <?php endif; ?>

    <?php if (empty($orders)): ?>
        <div style="text-align: center; padding: 80px 0; color: var(--text-muted);">
            <span style="font-size: 4rem;">🕊️</span>
            <h3 style="margin-top: 20px; font-weight: 800; color: var(--text-main);">Belum Ada Riwayat Transaksi</h3>
            <p style="font-size: 0.95rem; margin-top: 6px; margin-bottom: 25px;">Anda belum melakukan pembelian produk busana premium apa pun.</p>
            <a href="catalog.php" style="display: inline-block; background: var(--text-main); color: var(--bg-main); text-decoration: none; padding: 12px 24px; border-radius: 8px; font-weight: 700; font-size: 0.9rem;">Mulai Belanja Abaya</a>
        </div>
    <?php else: ?>
        <div style="display: flex; flex-direction: column; gap: 30px;">
            <?php foreach ($orders as $order): 
                // Kueri Item Produk yang dibeli dalam manifest transaksi invoice ini
                $stmt_items = $pdo->prepare("SELECT oi.*, p.name as prod_name, p.image as prod_img FROM order_items oi JOIN products p ON oi.product_id = p.id WHERE oi.order_id = ?");
                $stmt_items->execute([$order['id']]);
                $items = $stmt_items->fetchAll();
            ?>
                <div style="background: var(--bg-card); border: 1px solid var(--border-color); border-radius: 16px; padding: 30px; box-shadow: var(--shadow-soft);">
                    
                    <div style="display: flex; flex-wrap: wrap; justify-content: space-between; align-items: center; border-bottom: 1px solid var(--border-color); padding-bottom: 15px; margin-bottom: 20px; gap: 15px;">
                        <div>
                            <span style="font-size: 0.85rem; color: var(--text-muted); font-weight: 600;">NOMOR INVOICE</span>
                            <h3 style="font-size: 1.15rem; font-weight: 800; color: var(--text-main);"><?php echo $order['invoice_number']; ?></h3>
                        </div>
                        <div style="display: flex; gap: 20px; flex-wrap: wrap;">
                            <div><span style="font-size: 0.75rem; color: var(--text-muted); font-weight: 700; display: block;">TOTAL TAGIHAN</span><strong style="font-size: 1rem; color: var(--text-main);"><?php echo formatRupiah($order['total_amount']); ?></strong></div>
                            <div><span style="font-size: 0.75rem; color: var(--text-muted); font-weight: 700; display: block;">METODE BAYAR</span><span style="font-size: 0.85rem; font-weight: 700; background: var(--bg-hover); color:var(--text-main); padding: 3px 8px; border-radius: 4px;"><?php echo $order['payment_method']; ?></span></div>
                            <div>
                                <span style="font-size: 0.75rem; color: var(--text-muted); font-weight: 700; display: block;">STATUS BAYAR</span>
                                <span style="font-size: 0.85rem; font-weight: 700; color: <?php echo ($order['payment_status'] === 'Success') ? 'var(--success-color)' : (($order['payment_status'] === 'Failed') ? 'var(--danger-color)' : '#e67e22'); ?>;">
                                    <?php echo $order['payment_status']; ?>
                                </span>
                            </div>
                            <div><span style="font-size: 0.75rem; color: var(--text-muted); font-weight: 700; display: block;">STATUS KIRIM</span><span style="font-size: 0.85rem; font-weight: 700; background: var(--text-main); color: var(--bg-main); padding: 3px 8px; border-radius: 4px;"><?php echo $order['shipping_status']; ?></span></div>
                        </div>
                    </div>

                    <div style="margin-bottom: 25px; display: flex; flex-direction: column; gap: 12px;">
                        <span style="font-size: 0.85rem; font-weight: 800; color: var(--text-muted); display: block;">DAFTAR PRODUK YANG DIBELI:</span>
                        <?php foreach($items as $item): ?>
                            <div style="display: flex; align-items: center; gap: 15px; background: var(--bg-main); padding: 12px 18px; border-radius: 8px; border: 1px solid var(--border-color);">
                                <img src="<?php echo $base_url; ?>assets/images/products/<?php echo htmlspecialchars($item['prod_img']); ?>" style="width: 45px; height: 55px; object-fit: cover; border-radius: 4px;" onerror="this.src='https://placehold.co/100x120?text=Abaya'">
                                <div>
                                    <h5 style="font-size: 0.95rem; font-weight: 700; color: var(--text-main);"><?php echo htmlspecialchars($item['prod_name']); ?></h5>
                                    <small style="color: var(--text-muted); font-weight: 600;"><?php echo $item['quantity']; ?> Barang x <?php echo formatRupiah($item['price']); ?></small>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>

                    <!-- ====================================================================
                         PERBAIKAN BESAR: PERUBAHAN BLOK INTERAKTIF PANEL PEMBAYARAN
                         ==================================================================== -->
                    <?php if ($order['payment_status'] === 'Pending'): ?>
                        <div style="background: rgba(230, 126, 34, 0.03); border: 1px dashed #e67e22; padding: 25px; border-radius: 12px; margin-bottom: 25px; display: grid; grid-template-columns: 1.2fr 1fr; gap: 30px; align-items: center;">
                            
                            <!-- KOLOM KIRI: DETAIL GATEWAY INSTRUKSI -->
                            <div>
                                <?php if ($order['payment_method'] === 'QRIS'): ?>
                                    <div style="display:flex; align-items:center; gap:20px;">
                                        <div style="width: 110px; height: 110px; background: white; border: 3px solid white; box-shadow: var(--shadow-soft); display: flex; align-items: center; justify-content: center;">
                                            <img src="https://api.qrserver.com/v1/create-qr-code/?size=100x100&data=ByNisaSandbox" alt="QRIS Core Scan">
                                        </div>
                                        <div>
                                            <h4 style="color:#e67e22; margin:0 0 4px 0; font-weight:800;">Scan Kode QRIS Instan</h4>
                                            <p style="font-size:0.8rem; color:var(--text-muted); margin:0; line-height:1.4;">Silahkan pindai barcode di samping via aplikasi m-banking atau e-wallet pilihan Anda.</p>
                                        </div>
                                    </div>
                                <?php elseif ($order['payment_method'] === 'VA_BANK'): ?>
                                    <div>
                                        <span style="font-size: 0.75rem; font-weight: 800; color: #e67e22; display: block; margin-bottom: 4px;">KODE REKENING VIRTUAL ACCOUNT:</span>
                                        <div style="font-family: monospace; font-size: 1.2rem; font-weight: 800; color: var(--text-main); background: var(--bg-main); padding: 8px 12px; border-radius: 6px; border: 1px solid var(--border-color); display: inline-block; letter-spacing: 0.5px;">
                                            883508<?php echo $user_id; ?>0000<?php echo $order['id']; ?>
                                        </div>
                                        <small style="color:var(--text-muted); display:block; margin-top:6px;">Transfer tepat sesuai nominal tagihan melalui M-Banking Anda.</small>
                                    </div>
                                <?php else: ?>
                                    <div>
                                        <h4 style="color: #e67e22; margin:0 0 4px 0; font-weight:800;">Cash On Delivery (COD)</h4>
                                        <p style="font-size:0.8rem; color:var(--text-muted); margin:0; line-height:1.4;">Siapkan uang tunai pas sebesar nilai tagihan saat kurir mengantar baju harian Anda.</p>
                                    </div>
                                <?php endif; ?>
                            </div>

                            <!-- KOLOM KANAN: FORM REAL FILE UPLOAD UNTUK USER KONSUMEN -->
                            <div style="border-left: 1px solid var(--border-color); padding-left: 30px;">
                                <?php if (!empty($order['payment_proof'])): ?>
                                    <span style="font-size:0.85rem; color:var(--success-color); font-weight:700; display:block; line-height:1.4;">➔ Bukti transfer sudah terkirim, mohon menunggu proses validasi manual oleh tim administrasi ByNisa Console.</span>
                                <?php else: ?>
                                    <form action="../process/user-action.php?action=upload_proof" method="POST" enctype="multipart/form-data">
                                        <input type="hidden" name="order_id" value="<?php echo $order['id']; ?>">
                                        <label style="display:block; font-size:0.8rem; font-weight:800; color:var(--text-main); margin-bottom:6px; letter-spacing:0.3px;">UNGGAH BUKTI STRUK TRANSFER:</label>
                                        <div style="display:flex; gap:10px;">
                                            <input type="file" name="proof_file" required accept="image/*" style="font-size:0.8rem; flex:1; background:var(--bg-main); padding:6px; border:1px solid var(--border-color); border-radius:6px; font-weight:600;">
                                            <button type="submit" style="background:var(--text-main); color:var(--bg-main); border:none; padding:0 18px; border-radius:6px; font-weight:800; font-size:0.8rem; cursor:pointer;">Kirim ✔</button>
                                        </div>
                                    </form>
                                <?php endif; ?>
                            </div>

                        </div>
                    <?php endif; ?>
                    <!-- ==================================================================== -->

                    <div style="display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 20px;">
                        <div>
                            <?php if (!empty($order['receipt_number'])): ?>
                                <span style="font-size: 0.9rem; color: var(--text-muted); font-weight: 600;">Nomor Resi Paket: <strong style="color: var(--text-main); font-family: monospace; font-size: 1rem;"><?php echo $order['receipt_number']; ?></strong></span>
                            <?php else: ?>
                                <span style="font-size: 0.85rem; color: var(--text-muted); font-weight: 600; font-style: italic;">📦 Status: <?php echo ($order['payment_status'] === 'Failed') ? 'Pesanan Gugur.' : 'Menunggu verifikasi/pembayaran masuk sebelum dikemas.'; ?></span>
                            <?php endif; ?>
                        </div>
                        
                        <div style="display: flex; gap: 10px;">
                            <?php if ($order['shipping_status'] === 'Pending' && $order['payment_status'] === 'Pending'): ?>
                                <a href="../process/user-action.php?action=cancel_order&id=<?php echo $order['id']; ?>" onclick="return confirm('Apakah Anda yakin ingin membatalkan pesanan abaya premium ini?')" style="background: transparent; color: var(--danger-color); border: 1px solid var(--danger-color); text-decoration: none; padding: 11px 22px; border-radius: 8px; font-weight: 700; font-size: 0.85rem; display: inline-block; transition: 0.2s;">
                                    ❌ Batalkan Pesanan
                                </a>
                            <?php endif; ?>

                            <button onclick="toggleTimeline(<?php echo $order['id']; ?>, this)" style="background: var(--bg-hover); color: var(--text-main); border: 1px solid var(--border-color); padding: 11px 22px; border-radius: 8px; font-weight: 700; font-size: 0.85rem; cursor: pointer; transition: var(--transition-lux);">
                                Lacak Jalur Paket ▾
                            </button>
                        </div>
                    </div>

                    <div id="timeline-box-<?php echo $order['id']; ?>" style="display: none; margin-top: 25px; padding-top: 20px; border-top: 1px dashed var(--border-color); animation: slideUpEffect 0.4s ease;">
                        <h4 style="font-size: 0.95rem; font-weight: 800; margin-bottom: 20px; color: var(--text-main);">📋 Log Perjalanan Kurir:</h4>
                        <div style="display: flex; flex-direction: column; gap: 22px; border-left: 2px solid var(--border-color); margin-left: 10px; padding-left: 20px; position: relative;" id="timeline-content-<?php echo $order['id']; ?>">
                            <small style="color: var(--text-muted);">Menghubungi server API ByNisa...</small>
                        </div>
                    </div>

                </div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>

</div>

<script>
function toggleTimeline(orderId, btn) {
    const box = document.getElementById(`timeline-box-${orderId}`);
    if (box.style.display === 'block') {
        box.style.display = 'none';
        btn.innerText = 'Lacak Jalur Paket ▾';
    } else {
        box.style.display = 'block';
        btn.innerText = '🔼 Tutup Pelacakan ▴';
        fetchTrackingLogs(orderId);
    }
}

function fetchTrackingLogs(orderId) {
    const container = document.getElementById(`timeline-content-${orderId}`);
    fetch(`../process/user-action.php?action=get_tracking&order_id=${orderId}`)
        .then(response => response.json())
        .then(data => {
            container.innerHTML = '';
            if (data.length === 0) {
                container.innerHTML = '<p style="font-size:0.85rem; color:var(--text-muted);">Belum ada riwayat pergerakan paket.</p>';
                return;
            }
            data.forEach((log, index) => {
                const step = document.createElement('div');
                step.style.position = 'relative';
                const isLatest = (index === 0);
                step.innerHTML = `
                    <div style="position: absolute; left: -26px; top: 4px; width: 10px; height: 10px; border-radius: 50%; background: ${isLatest ? 'var(--text-main)' : 'var(--border-color)'}; border: 2px solid var(--bg-card);"></div>
                    <span style="font-size: 0.75rem; font-weight: 700; color: var(--text-muted); display: block;">${log.created_at}</span>
                    <p style="font-size: 0.9 EM; font-weight: ${isLatest ? '700' : '500'}; color: ${isLatest ? 'var(--text-main)' : 'var(--text-muted)'}; margin-top: 1px; line-height: 1.45;">${log.description}</p>
                `;
                container.appendChild(step);
            });
        })
        .catch(err => {
            container.innerHTML = '<p style="font-size:0.85rem; color:var(--danger-color);">Gagal memuat status pelacakan.</p>';
        });
}
</script>

<?php include '../includes/footer.php'; ?>