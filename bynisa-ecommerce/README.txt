bynisa-ecommerce/
│
├── assets/
│   ├── css/
│   │   ├── variables.css      # Tema Notion: warna, font, dark/light mode setup
│   │   ├── style.css          # Styling global & Landing Page
│   │   ├── dashboard.css      # Styling khusus Customer Area
│   │   └── admin.css          # Styling khusus Command Center Admin
│   ├── js/
│   │   ├── app.js             # Script global (toggle dark mode, dll.)
│   │   ├── slider.js          # Logic Interactive Hero Slider (Vanilla JS)
│   │   ├── cart.js            # Logic Persistent Cart via LocalStorage
│   │   └── search.js          # Logic Live Search & Filter via Fetch API/AJAX
│   └── images/
│       ├── products/          # Tempat menyimpan foto produk yang diupload
│       └── banners/           # Banner promo/diskon abaya
│
├── config/
│   ├── database.php           # Koneksi database MySQL (Disarankan pakai PDO)
│   └── functions.php          # Fungsi bantuan global (format rupiah, anti-XSS, dll.)
│
├── core-admin/                # FOLDER ADMIN (Terisolasi total, nama folder bisa disamarkan)
│   ├── login.php              # Halaman login rahasia admin
│   ├── index.php              # Dashboard Overview (Keuangan & Trafik)
│   ├── inventory.php          # CRUD Manajemen Inventaris SKU
│   ├── orders.php             # Kontrol Operasional Resi & Pengiriman
│   ├── support.php            # Pusat Resolusi Masalah (CS & Feedback)
│   └── logout.php             # Proses logout admin
│
├── dashboard/                 # FOLDER USER (Customer Area - harus login)
│   ├── index.php              # Dashboard utama user
│   ├── catalog.php            # Katalog Produk Pintar
│   ├── checkout.php           # Proses Checkout & Payment Gateway Sandbox
│   ├── tracking.php           # Live Package Tracking (Timeline)
│   ├── creator-hub.php        # Fitur Salin Link Afiliasi & Klaim Koin TikTok
│   ├── support-ticket.php     # Sistem Tiket Masalah (Chat CS)
│   └── feedback.php           # Form Saran & Masukan Website
│
├── includes/                  # Komponen Reusable (Bisa dipanggil berulang kali)
│   ├── header.php             # Header publik & navigasi dasar
│   ├── footer.php             # Footer publik & info sosmed
│   ├── user-sidebar.php       # Navigasi samping ala Notion untuk user
│   ├── admin-sidebar.php      # Navigasi samping ala Notion untuk admin
│   └── cart-drawer.php        # Komponen keranjang geser dari kanan
│
├── process/                   # Backend Processor (PHP Murni tanpa UI)
│   ├── auth.php               # Memproses register, login, & logout user
│   ├── checkout-process.php   # Mengubah data LocalStorage menjadi baris database orders
│   ├── admin-action.php       # Memproses update SKU, input resi, & balas CS
│   └── user-action.php        # Memproses kirim chat CS, klaim afiliasi, & kirim saran
│
├── index.php                  # Halaman Publik Utama (Landing Page)
└── logout.php                 # Proses logout user publik

