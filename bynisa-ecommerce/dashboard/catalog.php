<?php
// dashboard/catalog.php

// 1. Hubungkan ke file konfigurasi utama
require_once '../config/database.php';
require_once '../config/functions.php';

// 2. Proteksi Akses Sesi Login
checkUserLogin();

// Base URL untuk jalur pemanggilan aset gambar/CSS
$base_url = "http://localhost/bynisa-ecommerce/";

// 3. AMBIL DATA KATEGORI DARI DATABASE
try {
    $stmt_cats = $pdo->query("SELECT * FROM categories ORDER BY name ASC");
    $categories = $stmt_cats->fetchAll();
} catch (PDOException $e) {
    $categories = [];
}

// 4. AMBIL DATA SEMUA PRODUK DARI DATABASE
try {
    $stmt_prods = $pdo->query("SELECT p.*, c.name as category_name FROM products p LEFT JOIN categories c ON p.category_id = c.id ORDER BY p.id DESC");
    $products = $stmt_prods->fetchAll();
} catch (PDOException $e) {
    $products = [];
}

// 5. DATA SIMULASI (SEEDER CACHED) - Otomatis aktif jika database masih kosong
if (empty($products)) {
    $products = [
        [
            'id' => 1, 'name' => 'Abaya Medina Jetblack Premium', 'price' => 450000, 
            'image' => 'abaya-black.jpg', 'category_name' => 'Abaya', 'created_at' => '2026-06-15 08:00:00'
        ],
        [
            'id' => 2, 'name' => 'Gamis Outer Silk Soft Nude', 'price' => 385000, 
            'image' => 'gamis-nude.jpg', 'category_name' => 'Gamis', 'created_at' => '2026-06-16 09:00:00'
        ],
        [
            'id' => 3, 'name' => 'Mukena Silk Workspace Pouch', 'price' => 299000, 
            'image' => 'mukena-velvet.jpg', 'category_name' => 'Mukena', 'created_at' => '2026-06-14 10:00:00'
        ],
        [
            'id' => 4, 'name' => 'Pashmina Silk Premium ByNisa', 'price' => 75000, 
            'image' => 'hijab-silk.jpg', 'category_name' => 'Kerudung', 'created_at' => '2026-06-17 07:00:00'
        ]
    ];
}
?>

<?php 
// Panggil Navigasi Atas Premium
include '../includes/header.php'; 
?>

<!-- KONTROL PANEL UTAMA KATALOG -->
<div class="width-container" style="padding-top: 140px; min-height: 90vh;">
    
    <div class="section-title-container" style="margin-bottom: 30px;">
        <h2 style="font-size: 2.4rem; font-weight: 800; letter-spacing: -1px;">Katalog Produk Pintar ✨</h2>
        <p style="color: var(--text-muted); margin-top: 4px;">Klik pada gambar atau nama produk untuk melihat spesifikasi detail kain.</p>
    </div>

    <!-- CONTROL BAR: LIVE SEARCH, FILTER & SORTING -->
    <div style="display: flex; flex-wrap: wrap; justify-content: space-between; align-items: center; gap: 20px; background: var(--bg-card); border: 1px solid var(--border-color); padding: 20px; border-radius: 12px; margin-bottom: 40px; box-shadow: var(--shadow-soft);">
        
        <!-- Kolom Live Search -->
        <div style="flex: 1; min-width: 280px;">
            <input type="text" id="catalogSearch" placeholder="🔍 Cari nama abaya, gamis, atau kerudung..." style="width: 100%; padding: 12px 16px; border: 1px solid var(--border-color); background: var(--bg-main); color: var(--text-main); border-radius: 8px; font-weight: 600; outline: none; transition: var(--transition-lux);">
        </div>

        <!-- Tombol Filter Kategori -->
        <div style="display: flex; flex-wrap: wrap; gap: 8px;" id="categoryFilterGroup">
            <button class="btn-filter-pill active" data-category="all">Semua Koleksi</button>
            <button class="btn-filter-pill" data-category="Abaya">Abaya</button>
            <button class="btn-filter-pill" data-category="Gamis">Gamis</button>
            <button class="btn-filter-pill" data-category="Mukena">Mukena</button>
            <button class="btn-filter-pill" data-category="Kerudung">Kerudung</button>
        </div>

        <!-- Dropdown Sorting -->
        <div style="display: flex; align-items: center; gap: 10px;">
            <label style="font-size: 0.85rem; font-weight: 700; color: var(--text-muted); white-space: nowrap;">Urutkan:</label>
            <select id="catalogSort" style="padding: 11px 16px; border: 1px solid var(--border-color); background: var(--bg-main); color: var(--text-main); border-radius: 8px; font-weight: 600; cursor: pointer; outline: none;">
                <option value="latest">Terbaru & Populer</option>
                <option value="price-low">Harga: Rendah ke Tinggi</option>
                <option value="price-high">Harga: Tinggi ke Rendah</option>
            </select>
        </div>

    </div>

    <!-- GRID DISPLAY PRODUK KATALOG UTAMA -->
    <div class="product-grid" id="catalogGrid" style="margin-bottom: 80px;">
        
        <?php foreach ($products as $row): ?>
            <div class="product-card catalog-item" 
                 data-name="<?php echo strtolower(htmlspecialchars($row['name'])); ?>" 
                 data-category="<?php echo htmlspecialchars($row['category_name']); ?>" 
                 data-price="<?php echo $row['price']; ?>" 
                 data-date="<?php echo strtotime($row['created_at']); ?>">
                 
                <!-- Tombol Wishlist Melayang (stopPropagation agar saat diklik tidak ikut memicu link detail) -->
                <button class="wishlist-btn" onclick="event.preventDefault(); event.stopPropagation(); alert('Ditambahkan ke Wishlist!')">♥</button>
                
                <!-- UPGRADE LUX: Seluruh konten gambar & teks dibungkus link menuju detail.php -->
                <a href="detail.php?id=<?php echo $row['id']; ?>" style="text-decoration: none; color: inherit; display: block;">
                    <div class="product-img-box">
                        <img src="<?php echo $base_url; ?>assets/images/products/<?php echo htmlspecialchars($row['image']); ?>" alt="<?php echo htmlspecialchars($row['name']); ?>" onerror="this.src='https://placehold.co/400x500?text=ByNisa+Premium'">
                    </div>
                    <div class="product-info" style="padding-bottom: 10px;">
                        <span style="font-size: 0.75rem; background: var(--bg-hover); color: var(--text-muted); padding: 3px 8px; border-radius: 4px; font-weight: 700; display: inline-block; margin-bottom: 8px;"><?php echo htmlspecialchars($row['category_name']); ?></span>
                        <h4 style="margin-bottom: 6px; white-space: nowrap; overflow: hidden; text-overflow: ellipsis;"><?php echo htmlspecialchars($row['name']); ?></h4>
                        <div class="rating-stars">★ ★ ★ ★ ★ <span style="color:var(--text-muted); font-size:0.8rem;">(4.9)</span></div>
                        <div class="prod-price" style="margin-bottom: 5px;"><?php echo formatRupiah($row['price']); ?></div>
                    </div>
                </a>

                <!-- UPGRADE ACTION BUTTONS: Hanya "Beli" dan "+ Keranjang" di luar tag Anchor <a> -->
                <div style="padding: 0 25px 25px 25px; background: var(--bg-card);">
                    <div style="display: flex; gap: 10px;">
                        <!-- Tombol Beli (Instan ke Keranjang & Checkout) -->
                        <button onclick="buyNow(<?php echo $row['id']; ?>, '<?php echo htmlspecialchars($row['name']); ?>', <?php echo $row['price']; ?>, '<?php echo htmlspecialchars($row['image']); ?>')" class="btn-add-cart" style="flex: 1; background: transparent; color: var(--text-main); border: 2px solid var(--text-main);">Beli</button>
                        
                        <!-- Tombol + Keranjang (Keep di halaman) -->
                        <button onclick="addToCart(<?php echo $row['id']; ?>, '<?php echo htmlspecialchars($row['name']); ?>', <?php echo $row['price']; ?>, '<?php echo htmlspecialchars($row['image']); ?>')" class="btn-add-cart" style="flex: 1.4; background: var(--text-main); color: var(--bg-main); border: none;">+ Keranjang</button>
                    </div>
                </div>

            </div>
        <?php endforeach; ?>

    </div>

    <!-- Alert hasil kosong -->
    <div id="noProductAlert" style="display: none; text-align: center; padding: 60px 0; color: var(--text-muted);">
        <span style="font-size: 3rem;">🕊️</span>
        <h3 style="margin-top: 15px; font-weight: 700; color: var(--text-main);">Produk Tidak Ditemukan</h3>
        <p style="font-size: 0.9rem; margin-top: 4px;">Cobalah menggunakan kata kunci pencarian atau kategori busana yang lain.</p>
    </div>

</div>

<!-- ==========================================================================
     VANILLA JAVASCRIPT: THE BULLETPROOF LIVE FILTER & SORT ENGINE
     ========================================================================== -->
<script>
document.addEventListener('DOMContentLoaded', () => {
    const searchInput = document.getElementById('catalogSearch');
    const filterButtons = document.querySelectorAll('.btn-filter-pill');
    const sortSelect = document.getElementById('catalogSort');
    const catalogGrid = document.getElementById('catalogGrid');
    const items = Array.from(document.querySelectorAll('.catalog-item'));
    const noProductAlert = document.getElementById('noProductAlert');

    let currentSearch = '';
    let currentCategory = 'all';

    function filterCatalog() {
        let visibleCount = 0;
        items.forEach(item => {
            const name = item.getAttribute('data-name');
            const category = item.getAttribute('data-category');
            const matchesSearch = name.includes(currentSearch.toLowerCase());
            const matchesCategory = (currentCategory === 'all' || category === currentCategory);

            if (matchesSearch && matchesCategory) {
                item.style.display = 'block';
                visibleCount++;
            } else {
                item.style.display = 'none';
            }
        });
        noProductAlert.style.display = (visibleCount === 0) ? 'block' : 'none';
    }

    function sortCatalog() {
        const sortBy = sortSelect.value;
        const sortedItems = items.sort((a, b) => {
            if (sortBy === 'price-low') {
                return parseFloat(a.getAttribute('data-price')) - parseFloat(b.getAttribute('data-price'));
            } else if (sortBy === 'price-high') {
                return parseFloat(b.getAttribute('data-price')) - parseFloat(a.getAttribute('data-price'));
            } else {
                return parseInt(b.getAttribute('data-date')) - parseInt(a.getAttribute('data-date'));
            }
        });
        sortedItems.forEach(item => catalogGrid.appendChild(item));
    }

    searchInput.addEventListener('keyup', (e) => {
        currentSearch = e.target.value;
        filterCatalog();
    });

    filterButtons.forEach(btn => {
        btn.addEventListener('click', (e) => {
            filterButtons.forEach(b => b.classList.remove('active'));
            e.target.classList.add('active');
            currentCategory = e.target.getAttribute('data-category');
            filterCatalog();
        });
    });

    sortSelect.addEventListener('change', () => {
        sortCatalog();
    });
});

// FUNCTIONS PERSISTENT CART ENGINE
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

// UPGRADE LUX: Fungsi Tombol "Beli" Otomatis Tambah ke Keranjang & Redirect Langsung ke Halaman Keranjang
function buyNow(id, name, price, image) {
    let cart = JSON.parse(localStorage.getItem('bynisa_cart')) || [];
    let existingItem = cart.find(item => item.id === id);
    
    if (existingItem) {
        existingItem.quantity += 1;
    } else {
        cart.push({ id: id, name: name, price: price, image: image, quantity: 1 });
    }
    
    localStorage.setItem('bynisa_cart', JSON.stringify(cart));
    
    // LANGSUNG DIALIKHAKAN KE CHECKOUT TANPA LEWAT CART ATAU ALERT POPUP!
    window.location.href = 'checkout.php'; 
}
</script>

<style>
.btn-filter-pill {
    background: var(--bg-hover) !important;
    border: 1px solid var(--border-color) !important;
    color: var(--text-muted) !important;
    padding: 10px 18px !important;
    border-radius: 30px !important;
    font-weight: 700 !important;
    font-size: 0.85rem !important;
    cursor: pointer;
    transition: var(--transition-lux) !important;
}
.btn-filter-pill.active, .btn-filter-pill:hover {
    background: var(--text-main) !important;
    color: var(--bg-main) !important;
    border-color: var(--text-main) !important;
}
</style>

<?php 
include '../includes/footer.php'; 
?>