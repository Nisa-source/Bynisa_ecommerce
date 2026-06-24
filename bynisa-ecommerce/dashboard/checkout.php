<?php
// dashboard/checkout.php
require_once '../config/database.php';
require_once '../config/functions.php';

// Proteksi Sesi Login
checkUserLogin();

$base_url = "http://localhost/bynisa-ecommerce/"; 
?>

<?php include '../includes/header.php'; ?>

<div class="width-container" style="padding-top: 140px; min-height: 90vh; margin-bottom: 60px;">
    
    <div class="section-title-container" style="margin-bottom: 35px;">
        <h2 style="font-size: 2.2rem; font-weight: 800; letter-spacing: -0.8px;">Konfirmasi Pembayaran (Sandbox) 💳</h2>
        <p style="color: var(--text-muted); margin-top: 4px;">Selesaikan pengisian data alamat untuk membuat simulasi nomor invoice pesanan abaya Anda.</p>
    </div>

    <!-- Layout Dua Kolom: Form Pengiriman Kiri, Detail Invoice Kanan -->
    <form action="../process/checkout-process.php" method="POST" id="checkoutForm" style="display: grid; grid-template-columns: 1.6fr 1.1fr; gap: 40px; align-items: flex-start;">
        
        <!-- SISI KIRI: INPUT DATA PENGIRIMAN & METODE -->
        <div style="display: flex; flex-direction: column; gap: 25px;">
            
            <!-- Blok Alamat -->
            <div style="background: var(--bg-card); border: 1px solid var(--border-color); padding: 30px; border-radius: 16px; box-shadow: var(--shadow-soft);">
                <h3 style="font-size: 1.15rem; font-weight: 800; margin-bottom: 20px; border-bottom: 1px solid var(--border-color); padding-bottom: 10px;">📋 Informasi Pengiriman</h3>
                
                <div style="margin-bottom: 15px;">
                    <label style="display:block; font-size:0.85rem; font-weight:700; color:var(--text-muted); margin-bottom:6px;">Alamat Lengkap Rumah</label>
                    <textarea name="address" required placeholder="Contoh: Jl. Pondok Petir, No. 42, RT 02/RW 03, Bojongsari, Depok" style="width: 100%; height: 100px; padding: 12px; border: 1px solid var(--border-color); background: var(--bg-main); color: var(--text-main); border-radius: 8px; font-weight: 600; outline: none; font-family:inherit; resize: none;"></textarea>
                </div>

                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 15px;">
                    <div>
                        <label style="display:block; font-size:0.85rem; font-weight:700; color:var(--text-muted); margin-bottom:6px;">Opsi Jasa Kurir</label>
                        <select name="courier" required style="width: 100%; padding: 12px; border: 1px solid var(--border-color); background: var(--bg-main); color: var(--text-main); border-radius: 8px; font-weight: 600; cursor: pointer; outline: none;">
                            <option value="JNE">JNE Express Premium (Rp 15.000)</option>
                            <option value="J&T">J&T Aesthetic Eco (Rp 12.000)</option>
                            <option value="SICEPAT">SiCepat Workspace Speed (Rp 14.000)</option>
                        </select>
                    </div>
                    <div>
                        <label style="display:block; font-size:0.85rem; font-weight:700; color:var(--text-muted); margin-bottom:6px;">Metode Pembayaran Sandbox</label>
                        <select name="payment_method" required style="width: 100%; padding: 12px; border: 1px solid var(--border-color); background: var(--bg-main); color: var(--text-main); border-radius: 8px; font-weight: 600; cursor: pointer; outline: none;">
                            <option value="VA_BANK">Simulasi Virtual Account Bank</option>
                            <option value="QRIS">Simulasi QRIS Otomatis</option>
                            <option value="COD">COD (Cash On Delivery)</option>
                        </select>
                    </div>
                </div>
            </div>

        </div>

        <!-- SISI KANAN: RINGKASAN DATA BELANJA LOCALSTORAGE -->
        <div style="background: var(--bg-card); border: 1px solid var(--border-color); padding: 30px; border-radius: 16px; box-shadow: var(--shadow-soft);">
            <h3 style="font-size: 1.15rem; font-weight: 800; border-bottom: 1px solid var(--border-color); padding-bottom: 15px; margin-bottom: 20px;">Daftar Pesanan</h3>
            
            <!-- Wadah list item belanja ringkas -->
            <div id="checkoutItemsList" style="display: flex; flex-direction: column; gap: 15px; max-height: 240px; overflow-y: auto; margin-bottom: 20px; padding-right: 5px;">
                <!-- Disuntikkan lewat JS -->
            </div>

            <div style="border-top: 1px solid var(--border-color); padding-top: 15px;">
                <div style="display: flex; justify-content: space-between; font-size: 1.25rem; font-weight: 800; color: var(--text-main);">
                    <span>Total Bayar</span>
                    <span id="checkoutTotalText">Rp 0</span>
                </div>
            </div>

            <!-- Input tersembunyi (Hidden Input) untuk mengirim data JSON LocalStorage ke Backend PHP -->
            <input type="hidden" name="cart_json" id="cartJsonInput">

            <button type="submit" style="width: 100%; background: var(--text-main); color: var(--bg-main); border: none; padding: 15px; border-radius: 10px; font-weight: 700; font-size: 1rem; margin-top: 25px; cursor: pointer; transition: var(--transition-lux);">
                Konfirmasi Pesanan Saya 🚀
            </button>
        </div>

    </form>
</div>

<!-- ==========================================================================
     CHECKOUT INVOICE LOCALSTORAGE STATE SYNCHRONIZER
     ========================================================================== -->
<script>
document.addEventListener('DOMContentLoaded', () => {
    const listContainer = document.getElementById('checkoutItemsList');
    const totalText = document.getElementById('checkoutTotalText');
    const jsonInput = document.getElementById('cartJsonInput');

    // Ambil data belanja lokal browser
    let cart = JSON.parse(localStorage.getItem('bynisa_cart')) || [];

    // Jika mencoba akses langsung checkout padahal keranjang kosong, tendang balik
    if (cart.length === 0) {
        alert("Keranjang belanja Anda kosong!");
        window.location.href = 'catalog.php';
        return;
    }

    // Masukkan data JSON keranjang ke input hidden agar bisa dibaca $_POST PHP nantinya
    jsonInput.value = JSON.stringify(cart);

    let totalBill = 0;

    // Render data ringkas item belanjaan ke sisi kanan layar
    cart.forEach(item => {
        const subtotal = item.price * item.quantity;
        totalBill += subtotal;

        const row = document.createElement('div');
        row.style.cssText = "display: flex; justify-content: space-between; align-items: center; font-size: 0.9rem; color: var(--text-main);";
        row.innerHTML = `
            <div style="max-width: 70%;">
                <span style="font-weight: 700;">${item.quantity}x</span> ${item.name}
            </div>
            <span style="font-weight: 600; color: var(--text-muted);">Rp ${subtotal.toLocaleString('id-ID')}</span>
        `;
        listContainer.appendChild(row);
    });

    // Tampilkan total tagihan akhir belanja
    totalText.innerText = `Rp ${totalBill.toLocaleString('id-ID')}`;
});
</script>

<?php include '../includes/footer.php'; ?>