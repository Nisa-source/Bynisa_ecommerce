<?php
// dashboard/cart.php
require_once '../config/database.php';
require_once '../config/functions.php';

// Proteksi Sesi Keamanan Akses
checkUserLogin();

$base_url = "http://localhost/bynisa-ecommerce/"; 
?>

<?php include '../includes/header.php'; ?>

<!-- KONTAINER KERANJANG BELANJA -->
<div class="width-container" style="padding-top: 140px; min-height: 85vh;">
    
    <div class="section-title-container" style="margin-bottom: 35px;">
        <h2 style="font-size: 2.2rem; font-weight: 800; letter-spacing: -0.8px;">Keranjang Belanja Saya 🛒</h2>
        <p style="color: var(--text-muted); margin-top: 4px;">Periksa kembali daftar busana muslimah pilihan Anda sebelum melakukan proses pembayaran.</p>
    </div>

    <div style="display: grid; grid-template-columns: 2fr 1fr; gap: 30px; align-items: flex-start;" id="cartContentLayout">
        
        <!-- SISI KIRI: DAFTAR ITEM BARANG (DIRENDER OLEH JAVASCRIPT) -->
        <div id="cartItemsList" style="display: flex; flex-direction: column; gap: 20px;">
            <!-- Baris produk keranjang akan disuntikkan otomatis di sini -->
        </div>

        <!-- SISI KANAN: RINGKASAN TOTAL HARGA (ORDER SUMMARY) -->
        <div style="background: var(--bg-card); border: 1px solid var(--border-color); padding: 30px; border-radius: 16px; box-shadow: var(--shadow-soft);">
            <h3 style="font-size: 1.2rem; font-weight: 800; border-bottom: 1px solid var(--border-color); padding-bottom: 15px; margin-bottom: 20px;">Ringkasan Belanja</h3>
            
            <div style="display: flex; justify-content: space-between; margin-bottom: 12px; color: var(--text-muted); font-size: 0.95rem;">
                <span>Total Kuantitas</span>
                <span id="summaryQty" style="font-weight: 700; color: var(--text-main);">0 Barang</span>
            </div>
            
            <div style="display: flex; justify-content: space-between; font-size: 1.2rem; font-weight: 800; border-top: 1px dashed var(--border-color); padding-top: 15px; margin-top: 15px; color: var(--text-main);">
                <span>Total Harga</span>
                <span id="summaryTotal">Rp 0</span>
            </div>

            <!-- Tombol Lanjut ke Checkout -->
            <a href="checkout.php" style="display: block; text-align: center; text-decoration: none; background: var(--text-main); color: var(--bg-main); padding: 15px; border-radius: 10px; font-weight: 700; margin-top: 25px; font-size: 0.95rem; transition: var(--transition-lux);" id="btnCheckout">
                Lanjut ke Pembayaran 💳
            </a>
        </div>

    </div>

    <!-- Tampilan khusus jika keranjang kosong -->
    <div id="emptyCartView" style="display: none; text-align: center; padding: 80px 0; color: var(--text-muted);">
        <span style="font-size: 4rem;">🛒</span>
        <h3 style="margin-top: 20px; font-weight: 800; color: var(--text-main);">Keranjang Belanja Kosong</h3>
        <p style="font-size: 0.95rem; margin-top: 6px; margin-bottom: 25px;">Anda belum memasukkan produk busana apa pun ke dalam daftar belanjaan.</p>
        <a href="catalog.php" style="display: inline-block; background: var(--text-main); color: var(--bg-main); text-decoration: none; padding: 12px 24px; border-radius: 8px; font-weight: 700; font-size: 0.9rem;">Mulai Cari Produk</a>
    </div>

</div>

<!-- ==========================================================================
     LOCALSTORAGE RENDERING & STATE MANAGEMENT ENGINE
     ========================================================================== -->
<script>
document.addEventListener('DOMContentLoaded', () => {
    renderCart();
});

function renderCart() {
    const cartItemsList = document.getElementById('cartItemsList');
    const cartContentLayout = document.getElementById('cartContentLayout');
    const emptyCartView = document.getElementById('emptyCartView');
    
    // Ambil data dari LocalStorage
    let cart = JSON.parse(localStorage.getItem('bynisa_cart')) || [];

    // Jika keranjang kosong, sembunyikan layout utama dan tampilkan info kosong
    if (cart.length === 0) {
        cartContentLayout.style.display = 'none';
        emptyCartView.style.display = 'block';
        return;
    }

    cartContentLayout.style.display = 'grid';
    emptyCartView.style.display = 'none';
    cartItemsList.innerHTML = ''; // Kosongkan container sebelum diisi data terbaru

    let totalPrices = 0;
    let totalQty = 0;

    // Loop data array keranjang untuk diubah menjadi baris HTML
    cart.forEach((item, index) => {
        totalPrices += (item.price * item.quantity);
        totalQty += item.quantity;

        const itemRow = document.createElement('div');
        itemRow.style.cssText = "display: flex; align-items: center; justify-content: space-between; background: var(--bg-card); border: 1px solid var(--border-color); padding: 20px; border-radius: 12px; box-shadow: var(--shadow-soft);";
        
        itemRow.innerHTML = `
            <div style="display: flex; align-items: center; gap: 20px;">
                <div style="width: 80px; height: 100px; background: var(--bg-main); border-radius: 8px; overflow: hidden; border: 1px solid var(--border-color);">
                    <img src="${'<?php echo $base_url; ?>'}assets/images/products/${item.image}" style="width:100%; height:100%; object-fit:cover;" onerror="this.src='https://placehold.co/150x200?text=ByNisa'">
                </div>
                <div>
                    <h4 style="font-size: 1.1rem; font-weight: 700; color: var(--text-main); margin-bottom: 4px;">${item.name}</h4>
                    <span style="color: var(--text-muted); font-size: 0.9rem; font-weight: 700;">Rp ${item.price.toLocaleString('id-ID')}</span>
                </div>
            </div>
            
            <div style="display: flex; align-items: center; gap: 25px;">
                <!-- Kontrol Kuantitas Jumlah Barang -->
                <div style="display: flex; align-items: center; border: 1px solid var(--border-color); background: var(--bg-main); border-radius: 6px; overflow: hidden;">
                    <button onclick="changeQty(${item.id}, -1)" style="background: none; border: none; padding: 6px 12px; font-weight: 700; cursor: pointer; color: var(--text-main);">-</button>
                    <span style="padding: 0 10px; font-weight: 700; font-size: 0.9rem; color: var(--text-main); min-width: 25px; text-align: center;">${item.quantity}</span>
                    <button onclick="changeQty(${item.id}, 1)" style="background: none; border: none; padding: 6px 12px; font-weight: 700; cursor: pointer; color: var(--text-main);">+</button>
                </div>
                <!-- Tombol Hapus Permanen -->
                <button onclick="deleteItem(${item.id})" style="background: none; border: none; color: var(--danger-color); font-size: 1.2rem; cursor: pointer;" title="Hapus dari daftar">🗑️</button>
            </div>
        `;
        cartItemsList.appendChild(itemRow);
    });

    // Update nilai teks ringkasan harga di sisi kanan
    document.getElementById('summaryQty').innerText = `${totalQty} Barang`;
    document.getElementById('summaryTotal').innerText = `Rp ${totalPrices.toLocaleString('id-ID')}`;
}

// FUNGSI MERUBAH JUMLAH BARANG (+/-)
function changeQty(id, amount) {
    let cart = JSON.parse(localStorage.getItem('bynisa_cart')) || [];
    let item = cart.find(i => i.id === id);
    
    if (item) {
        item.quantity += amount;
        // Jika kuantitas dirunkan sampai 0, hapus otomatis produk tersebut
        if (item.quantity <= 0) {
            cart = cart.filter(i => i.id !== id);
        }
        localStorage.setItem('bynisa_cart', JSON.stringify(cart));
        renderCart();
    }
}

// FUNGSI HAPUS SATU BARIS ITEM
function deleteItem(id) {
    let cart = JSON.parse(localStorage.getItem('bynisa_cart')) || [];
    cart = cart.filter(item => item.id !== id);
    localStorage.setItem('bynisa_cart', JSON.stringify(cart));
    renderCart();
}
</script>

<?php include '../includes/footer.php'; ?>