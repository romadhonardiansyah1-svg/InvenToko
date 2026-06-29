-- ============================================================
-- DATABASE: Sistem Manajemen Inventaris dan Penjualan UMKM
-- Dibuat untuk UAS Praktikum Pemrograman Web
-- ============================================================

-- Buat Database
CREATE DATABASE IF NOT EXISTS db_inventaris_umkm
CHARACTER SET utf8mb4
COLLATE utf8mb4_general_ci;

USE db_inventaris_umkm;

-- ============================================================
-- TABEL 1: users — Data Admin/Pengguna
-- ============================================================
CREATE TABLE IF NOT EXISTS users (
    id INT(11) AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    username VARCHAR(50) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- ============================================================
-- TABEL 2: products — Data Produk
-- ============================================================
CREATE TABLE IF NOT EXISTS products (
    id INT(11) AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(150) NOT NULL,
    category VARCHAR(100) NOT NULL,
    buy_price DECIMAL(12,2) NOT NULL DEFAULT 0,
    sell_price DECIMAL(12,2) NOT NULL DEFAULT 0,
    stock INT(11) NOT NULL DEFAULT 0,
    unit VARCHAR(30) DEFAULT 'pcs',
    description TEXT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- ============================================================
-- TABEL 3: stock_in — Data Stok Masuk
-- ============================================================
CREATE TABLE IF NOT EXISTS stock_in (
    id INT(11) AUTO_INCREMENT PRIMARY KEY,
    product_id INT(11) NOT NULL,
    quantity INT(11) NOT NULL,
    date DATE NOT NULL,
    note VARCHAR(255) NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (product_id) REFERENCES products(id) ON DELETE CASCADE
) ENGINE=InnoDB;

-- ============================================================
-- TABEL 4: stock_out — Data Stok Keluar
-- ============================================================
CREATE TABLE IF NOT EXISTS stock_out (
    id INT(11) AUTO_INCREMENT PRIMARY KEY,
    product_id INT(11) NOT NULL,
    quantity INT(11) NOT NULL,
    date DATE NOT NULL,
    note VARCHAR(255) NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (product_id) REFERENCES products(id) ON DELETE CASCADE
) ENGINE=InnoDB;

-- ============================================================
-- TABEL 5: sales — Data Transaksi Penjualan (Header)
-- ============================================================
CREATE TABLE IF NOT EXISTS sales (
    id INT(11) AUTO_INCREMENT PRIMARY KEY,
    invoice_number VARCHAR(50) NOT NULL UNIQUE,
    date DATETIME NOT NULL,
    total_amount DECIMAL(15,2) NOT NULL DEFAULT 0,
    customer_name VARCHAR(100) DEFAULT 'Umum',
    note VARCHAR(255) NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- ============================================================
-- TABEL 6: sale_details — Detail Item Transaksi
-- ============================================================
CREATE TABLE IF NOT EXISTS sale_details (
    id INT(11) AUTO_INCREMENT PRIMARY KEY,
    sale_id INT(11) NOT NULL,
    product_id INT(11) NOT NULL,
    quantity INT(11) NOT NULL,
    price DECIMAL(12,2) NOT NULL,
    subtotal DECIMAL(15,2) NOT NULL,
    FOREIGN KEY (sale_id) REFERENCES sales(id) ON DELETE CASCADE,
    FOREIGN KEY (product_id) REFERENCES products(id) ON DELETE CASCADE
) ENGINE=InnoDB;

-- ============================================================
-- DATA AWAL: Admin Default
-- Username: admin | Password: admin123
-- ============================================================
INSERT INTO users (name, username, password) VALUES
('Administrator', 'admin', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi');
-- Catatan: hash di atas adalah bcrypt dari 'password'
-- Saat pertama kali dijalankan, gunakan script PHP berikut untuk generate hash yang benar:
-- echo password_hash('admin123', PASSWORD_DEFAULT);

-- ============================================================
-- DATA AWAL: Produk Dummy (10 produk)
-- ============================================================
INSERT INTO products (name, category, buy_price, sell_price, stock, unit, description) VALUES
('Kopi Arabika 250g', 'Minuman', 35000.00, 55000.00, 50, 'pcs', 'Kopi arabika premium dari Toraja'),
('Teh Hijau Organik', 'Minuman', 15000.00, 25000.00, 80, 'pcs', 'Teh hijau organik tanpa pengawet'),
('Keripik Singkong Pedas', 'Makanan', 8000.00, 15000.00, 100, 'pcs', 'Keripik singkong rasa pedas manis'),
('Sambal Terasi Bu Dar', 'Makanan', 12000.00, 22000.00, 60, 'botol', 'Sambal terasi khas rumahan'),
('Madu Hutan Asli 500ml', 'Minuman', 45000.00, 75000.00, 30, 'botol', 'Madu hutan asli tanpa campuran'),
('Gula Aren Cair 350ml', 'Bahan Baku', 18000.00, 30000.00, 45, 'botol', 'Gula aren cair premium'),
('Tepung Mocaf 1kg', 'Bahan Baku', 20000.00, 35000.00, 70, 'pcs', 'Tepung mocaf dari singkong fermentasi'),
('Abon Ikan Tuna', 'Makanan', 25000.00, 40000.00, 40, 'pcs', 'Abon ikan tuna tanpa MSG'),
('Sabun Herbal Sereh', 'Perawatan', 10000.00, 18000.00, 5, 'pcs', 'Sabun herbal alami aroma sereh'),
('Lilin Aromaterapi Lavender', 'Perawatan', 22000.00, 38000.00, 8, 'pcs', 'Lilin aromaterapi wangi lavender');

-- ============================================================
-- DATA AWAL: Stok Masuk Dummy
-- ============================================================
INSERT INTO stock_in (product_id, quantity, date, note) VALUES
(1, 50, '2026-05-25', 'Restok awal dari supplier Toraja'),
(2, 80, '2026-05-25', 'Pembelian dari petani lokal'),
(3, 100, '2026-05-26', 'Restok dari pengrajin'),
(5, 30, '2026-05-27', 'Pengambilan dari petani madu');

-- ============================================================
-- DATA AWAL: Transaksi Penjualan Dummy
-- ============================================================
INSERT INTO sales (invoice_number, date, total_amount, customer_name, note) VALUES
('INV-20260528-001', '2026-05-28 10:30:00', 130000.00, 'Ibu Sari', 'Pembelian rutin'),
('INV-20260529-001', '2026-05-29 14:15:00', 95000.00, 'Pak Budi', NULL),
('INV-20260530-001', '2026-05-30 09:00:00', 73000.00, 'Umum', NULL);

INSERT INTO sale_details (sale_id, product_id, quantity, price, subtotal) VALUES
(1, 1, 1, 55000.00, 55000.00),
(1, 5, 1, 75000.00, 75000.00),
(2, 3, 3, 15000.00, 45000.00),
(2, 4, 1, 22000.00, 22000.00),
(2, 2, 1, 25000.00, 25000.00),
(3, 6, 1, 30000.00, 30000.00),
(3, 7, 1, 35000.00, 35000.00),
(3, 10, 1, 38000.00, 38000.00);
