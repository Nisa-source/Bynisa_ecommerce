<?php
// process/checkout-process.php
require_once '../config/database.php';
require_once '../config/functions.php';

startSession();
checkUserLogin();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $user_id = $_SESSION['user_id'];
    $address = sanitize($_POST['address'] ?? '');
    $courier = sanitize($_POST['courier'] ?? '');
    $payment_method = sanitize($_POST['payment_method'] ?? '');
    $cart_json = $_POST['cart_json'] ?? '';

    if (empty($address) || empty($courier) || empty($payment_method) || empty($cart_json)) {
        header("Location: ../dashboard/checkout.php?status=error&msg=Informasi data checkout tidak lengkap!");
        exit();
    }

    $cart = json_decode($cart_json, true);
    if (empty($cart)) {
        header("Location: ../dashboard/catalog.php?status=error&msg=Daftar keranjang belanja Anda terdeteksi kosong!");
        exit();
    }

    try {
        // MEMULAI TRANSAKSI PDO
        $pdo->beginTransaction();

        // 1. Hitung akumulasi subtotal belanjaan item
        $total_amount = 0;
        foreach ($cart as $item) {
            $total_amount += ($item['price'] * $item['quantity']);
        }

        // Penambahan ongkos kirim (ongkir) simulasian
        $shipping_cost = 12000; 
        if ($courier === 'JNE') $shipping_cost = 15000;
        elseif ($courier === 'SICEPAT') $shipping_cost = 14000;

        $total_final = $total_amount + $shipping_cost;

        // 2. Pembuatan Nomor Invoice Unik
        $invoice_number = "BYNISA-" . date('Ymd') . "-" . rand(1000, 9999);
        
        // MENYESUAIKAN NILAI STANDAR ENUM TABEL ORDERS ANDA
        $payment_status = 'Pending';
        $shipping_status = 'Pending';

        // 3. Simpan data ke tabel orders asli milikmu
        $stmt_order = $pdo->prepare("INSERT INTO orders (user_id, invoice_number, total_amount, payment_method, payment_status, shipping_status, receipt_number, created_at, updated_at) VALUES (?, ?, ?, ?, ?, ?, NULL, NOW(), NOW())");
        $stmt_order->execute([$user_id, $invoice_number, $total_final, $payment_method, $payment_status, $shipping_status]);
        
        $order_id = $pdo->lastInsertId();

        // 4. Simpan data detail item ke tabel order_items asli milikmu (variant_id diisi NULL)
        $stmt_item = $pdo->prepare("INSERT INTO order_items (order_id, product_id, variant_id, quantity, price) VALUES (?, ?, NULL, ?, ?)");
        foreach ($cart as $item) {
            $stmt_item->execute([$order_id, $item['id'], $item['quantity'], $item['price']]);
        }

        // 5. Simpan log histori pertama ke tabel tracking_logs asli milikmu
        $stmt_log = $pdo->prepare("INSERT INTO tracking_logs (order_id, status, description, created_at) VALUES (?, ?, ?, NOW())");
        
        $initial_desc = "Pesanan berhasil dibuat dengan nomor invoice $invoice_number. Menunggu proses verifikasi transaksi oleh admin.";
        if ($payment_method === 'COD') {
            $initial_desc = "Pesanan dengan metode Cash On Delivery (COD) berhasil diajukan. Menunggu validasi kurir.";
        }
        
        $stmt_log->execute([$order_id, $shipping_status, $initial_desc]);

        // Kunci perubahan data database jika semua kueri di atas berhasil dijalankan
        $pdo->commit();

        // Bersihkan data LocalStorage di browser pengguna melalui eksekusi skrip JavaScript murni
        echo "
        <script>
            localStorage.removeItem('bynisa_cart');
            window.location.href = '../dashboard/tracking.php?status=success&msg=" . urlencode("Pesanan berhasil dikonfirmasi! Silahkan pantau status log kurir secara berkala.") . "';
        </script>
        ";
        exit();

    } catch (PDOException $e) {
        // Jika di tengah jalan ada baris kueri yang salah, batalkan semua data agar tidak korup
        $pdo->rollBack();
        header("Location: ../dashboard/checkout.php?status=error&msg=Gagal memproses transaksi: " . urlencode($e->getMessage()));
        exit();
    }
} else {
    header("Location: ../dashboard/catalog.php");
    exit();
}