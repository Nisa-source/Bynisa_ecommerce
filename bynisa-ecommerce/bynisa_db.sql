CREATE DATABASE IF NOT EXISTS bynisa_db;
USE bynisa_db;

-- 1. TABEL ADMIN (Terisolasi dari user biasa)
CREATE TABLE admins (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL UNIQUE,
    email VARCHAR(100) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- 2. TABEL USER (Customer)
CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    phone VARCHAR(15) NOT NULL,
    affiliate_code VARCHAR(50) NOT NULL UNIQUE,
    coins_reward INT DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- 3. TABEL KATEGORI PRODUK
CREATE TABLE categories (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(50) NOT NULL UNIQUE,
    slug VARCHAR(50) NOT NULL UNIQUE
) ENGINE=InnoDB;

-- 4. TABEL INDUK PRODUK
CREATE TABLE products (
    id INT AUTO_INCREMENT PRIMARY KEY,
    category_id INT,
    name VARCHAR(150) NOT NULL,
    slug VARCHAR(150) NOT NULL UNIQUE,
    description TEXT,
    price DECIMAL(10, 2) NOT NULL,
    image VARCHAR(255) NOT NULL,
    is_trending TINYINT(1) DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (category_id) REFERENCES categories(id) ON DELETE SET NULL
) ENGINE=InnoDB;

-- 5. TABEL VARIAN PRODUK & STOK (Manajemen SKU Kontrol)
CREATE TABLE product_variants (
    id INT AUTO_INCREMENT PRIMARY KEY,
    product_id INT,
    sku VARCHAR(100) NOT NULL UNIQUE,
    size ENUM('S', 'M', 'L', 'XL', 'All Size') NOT NULL,
    stock INT NOT NULL DEFAULT 0,
    FOREIGN KEY (product_id) REFERENCES products(id) ON DELETE CASCADE
) ENGINE=InnoDB;

-- 6. TABEL TRANSAKSI (ORDERS)
CREATE TABLE orders (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT,
    invoice_number VARCHAR(50) NOT NULL UNIQUE,
    total_amount DECIMAL(10, 2) NOT NULL,
    payment_method ENUM('VA_BANK', 'QRIS', 'COD') NOT NULL,
    payment_status ENUM('Pending', 'Success', 'Failed') DEFAULT 'Pending',
    shipping_status ENUM('Pending', 'Packed', 'Shipped', 'Delivered') DEFAULT 'Pending',
    receipt_number VARCHAR(100) DEFAULT NULL, -- Nomor Resi Resmi dari Admin
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
) ENGINE=InnoDB;

-- 7. TABEL DETAIL ITEM TRANSAKSI
CREATE TABLE order_items (
    id INT AUTO_INCREMENT PRIMARY KEY,
    order_id INT,
    product_id INT,
    variant_id INT,
    quantity INT NOT NULL,
    price DECIMAL(10, 2) NOT NULL, -- Menyimpan harga saat dibeli (jika nanti harga produk naik)
    FOREIGN KEY (order_id) REFERENCES orders(id) ON DELETE CASCADE,
    FOREIGN KEY (product_id) REFERENCES products(id) ON DELETE SET NULL,
    FOREIGN KEY (variant_id) REFERENCES product_variants(id) ON DELETE SET NULL
) ENGINE=InnoDB;

-- 8. TABEL LOG PELACAKAN PAKET (Untuk Linimasa Real-time)
CREATE TABLE tracking_logs (
    id INT AUTO_INCREMENT PRIMARY KEY,
    order_id INT,
    status ENUM('Pending', 'Packed', 'Shipped', 'Delivered') NOT NULL,
    description TEXT NOT NULL, -- Contoh: "Paket sedang dikemas oleh admin" atau "Paket diserahkan ke kurir dengan Resi XXX"
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (order_id) REFERENCES orders(id) ON DELETE CASCADE
) ENGINE=InnoDB;

-- 9. TABEL KLAIM AFILIASI TIKTOK (Creator Hub)
CREATE TABLE affiliate_claims (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT,
    tiktok_video_url VARCHAR(255) NOT NULL,
    reward_coins_earned INT NOT NULL,
    status ENUM('Pending', 'Approved', 'Rejected') DEFAULT 'Pending',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
) ENGINE=InnoDB;

-- 10. TABEL TIKET MASALAH (Customer Service - Chat Basis)
CREATE TABLE tickets (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT,
    subject VARCHAR(150) NOT NULL,
    category ENUM('Pembayaran', 'Paket / Pengiriman') NOT NULL,
    status ENUM('Open', 'Closed') DEFAULT 'Open',
    rating INT DEFAULT NULL, -- Rating dari user (1-5) setelah tiket Closed
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
) ENGINE=InnoDB;

-- 11. TABEL PESAN DI DALAM TIKET (Saling balas antara User & Admin)
CREATE TABLE ticket_messages (
    id INT AUTO_INCREMENT PRIMARY KEY,
    ticket_id INT,
    sender_type ENUM('User', 'Admin') NOT NULL,
    message TEXT NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (ticket_id) REFERENCES tickets(id) ON DELETE CASCADE
) ENGINE=InnoDB;

-- 12. TABEL FEEDBACK & SARAN WEBSITE (Satu arah, satu balasan)
CREATE TABLE feedbacks (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT,
    message TEXT NOT NULL,
    admin_reply TEXT DEFAULT NULL,
    user_reaction ENUM('Sangat Puas', 'Tidak Puas') DEFAULT NULL, -- Reaksi tombol emoji setelah dibalas admin
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    replied_at TIMESTAMP NULL DEFAULT NULL,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
) ENGINE=InnoDB;

-- 1. Injeksi Data Kategori Resmi (Mendukung Kolom Slug Anda)
INSERT INTO `categories` (`id`, `name`, `slug`) VALUES
(1, 'Abaya', 'abaya'),
(2, 'Gamis', 'gamis'),
(3, 'Mukena', 'mukena'),
(4, 'Kerudung', 'kerudung')
ON DUPLICATE KEY UPDATE `name`=VALUES(`name`), `slug`=VALUES(`slug`);

-- 2. Injeksi Data Produk Resmi Sesuai Tipe Data Skema Asli Anda
INSERT INTO `products` (`id`, `category_id`, `name`, `slug`, `description`, `price`, `image`, `is_trending`) VALUES
(1, 1, 'Abaya Medina Jetblack Premium', 'abaya-medina-jetblack', 'Abaya eksklusif berbahan Sutra Arab murni. Serat kain super rapat, sangat jatuh, dingin di kulit, dan tidak menerawang. Dilengkapi dengan resleting depan ramah busui.', 450000.00, 'abaya-black.jpg', 1),
(2, 2, 'Gamis Outer Silk Soft Nude', 'gamis-outer-silk', 'Gamis modern dengan kombinasi outer ceruti premium. Memberikan kesan estetik, ramping, dan anggun untuk menghadiri acara formal maupun kasual.', 385000.00, 'gamis-nude.jpg', 0),
(3, 3, 'Mukena Silk Workspace Pouch', 'mukena-silk-workspace', 'Mukena travel-friendly dengan bahan satin silk premium yang sangat lembut. Dilengkapi pouch workspace compact anti-air yang muat masuk ke dalam tas jinjing harian Anda.', 299000.00, 'mukena-velvet.jpg', 1),
(4, 4, 'Pashmina Silk Premium ByNisa', 'pashmina-silk-premium', 'Pashmina mewah berkilau lembut yang sangat mudah dibentuk, tegak paripurna di dahi, dan tidak budek di telinga saat dikenakan sepanjang hari.', 75000.00, 'hijab-silk.jpg', 0)
ON DUPLICATE KEY UPDATE `name`=VALUES(`name`), `price`=VALUES(`price`), `image`=VALUES(`image`);

INSERT INTO `admins` (`id`, `username`, `email`, `password`, `created_at`) 
VALUES (1, 'admin', 'admin@bynisa.com', '$argon2id$v=19$m=1024,t=2,p=2$UTRKc2ZRb2Y1RHJ1WlNXQw$hoDTh0R+sQhL6bPrFjAn0ckoEpxqrdl1XumfSUPaIJY', NOW())
ON DUPLICATE KEY UPDATE `username`=`username`;
-- 💡 Catatan: Password di atas dideksripsikan menggunakan Bcrypt dari teks asli: admin321

ALTER TABLE `orders` ADD COLUMN `payment_proof` VARCHAR(255) DEFAULT NULL AFTER `receipt_number`;