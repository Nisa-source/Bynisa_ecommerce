<?php
// index.php
include 'includes/header.php';
?>

<?php if (isset($_GET['status']) && isset($_GET['msg'])): ?>
    <div style="position: fixed; top: 100px; right: 30px; z-index: 9999; background: var(--bg-card); border-left: 4px solid <?php echo ($_GET['status'] === 'success') ? 'var(--success-color)' : 'var(--danger-color)'; ?>; padding: 18px 25px; border-radius: 8px; box-shadow: var(--shadow-lux); display: flex; align-items: center; gap: 12px; animation: slideUpEffect 0.4s ease;">
        <span style="font-size: 1.2rem;"><?php echo ($_GET['status'] === 'success') ? '✅' : '⚠️'; ?></span>
        <span style="font-size: 0.9rem; font-weight: 600; color: var(--text-main);"><?php echo htmlspecialchars($_GET['msg']); ?></span>
        <button onclick="this.parentElement.remove()" style="background:none; border:none; color:var(--text-muted); cursor:pointer; font-size:1.1rem; margin-left:10px;">&times;</button>
    </div>
<?php endif; ?>

<!-- 1. HIGH-END LARGE HERO SLIDER (Menggunakan File Gambar Fisik Penuh) -->
<section class="premium-hero-container">
    
    <!-- Slide 1 -->
    <div class="hero-slide active" style="background-image: url('<?php echo $base_url; ?>assets/images/hero-abaya.png');">
        <div class="width-container">
            <div class="hero-content-wrapper">
                <span style="background: rgba(255,255,255,0.15); backdrop-filter:blur(5px); color:white; padding:6px 14px; border-radius:30px; font-size:0.75rem; font-weight:700; letter-spacing: 0.5px;">KOLEKSI MAHA KARYA</span>
                <h1>Keanggunan Murni<br>Abaya Medina Silk</h1>
                <p>Sentuhan material sutra arab premium pilihan yang super jatuh, sejuk, dan potongan khimar workspace yang simetris memancarkan pesona berwibawa.</p>
                <button onclick="openAuthModal()" class="btn-hero-cta">Mulai Eksplorasi ✨</button>
            </div>
        </div>
    </div>

    <!-- Slide 2 -->
    <div class="hero-slide" style="background-image: url('<?php echo $base_url; ?>assets/images/hero-hijab.png');">
        <div class="width-container">
            <div class="hero-content-wrapper">
                <span style="background: rgba(255,255,255,0.15); backdrop-filter:blur(5px); color:white; padding:6px 14px; border-radius:30px; font-size:0.75rem; font-weight:700; letter-spacing: 0.5px;">EKSKLUSIF WORKSPACE</span>
                <h1>Kemewahan Serat Alami<br>Koleksi Kerudung ByNisa</h1>
                <p>Sempurnakan produktivitas harian Anda dengan kenyamanan hijab bertekstur lembut, tegak paripurna di dahi, dan sangat mudah diatur.</p>
                <button onclick="openAuthModal()" class="btn-hero-cta">Lihat Variasi Hijab</button>
            </div>
        </div>
    </div>

    <!-- Bintik Navigasi Slider Utama -->
    <div class="hero-dots">
        <div class="h-dot active" data-hero-slide="0"></div>
        <div class="h-dot" data-hero-slide="1"></div>
    </div>
</section>


<!-- AREA UTAMA CONTENT LANDING PAGE -->
<div class="width-container section-padding" style="padding-top: 50px;">

    <!-- 2. SPANDUK BANNER PROMO -->
    <div class="promo-banner-box">
        <div>
            <h3 style="font-weight: 800; font-size: 1.25rem; margin-bottom: 4px; letter-spacing: -0.3px;">Aktivasi Akun Member Eksklusif ByNisa 🏷️</h3>
            <p style="color: var(--text-muted); font-size: 0.9rem;">Dapatkan voucher potongan harga pertama sebesar 15% sekaligus akses langsung ke Creator Hub.</p>
        </div>
        <button onclick="openAuthModal()" style="background: var(--text-main); color: var(--bg-main); border:none; padding:12px 24px; border-radius:8px; cursor:pointer; font-weight:700; font-size:0.85rem; transition: var(--transition-lux);">Daftar Akun</button>
    </div>


    <!-- 3. TRENDING MINI CARD SLIDER (Perbaikan Letak Dots Sesuai Gambar 3) -->
    <section class="trending-card-slider">
        
        <!-- Item Slide Mini 1 -->
        <div class="trending-item-slide active">
            <div class="trending-slide-content">
                <span style="background: var(--text-main); color: var(--bg-main); padding: 4px 12px; border-radius: 4px; font-size: 0.75rem; font-weight: 700; letter-spacing: 0.3px;">TRENDING MINGGU INI</span>
                <h2>Premium Abaya Medina Black</h2>
                <p>Potongan longgar minimalis khas timur tengah modern dipadukan dengan kenyamanan kain berpori udara tinggi. Solusi tampil modis sepanjang hari.</p>
                <button onclick="openAuthModal()" class="btn-add-cart" style="display:inline-block; width:auto; padding:10px 25px;">Lihat Koleksi</button>
            </div>
            <div class="trending-slide-image-frame">
                <img src="<?php echo $base_url; ?>assets/images/products/trending-abaya.jpg" alt="Trending Abaya">
            </div>
        </div>

        <!-- Item Slide Mini 2 -->
        <div class="trending-item-slide">
            <div class="trending-slide-content">
                <span style="background: var(--text-main); color: var(--bg-main); padding: 4px 12px; border-radius: 4px; font-size: 0.75rem; font-weight: 700; letter-spacing: 0.3px;">PALING DIMINATI</span>
                <h2>Mukena Travel Compact Velvet</h2>
                <p>Ibadah khusyuk di mana saja dengan kelengkapan pouch workspace anti-air super ringkas yang muat di dalam tas jinjing harian Anda.</p>
                <button onclick="openAuthModal()" class="btn-add-cart" style="display:inline-block; width:auto; padding:10px 25px;">Jelajahi Produk</button>
            </div>
            <div class="trending-slide-image-frame">
                <img src="<?php echo $base_url; ?>assets/images/products/trending-mukena.jpg" alt="Trending Mukena">
            </div>
        </div>

        <!-- PERBAIKAN: Posisi Terkunci Horizontal di Dalam Tag Kontainer Utama (Tempat Tanda Centang) -->
        <div class="trending-dots-container">
            <div class="t-dot active" data-trend-slide="0"></div>
            <div class="t-dot" data-trend-slide="1"></div>
        </div>
        
    </section>
    <div style="margin-bottom: 60px;"></div>


    <!-- 4. ETALASE REKOMENDASI MINGGUAN (Menggunakan File Gambar Fisik Lengkap)[cite: 1, 2] -->
    <section id="katalog-rekomendasi" style="margin-bottom: 70px;">
        <div class="section-title-container">
            <h2>Rekomendasi Terbaik Minggu Ini ✨</h2>
            <p>Koleksi modestwear pilihan kurator terbaik ByNisa untuk menunjang aktivitas harian Anda.</p>
        </div>

        <div class="product-grid">
            <!-- Item 1 -->
            <div class="product-card">
                <button class="wishlist-btn" onclick="openAuthModal()">♥</button>
                <div class="product-img-box">
                    <img src="<?php echo $base_url; ?>assets/images/products/abaya-black.jpg" alt="Abaya Medina Black Jet">
                </div>
                <div class="product-info">
                    <h4>Abaya Medina Jetblack Premium</h4>
                    <div class="rating-stars">★ ★ ★ ★ ★ <span>(4.9 - 142 ulasan)</span></div>
                    <div class="prod-price">Rp 450.000</div>
                    <button onclick="openAuthModal()" class="btn-add-cart">Lihat Spesifikasi</button>
                </div>
            </div>

            <!-- Item 2 -->
            <div class="product-card">
                <button class="wishlist-btn" onclick="openAuthModal()">♥</button>
                <div class="product-img-box">
                    <img src="<?php echo $base_url; ?>assets/images/products/gamis-nude.jpg" alt="Gamis Outer Silk Nude">
                </div>
                <div class="product-info">
                    <h4>Gamis Outer Silk Soft Nude</h4>
                    <div class="rating-stars">★ ★ ★ ★ <span>(4.8 - 98 ulasan)</span></div>
                    <div class="prod-price">Rp 385.000</div>
                    <button onclick="openAuthModal()" class="btn-add-cart">Lihat Spesifikasi</button>
                </div>
            </div>

            <!-- Item 3 -->
            <div class="product-card">
                <button class="wishlist-btn" onclick="openAuthModal()">♥</button>
                <div class="product-img-box">
                    <img src="<?php echo $base_url; ?>assets/images/products/mukena-velvet.jpg" alt="Mukena Travel Velvet">
                </div>
                <div class="product-info">
                    <h4>Mukena Silk Workspace Pouch</h4>
                    <div class="rating-stars">★ ★ ★ ★ ★ <span>(5.0 - 210 ulasan)</span></div>
                    <div class="prod-price">Rp 299.000</div>
                    <button onclick="openAuthModal()" class="btn-add-cart">Lihat Spesifikasi</button>
                </div>
            </div>
        </div>
    </section>

    <!-- 5. SECTION FILOSOFI BRAND -->
    <section id="about-section" style="display: grid; grid-template-columns: 1.2fr 0.8fr; gap: 30px;">
        <div style="background: var(--bg-card); border:1px solid var(--border-color); padding:35px; border-radius:16px; box-shadow: var(--shadow-soft);">
            <h3 style="margin-bottom:14px; font-weight: 800; font-size:1.4rem; letter-spacing:-0.5px;">Filosofi Kesopanan Mulia 🕊️ – ByNisa</h3>
            <p style="color: var(--text-muted); font-size:0.95rem; line-height:1.6;">
                Kami percaya bahwa kesopanan berpakaian adalah cerminan dari kekuatan internal seorang wanita muslimah. ByNisa hadir meleburkan nilai syariat esensial dengan arsitektur workspace digital minimalis, menghasilkan mahakarya pakaian yang rapi, anggun, tegap, dan fungsional demi menyokong karir serta ibadah mulia Anda.
            </p>
        </div>
        <div style="background: var(--bg-card); border:1px solid var(--border-color); padding:35px; border-radius:16px; display:flex; flex-direction:column; justify-content:space-between; box-shadow: var(--shadow-soft);">
            <div>
                <h3 style="font-weight: 800; font-size:1.2rem; letter-spacing:-0.3px;">Pusat Bantuan Operasional</h3>
                <p style="color: var(--text-muted); font-size:0.9rem; margin-top:8px;">Butuh konfirmasi cepat seputar kecocokan ukuran lingkar dada kain abaya atau panduan transaksi harian?</p>
            </div>
            <a href="https://wa.me/6281234567890" target="_blank" style="background:#25D366; color:white; text-decoration:none; padding:14px; border-radius:10px; text-align:center; font-weight:700; font-size:0.9rem; margin-top:15px; display:block; transition:0.3s; box-shadow: 0 4px 12px rgba(37,211,102,0.3);">💬 Hubungi CS WhatsApp</a>
        </div>
    </section>

</div>

<!-- JENDELA POP-UP POP-UP AUTH GATE (MODAL WINDOW) -->
<!-- ==========================================================================
     5. JENDELA POP-UP AUTH GATE (MODAL WINDOW - CLEAN DATA-ATTRIBUTES)
     ========================================================================== */ -->
<div id="auth-modal" class="auth-overlay-modal">
    <div class="modal-content-box">
        <button onclick="closeAuthModal()" class="close-modal-btn">&times;</button>
        
        <div style="display:flex; border-bottom:1px solid var(--border-color); margin-bottom:25px;">
            <!-- Menggunakan data-target untuk menunjuk ID form tanpa inline JavaScript -->
            <button class="modal-tab-btn active" data-target="m-login">Masuk Akun</button>
            <button class="modal-tab-btn" data-target="m-reg">Daftar Baru</button>
        </div>

        <!-- Panel Form Login (Aktif di Awal) -->
        <div id="m-login" class="modal-tab-panel active">
            <form action="process/auth.php?action=login" method="POST">
                <div style="margin-bottom:18px;">
                    <label style="font-size:0.85rem; color:var(--text-muted); display:block; margin-bottom:6px; font-weight:600;">Alamat Email</label>
                    <input type="email" name="email" style="width:100%; padding:12px; border:1px solid var(--border-color); background:var(--bg-main); color:var(--text-main); border-radius:8px; outline:none;" required placeholder="nama@email.com">
                </div>
                <div style="margin-bottom:22px;">
                    <label style="font-size:0.85rem; color:var(--text-muted); display:block; margin-bottom:6px; font-weight:600;">Kata Sandi</label>
                    <input type="password" name="password" style="width:100%; padding:12px; border:1px solid var(--border-color); background:var(--bg-main); color:var(--text-main); border-radius:8px; outline:none;" required placeholder="••••••••">
                </div>
                <button type="submit" style="width:100%; padding:14px; background:var(--text-main); color:var(--bg-main); border:none; border-radius:8px; font-weight:700; cursor:pointer; font-size:0.9rem; transition:0.2s;">Masuk Ke Workspace</button>
            </form>
        </div>

        <!-- Panel Form Registrasi Member -->
        <div id="m-reg" class="modal-tab-panel">
            <form action="process/auth.php?action=register" method="POST">
                <div style="margin-bottom:14px;">
                    <label style="font-size:0.85rem; color:var(--text-muted); display:block; margin-bottom:4px; font-weight:600;">Nama Lengkap</label>
                    <input type="text" name="name" style="width:100%; padding:10px; border:1px solid var(--border-color); background:var(--bg-main); color:var(--text-main); border-radius:8px; outline:none;" required>
                </div>
                <div style="margin-bottom:14px;">
                    <label style="font-size:0.85rem; color:var(--text-muted); display:block; margin-bottom:4px; font-weight:600;">Email Aktif</label>
                    <input type="email" name="email" style="width:100%; padding:10px; border:1px solid var(--border-color); background:var(--bg-main); color:var(--text-main); border-radius:8px; outline:none;" required>
                </div>
                <div style="margin-bottom:14px;">
                    <label style="font-size:0.85rem; color:var(--text-muted); display:block; margin-bottom:4px; font-weight:600;">No WhatsApp</label>
                    <input type="text" name="phone" style="width:100%; padding:10px; border:1px solid var(--border-color); background:var(--bg-main); color:var(--text-main); border-radius:8px; outline:none;" required>
                </div>
                <div style="margin-bottom:20px;">
                    <label style="font-size:0.85rem; color:var(--text-muted); display:block; margin-bottom:4px; font-weight:600;">Kata Sandi</label>
                    <input type="password" name="password" style="width:100%; padding:10px; border:1px solid var(--border-color); background:var(--bg-main); color:var(--text-main); border-radius:8px; outline:none;" required>
                </div>
                <button type="submit" style="width:100%; padding:14px; background:var(--text-main); color:var(--bg-main); border:none; border-radius:8px; font-weight:700; cursor:pointer; font-size:0.9rem;">Daftarkan Akun Member</button>
            </form>
        </div>
    </div>
</div>

<!-- JAVASCRIPT ENGINE UNTUK MENGATUR KEDUA SLIDER -->
<script>
document.addEventListener('DOMContentLoaded', () => {
    // ---- LOGIKA SLIDER 1 (LARGE BACKGROUND HERO) ----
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

    // ---- LOGIKA SLIDER 2 (TRENDING MINI CARD SLIDER KANAN BAWAH) ----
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
include 'includes/footer.php';
?>