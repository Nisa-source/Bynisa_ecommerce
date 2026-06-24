<?php
// dashboard/index.php

// 1. Hubungkan ke file konfigurasi utama
require_once '../config/database.php';
require_once '../config/functions.php';

// 2. Proteksi Akses: Menendang user kembali ke halaman depan jika belum login
checkUserLogin();

// Trik path agar asset CSS & JS publik di luar folder dashboard tetap terpanggil aman
$base_url = "http://localhost/bynisa-ecommerce/"; 
?>

<?php 
// 3. Panggil Komponen Navigasi Atas (Navbar otomatis berubah menjadi versi belanja penuh)
include '../includes/header.php'; 
?>

<section class="premium-hero-container">
    
    <div class="hero-slide active" style="background-image: url('<?php echo $base_url; ?>assets/images/hero-abaya.png');">
        <div class="width-container">
            <div class="hero-content-wrapper">
                <span style="background: rgba(255,255,255,0.15); backdrop-filter:blur(5px); color:white; padding:6px 14px; border-radius:30px; font-size:0.75rem; font-weight:700; letter-spacing: 0.5px;">KOLEKSI MAHA KARYA</span>
                <h1>Keanggunan Murni<br>Abaya Medina Silk</h1>
                <p>Sentuhan material sutra arab premium pilihan yang super jatuh, sejuk, dan potongan khimar workspace yang simetris memancarkan pesona berwibawa.</p>
                <a href="catalog.php" class="btn-hero-cta">Belanja Sekarang 🛍️</a>
            </div>
        </div>
    </div>

    <div class="hero-slide" style="background-image: url('<?php echo $base_url; ?>assets/images/hero-hijab.png');">
        <div class="width-container">
            <div class="hero-content-wrapper">
                <span style="background: rgba(255,255,255,0.15); backdrop-filter:blur(5px); color:white; padding:6px 14px; border-radius:30px; font-size:0.75rem; font-weight:700; letter-spacing: 0.5px;">EKSKLUSIF WORKSPACE</span>
                <h1>Kemewahan Serat Alami<br>Koleksi Kerudung ByNisa</h1>
                <p>Sempurnakan produktivitas harian Anda dengan kenyamanan hijab bertekstur lembut, tegak paripurna di dahi, dan sangat mudah diatur.</p>
                <a href="catalog.php?category=kerudung" class="btn-hero-cta">Lihat Variasi Hijab</a>
            </div>
        </div>
    </div>

    <div class="hero-dots">
        <div class="h-dot active" data-hero-slide="0"></div>
        <div class="h-dot" data-hero-slide="1"></div>
    </div>
</section>

<div class="width-container section-padding" style="padding-top: 50px;">

    <div class="promo-banner-box">
        <div>
            <h3 style="font-weight: 800; font-size: 1.25rem; margin-bottom: 4px; letter-spacing: -0.3px;">Selamat Datang di Workspace Belanja, <?php echo htmlspecialchars($_SESSION['name']); ?>! ✨</h3>
            <p style="color: var(--text-muted); font-size: 0.9rem;">Akun Member Premium Anda telah aktif. Gunakan kode referral Anda di TikTok Menu untuk mengklaim koin loyalitas.</p>
        </div>
        <a href="creator-hub.php" style="background: var(--text-main); color: var(--bg-main); text-decoration:none; padding:12px 24px; border-radius:8px; font-weight:700; font-size:0.85rem; transition: var(--transition-lux);">Buka Creator Hub</a>
    </div>


    <section class="trending-card-slider">
        
        <div class="trending-item-slide active">
            <div class="trending-slide-content">
                <span style="background: var(--text-main); color: var(--bg-main); padding: 4px 12px; border-radius: 4px; font-size: 0.75rem; font-weight: 700; letter-spacing: 0.3px;">TRENDING MINGGU INI</span>
                <h2>Premium Abaya Medina Black</h2>
                <p>Potongan longgar minimalis khas timur tengah modern dipadukan dengan kenyamanan kain berpori udara tinggi. Solusi tampil modis sepanjang hari.</p>
                <button onclick="addToCart(1, 'Abaya Medina Black', 450000, 'trending-abaya.jpg')" class="btn-add-cart" style="display:inline-block; width:auto; padding:10px 25px;">+ Keranjang Belanja</button>
            </div>
            <div class="trending-slide-image-frame">
                <img src="<?php echo $base_url; ?>assets/images/products/trending-abaya.jpg" alt="Trending Abaya">
            </div>
        </div>

        <div class="trending-item-slide">
            <div class="trending-slide-content">
                <span style="background: var(--text-main); color: var(--bg-main); padding: 4px 12px; border-radius: 4px; font-size: 0.75rem; font-weight: 700; letter-spacing: 0.3px;">PALING DIMINATI</span>
                <h2>Mukena Travel Compact Velvet</h2>
                <p>Ibadah khusyuk di mana saja dengan kelengkapan pouch workspace anti-air super ringkas yang muat di dalam tas jinjing harian Anda.</p>
                <button onclick="addToCart(2, 'Mukena Travel Compact', 299000, 'trending-mukena.jpg')" class="btn-add-cart" style="display:inline-block; width:auto; padding:10px 25px;">+ Keranjang Belanja</button>
            </div>
            <div class="trending-slide-image-frame">
                <img src="<?php echo $base_url; ?>assets/images/products/trending-mukena.jpg" alt="Trending Mukena">
            </div>
        </div>

        <div class="trending-dots-container">
            <div class="t-dot active" data-trend-slide="0"></div>
            <div class="t-dot" data-trend-slide="1"></div>
        </div>
        
    </section>
    <div style="margin-bottom: 60px;"></div>


    <section id="katalog-rekomendasi" style="margin-bottom: 70px;">
        <div class="section-title-container">
            <h2>Koleksi Rekomendasi Untuk Anda ✨</h2>
            <p>Klik tombol spesifikasi untuk detail bahan pakaian atau masukkan langsung ke keranjang belanja Anda.</p>
        </div>

        <div class="product-grid">
            <div class="product-card">
                <button class="wishlist-btn" onclick="alert('Ditambahkan ke Wishlist!')">♥</button>
                <div class="product-img-box">
                    <img src="<?php echo $base_url; ?>assets/images/products/abaya-black.jpg" alt="Abaya Medina Black Jet">
                </div>
                <div class="product-info">
                    <h4>Abaya Medina Jetblack Premium</h4>
                    <div class="rating-stars">★ ★ ★ ★ ★ <span style="color:var(--text-muted); font-size:0.8rem;">(142 ulasan)</span></div>
                    <div class="prod-price">Rp 450.000</div>
                    
                    <div style="display: flex; gap: 10px;">
                        <a href="detail.php?id=1" class="btn-add-cart" style="flex:1; text-decoration:none;">Detail</a>
                        <button onclick="addToCart(1, 'Abaya Medina Jetblack', 450000, 'abaya-black.jpg')" class="btn-add-cart" style="flex:2; background:var(--text-main); color:var(--bg-main);">+ Keranjang</button>
                    </div>
                </div>
            </div>

            <div class="product-card">
                <button class="wishlist-btn" onclick="alert('Ditambahkan ke Wishlist!')">♥</button>
                <div class="product-img-box">
                    <img src="<?php echo $base_url; ?>assets/images/products/gamis-nude.jpg" alt="Gamis Outer Silk Nude">
                </div>
                <div class="product-info">
                    <h4>Gamis Outer Silk Soft Nude</h4>
                    <div class="rating-stars">★ ★ ★ ★ <span style="color:var(--text-muted); font-size:0.8rem;">(98 ulasan)</span></div>
                    <div class="prod-price">Rp 385.000</div>
                    
                    <div style="display: flex; gap: 10px;">
                        <a href="detail.php?id=2" class="btn-add-cart" style="flex:1; text-decoration:none;">Detail</a>
                        <button onclick="addToCart(3, 'Gamis Outer Silk Nude', 385000, 'gamis-nude.jpg')" class="btn-add-cart" style="flex:2; background:var(--text-main); color:var(--bg-main);">+ Keranjang</button>
                    </div>
                </div>
            </div>

            <div class="product-card">
                <button class="wishlist-btn" onclick="alert('Ditambahkan ke Wishlist!')">♥</button>
                <div class="product-img-box">
                    <img src="<?php echo $base_url; ?>assets/images/products/mukena-velvet.jpg" alt="Mukena Travel Velvet">
                </div>
                <div class="product-info">
                    <h4>Mukena Silk Workspace Pouch</h4>
                    <div class="rating-stars">★ ★ ★ ★ ★ <span style="color:var(--text-muted); font-size:0.8rem;">(210 ulasan)</span></div>
                    <div class="prod-price">Rp 299.000</div>
                    
                    <div style="display: flex; gap: 10px;">
                        <a href="detail.php?id=3" class="btn-add-cart" style="flex:1; text-decoration:none;">Detail</a>
                        <button onclick="addToCart(4, 'Mukena Silk Pouch', 299000, 'mukena-velvet.jpg')" class="btn-add-cart" style="flex:2; background:var(--text-main); color:var(--bg-main);">+ Keranjang</button>
                    </div>
                </div>
            </div>
        </div>
    </section>

</div>

<script>
function addToCart(id, name, price, image) {
    // 1. Ambil data keranjang lama dari LocalStorage browser, jika kosong buat array baru
    let cart = JSON.parse(localStorage.getItem('bynisa_cart')) || [];
    
    // 2. Cek apakah barang dengan ID & Nama yang sama sudah ada di dalam keranjang
    let existingItem = cart.find(item => item.id === id);
    
    if (existingItem) {
        // Jika sudah ada, cukup tambahkan kuantitasnya (+1)
        existingItem.quantity += 1;
    } else {
        // Jika belum ada, push data objek produk baru ke dalam array
        cart.push({
            id: id,
            name: name,
            price: price,
            image: image,
            quantity: 1
        });
    }
    
    // 3. Simpan kembali data array terbaru ke dalam LocalStorage
    localStorage.setItem('bynisa_cart', JSON.stringify(cart));
    
    // 4. Berikan feedback interaktif visual penanda sukses
    alert(`✨ Sukses! ${name} berhasil dimasukkan ke keranjang harian Anda.`);
}
</script>

<script>
document.addEventListener('DOMContentLoaded', () => {
    // ---- HERO SLIDER ----
    const hSlides = document.querySelectorAll('.hero-slide');
    const hDots = document.querySelectorAll('.h-dot');
    let hIdx = 0;

    function changeHeroSlide(idx) {
        hSlides.forEach(s => s.classList.remove('active'));
        hDots.forEach(d => d.classList.remove('active'));
        hSlides[idx].classList.add('active');
        hDots[idx].classList.add('active');
        hIdx = idx;
    }
    setInterval(() => { changeHeroSlide((hIdx + 1) % hSlides.length); }, 5000);
    hDots.forEach(d => {
        d.addEventListener('click', (e) => {
            changeHeroSlide(parseInt(e.target.getAttribute('data-hero-slide')));
        });
    });

    // ---- TRENDING SLIDER ----
    const tSlides = document.querySelectorAll('.trending-item-slide');
    const tDots = document.querySelectorAll('.t-dot');
    let tIdx = 0;

    function changeTrendSlide(idx) {
        tSlides.forEach(s => s.classList.remove('active'));
        tDots.forEach(d => d.classList.remove('active'));
        tSlides[idx].classList.add('active');
        tDots[idx].classList.add('active');
        tIdx = idx;
    }
    setInterval(() => { changeTrendSlide((tIdx + 1) % tSlides.length); }, 4500);
    tDots.forEach(d => {
        d.addEventListener('click', (e) => {
            changeTrendSlide(parseInt(e.target.getAttribute('data-trend-slide')));
        });
    });
});
</script>

<?php 
// 4. Panggil Komponen Kaki Web Publik
include '../includes/footer.php'; 
?>