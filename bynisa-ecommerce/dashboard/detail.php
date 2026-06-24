<?php
// dashboard/detail.php
require_once '../config/database.php';
require_once '../config/functions.php';

// Proteksi Sesi Login Akun
checkUserLogin();

$base_url = "http://localhost/bynisa-ecommerce/";

// Tangkap ID produk dari parameter URL halaman katalog
$product_id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

// 1. AMBIL DATA PRODUK SECARA SPESIFIK DARI DATABASE MYSQL
try {
    $stmt = $pdo->prepare("SELECT p.*, c.name as category_name FROM products p LEFT JOIN categories c ON p.category_id = c.id WHERE p.id = ?");
    $stmt->execute([$product_id]);
    $product = $stmt->fetch();
} catch (PDOException $e) {
    $product = null;
}

// 2. DETEKTOR SEEDER: Jika database masih kosong, gunakan array sampel agar demo tugas kuliah tidak kosong
if (!$product) {
    $samples = [
        1 => ['name' => 'Abaya Medina Jetblack Premium', 'price' => 450000, 'image' => 'abaya-black.jpg', 'category_name' => 'Abaya', 'desc' => 'Abaya eksklusif berbahan Sutra Arab murni. Serat kain super rapat, sangat jatuh, dingin di kulit, dan tidak menerawang. Dilengkapi dengan resleting depan ramah busui.'],
        2 => ['name' => 'Gamis Outer Silk Soft Nude', 'price' => 385000, 'image' => 'gamis-nude.jpg', 'category_name' => 'Gamis', 'desc' => 'Gamis modern dengan kombinasi outer ceruti premium. Memberikan kesan estetik, ramping, dan anggun untuk menghadiri acara formal maupun kasual.'],
        3 => ['name' => 'Mukena Silk Workspace Pouch', 'price' => 299000, 'image' => 'mukena-velvet.jpg', 'category_name' => 'Mukena', 'desc' => 'Mukena travel-friendly dengan bahan satin silk premium yang sangat lembut. Dilengkapi pouch workspace compact anti-air yang muat masuk ke dalam tas jinjing harian Anda.'],
        4 => ['name' => 'Pashmina Silk Premium ByNisa', 'price' => 75000, 'image' => 'hijab-silk.jpg', 'category_name' => 'Kerudung', 'desc' => 'Pashmina mewah berkilau lembut yang sangat mudah dibentuk, tegak paripurna di dahi, dan tidak budek di telinga saat dikenakan sepanjang hari.']
    ];
    $product = isset($samples[$product_id]) ? $samples[$product_id] : null;
}

// Jika ID ngawur atau produk benar-benar tidak ada di sistem
if (!$product) {
    header("Location: catalog.php?status=error&msg=Produk tidak ditemukan!");
    exit();
}
?>

<?php include '../includes/header.php'; ?>

<!-- KONTAINER AREA DETAIL PRODUK PREMIUM -->
<div class="width-container" style="padding-top: 140px; min-height: 85vh;">
    
    <!-- Tombol Kembali ke Katalog -->
    <a href="catalog.php" style="text-decoration: none; color: var(--text-muted); font-weight: 700; font-size: 0.9rem; display: inline-flex; align-items: center; gap: 8px; margin-bottom: 30px; transition: 0.2s;">
        ← Kembali ke Katalog Pintar
    </a>

    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(450px, 1fr)); gap: 50px; background: var(--bg-card); border: 1px solid var(--border-color); padding: 40px; border-radius: 16px; box-shadow: var(--shadow-soft);">
        
        <!-- Sisi Kiri: Foto Besar Produk -->
        <div style="width: 100%; height: 500px; background: var(--bg-main); border-radius: 12px; overflow: hidden; border: 1px solid var(--border-color);">
            <img src="<?php echo $base_url; ?>assets/images/products/<?php echo htmlspecialchars($product['image']); ?>" alt="Product Image" style="width: 100%; height: 100%; object-fit: cover;" onerror="this.src='https://placehold.co/500x600?text=ByNisa+Premium'">
        </div>

        <!-- Sisi Kanan: Detail Deskripsi Informasi dan Tombol Transaksi -->
        <div style="display: flex; flex-direction: column; justify-content: space-between;">
            <div>
                <span style="font-size: 0.8rem; background: var(--bg-hover); color: var(--text-muted); padding: 4px 12px; border-radius: 4px; font-weight: 700; display: inline-block; margin-bottom: 12px;"><?php echo htmlspecialchars($product['category_name']); ?></span>
                <h1 style="font-size: 2.4rem; font-weight: 800; letter-spacing: -1px; margin-bottom: 10px; color: var(--text-main);"><?php echo htmlspecialchars($product['name']); ?></h1>
                
                <div class="rating-stars" style="font-size: 14px; margin-bottom: 20px;">★ ★ ★ ★ ★ <span style="color:var(--text-muted); font-size:0.9rem;">(4.9 dari 5 Bintang Bawaan)</span></div>
                
                <!-- Harga -->
                <div style="font-size: 2rem; font-weight: 800; color: var(--text-main); margin-bottom: 25px; border-bottom: 1px solid var(--border-color); padding-bottom: 15px;">
                    <?php echo formatRupiah($product['price']); ?>
                </div>

                <!-- Deskripsi -->
                <h3 style="font-size: 1rem; font-weight: 700; margin-bottom: 8px;">Spesifikasi Produk 🕊️</h3>
                <p style="color: var(--text-muted); font-size: 0.95rem; line-height: 1.7; margin-bottom: 30px;">
                    <?php echo isset($product['desc']) ? htmlspecialchars($product['desc']) : htmlspecialchars($product['description']); ?>
                </p>
            </div>

            <!-- Panel Eksekusi Tombol Belanja Modern -->
            <div style="display: flex; gap: 15px; border-top: 1px solid var(--border-color); padding-top: 25px;">
                <!-- Tombol Instan Beli Langsung Menuju Checkout -->
                <button onclick="buyNow(<?php echo $product_id; ?>, '<?php echo htmlspecialchars($product['name']); ?>', <?php echo $product['price']; ?>, '<?php echo htmlspecialchars($product['image']); ?>')" style="flex: 1; padding: 16px; background: transparent; color: var(--text-main); border: 2px solid var(--text-main); border-radius: 12px; font-weight: 700; font-size: 1rem; cursor: pointer; transition: var(--transition-lux);">
                    Beli Sekarang Direct
                </button>
                
                <!-- Tombol Masuk Keranjang Harian -->
                <button onclick="addToCart(<?php echo $product_id; ?>, '<?php echo htmlspecialchars($product['name']); ?>', <?php echo $product['price']; ?>, '<?php echo htmlspecialchars($product['image']); ?>')" style="flex: 1.5; padding: 16px; background: var(--text-main); color: var(--bg-main); border: none; border-radius: 12px; font-weight: 700; font-size: 1rem; cursor: pointer; transition: var(--transition-lux);">
                    + Keranjang Belanja
                </button>
            </div>
        </div>

    </div>
</div>

<!-- JAVASCRIPT KONEKTIVITAS LOCALSTORAGE KEMBAR -->
<script>
function addToCart(id, name, price, image) {
    let cart = JSON.parse(localStorage.getItem('bynisa_cart')) || [];
    let existingItem = cart.find(item => item.id === id);
    if (existingItem) {
        existingItem.quantity += 1;
    } else {
        cart.push({ id: id, name: name, price: price, image: image, quantity: 1 });
    }
    localStorage.setItem('bynisa_cart', JSON.stringify(cart));
    alert(`✨ Sukses! ${name} dimasukkan ke keranjang.`);
}

function buyNow(id, name, price, image) {
    let cart = JSON.parse(localStorage.getItem('bynisa_cart')) || [];
    let existingItem = cart.find(item => item.id === id);
    if (existingItem) {
        existingItem.quantity += 1;
    } else {
        cart.push({ id: id, name: name, price: price, image: image, quantity: 1 });
    }
    localStorage.setItem('bynisa_cart', JSON.stringify(cart));
    window.location.href = 'checkout.php'; // Rute langsung mengunci halaman pembelian
}
</script>

<?php include '../includes/footer.php'; ?>