-- ============================================================
--  DATABASE: dberpkeripikrajungan
--  Sistem Informasi Manajemen UMKM Keripik Rajungan Khas Madura
--  Universitas Trunojoyo Madura - 2025
-- ============================================================

CREATE DATABASE IF NOT EXISTS `dberpkeripikrajungan`
  CHARACTER SET utf8mb4
  COLLATE utf8mb4_unicode_ci;

USE `dberpkeripikrajungan`;

-- ------------------------------------------------------------
-- 1. TABEL USERS
-- ------------------------------------------------------------
CREATE TABLE `users` (
  `user_id`       INT(11)      NOT NULL AUTO_INCREMENT,
  `nama`          VARCHAR(100) NOT NULL,
  `email`         VARCHAR(100) NOT NULL UNIQUE,
  `password_hash` VARCHAR(255) NOT NULL,
  `role`          ENUM('admin','produksi','penjualan','customer') NOT NULL DEFAULT 'customer',
  `created_at`    TIMESTAMP    NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at`    TIMESTAMP    NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`user_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ------------------------------------------------------------
-- 2. TABEL CUSTOMERS
-- ------------------------------------------------------------
CREATE TABLE `customers` (
  `customer_id` INT(11)      NOT NULL AUTO_INCREMENT,
  `user_id`     INT(11)      DEFAULT NULL,
  `alamat`      VARCHAR(255) DEFAULT NULL,
  `telepon`     VARCHAR(20)  DEFAULT NULL,
  PRIMARY KEY (`customer_id`),
  CONSTRAINT `fk_customers_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`user_id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ------------------------------------------------------------
-- 3. TABEL SUPPLIERS
-- ------------------------------------------------------------
CREATE TABLE `suppliers` (
  `supplier_id`    INT(11)      NOT NULL AUTO_INCREMENT,
  `nama_supplier`  VARCHAR(150) NOT NULL,
  `kontak`         VARCHAR(100) DEFAULT NULL,
  `alamat`         VARCHAR(255) DEFAULT NULL,
  PRIMARY KEY (`supplier_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ------------------------------------------------------------
-- 4. TABEL BAHAN_BAKU
-- ------------------------------------------------------------
CREATE TABLE `bahan_baku` (
  `bahan_id`    INT(11)      NOT NULL AUTO_INCREMENT,
  `nama_bahan`  VARCHAR(150) NOT NULL,
  `satuan`      VARCHAR(20)  NOT NULL,
  `jumlah`      INT(11)      NOT NULL DEFAULT 0,
  `harga`       INT(11)      NOT NULL DEFAULT 0,
  `supplier_id` INT(11)      DEFAULT NULL,
  `created_at`  TIMESTAMP    NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`bahan_id`),
  CONSTRAINT `fk_bahan_supplier` FOREIGN KEY (`supplier_id`) REFERENCES `suppliers` (`supplier_id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ------------------------------------------------------------
-- 5. TABEL PEMBELIAN_BAHAN (Header)
-- ------------------------------------------------------------
CREATE TABLE `pembelian_bahan` (
  `pembelian_id` INT(11) NOT NULL AUTO_INCREMENT,
  `supplier_id`  INT(11) DEFAULT NULL,
  `tanggal`      DATE    NOT NULL,
  `total`        INT(11) NOT NULL DEFAULT 0,
  `status`       ENUM('pending','diterima','ditolak') NOT NULL DEFAULT 'pending',
  PRIMARY KEY (`pembelian_id`),
  CONSTRAINT `fk_pembelian_supplier` FOREIGN KEY (`supplier_id`) REFERENCES `suppliers` (`supplier_id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ------------------------------------------------------------
-- 6. TABEL PEMBELIAN_BAHAN_DETAIL
-- ------------------------------------------------------------
CREATE TABLE `pembelian_bahan_detail` (
  `detail_id`    INT(11) NOT NULL AUTO_INCREMENT,
  `pembelian_id` INT(11) NOT NULL,
  `bahan_id`     INT(11) NOT NULL,
  `qty`          INT(11) NOT NULL DEFAULT 0,
  `harga_satuan` INT(11) NOT NULL DEFAULT 0,
  PRIMARY KEY (`detail_id`),
  CONSTRAINT `fk_pbdetail_pembelian` FOREIGN KEY (`pembelian_id`) REFERENCES `pembelian_bahan` (`pembelian_id`) ON DELETE CASCADE,
  CONSTRAINT `fk_pbdetail_bahan`     FOREIGN KEY (`bahan_id`)     REFERENCES `bahan_baku` (`bahan_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ------------------------------------------------------------
-- 7. TABEL PRODUCTS
-- ------------------------------------------------------------
CREATE TABLE `products` (
  `produk_id`   INT(11)      NOT NULL AUTO_INCREMENT,
  `nama_produk` VARCHAR(150) NOT NULL,
  `kategori`    VARCHAR(50)  DEFAULT NULL,
  `deskripsi`   TEXT         DEFAULT NULL,
  `harga`       INT(11)      NOT NULL DEFAULT 0,
  `stok`        INT(11)      NOT NULL DEFAULT 0,
  `created_at`  TIMESTAMP    NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`produk_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ------------------------------------------------------------
-- 8. TABEL PRODUKSI (Header)
-- ------------------------------------------------------------
CREATE TABLE `produksi` (
  `produksi_id`    INT(11) NOT NULL AUTO_INCREMENT,
  `tanggal`        DATE    NOT NULL,
  `hasil_produksi` INT(11) NOT NULL DEFAULT 0,
  `keterangan`     TEXT    DEFAULT NULL,
  `created_by`     INT(11) DEFAULT NULL,
  PRIMARY KEY (`produksi_id`),
  CONSTRAINT `fk_produksi_user` FOREIGN KEY (`created_by`) REFERENCES `users` (`user_id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ------------------------------------------------------------
-- 9. TABEL PRODUKSI_DETAIL
-- ------------------------------------------------------------
CREATE TABLE `produksi_detail` (
  `produksi_detail_id` INT(11) NOT NULL AUTO_INCREMENT,
  `produksi_id`        INT(11) NOT NULL,
  `bahan_id`           INT(11) NOT NULL,
  `qty`                INT(11) NOT NULL DEFAULT 0,
  PRIMARY KEY (`produksi_detail_id`),
  CONSTRAINT `fk_pddetail_produksi` FOREIGN KEY (`produksi_id`) REFERENCES `produksi` (`produksi_id`) ON DELETE CASCADE,
  CONSTRAINT `fk_pddetail_bahan`    FOREIGN KEY (`bahan_id`)    REFERENCES `bahan_baku` (`bahan_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ------------------------------------------------------------
-- 10. TABEL PESANAN (Header)
-- ------------------------------------------------------------
CREATE TABLE `pesanan` (
  `pesanan_id`   INT(11)      NOT NULL AUTO_INCREMENT,
  `customer_id`  INT(11)      DEFAULT NULL,
  `tanggal_pesan` DATE        NOT NULL,
  `total_harga`  INT(11)      NOT NULL DEFAULT 0,
  `status`       ENUM('menunggu','diproses','dikirim','selesai','dibatalkan') NOT NULL DEFAULT 'menunggu',
  `alamat_kirim` VARCHAR(255) DEFAULT NULL,
  PRIMARY KEY (`pesanan_id`),
  CONSTRAINT `fk_pesanan_customer` FOREIGN KEY (`customer_id`) REFERENCES `customers` (`customer_id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ------------------------------------------------------------
-- 11. TABEL PESANAN_DETAIL
-- ------------------------------------------------------------
CREATE TABLE `pesanan_detail` (
  `detail_id`  INT(11) NOT NULL AUTO_INCREMENT,
  `pesanan_id` INT(11) NOT NULL,
  `produk_id`  INT(11) NOT NULL,
  `jumlah`     INT(11) NOT NULL DEFAULT 1,
  `subtotal`   INT(11) NOT NULL DEFAULT 0,
  PRIMARY KEY (`detail_id`),
  CONSTRAINT `fk_pesdetail_pesanan` FOREIGN KEY (`pesanan_id`) REFERENCES `pesanan` (`pesanan_id`) ON DELETE CASCADE,
  CONSTRAINT `fk_pesdetail_produk`  FOREIGN KEY (`produk_id`)  REFERENCES `products` (`produk_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ------------------------------------------------------------
-- 12. TABEL PEMBAYARAN
-- ------------------------------------------------------------
CREATE TABLE `pembayaran` (
  `pembayaran_id` INT(11)      NOT NULL AUTO_INCREMENT,
  `pesanan_id`    INT(11)      NOT NULL,
  `tanggal_bayar` DATE         NOT NULL,
  `nominal`       INT(11)      NOT NULL DEFAULT 0,
  `metode`        VARCHAR(50)  DEFAULT NULL,
  `bukti`         VARCHAR(255) DEFAULT NULL,
  `status`        ENUM('pending','confirmed','rejected') NOT NULL DEFAULT 'pending',
  PRIMARY KEY (`pembayaran_id`),
  CONSTRAINT `fk_bayar_pesanan` FOREIGN KEY (`pesanan_id`) REFERENCES `pesanan` (`pesanan_id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ------------------------------------------------------------
-- 13. TABEL STOK_HISTORY
-- ------------------------------------------------------------
CREATE TABLE `stok_history` (
  `history_id`  INT(11)      NOT NULL AUTO_INCREMENT,
  `ref_type`    ENUM('produk','bahan') NOT NULL,
  `ref_id`      INT(11)      NOT NULL,
  `tipe`        ENUM('in','out') NOT NULL,
  `qty`         INT(11)      NOT NULL DEFAULT 0,
  `keterangan`  VARCHAR(255) DEFAULT NULL,
  `tanggal`     TIMESTAMP    NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`history_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ------------------------------------------------------------
-- 14. TABEL LAPORAN
-- ------------------------------------------------------------
CREATE TABLE `laporan` (
  `laporan_id`       INT(11)      NOT NULL AUTO_INCREMENT,
  `periode`          VARCHAR(20)  NOT NULL,
  `total_penjualan`  INT(11)      NOT NULL DEFAULT 0,
  `total_pengeluaran` INT(11)     NOT NULL DEFAULT 0,
  `laba`             INT(11)      NOT NULL DEFAULT 0,
  `tanggal_generate` TIMESTAMP    NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`laporan_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ------------------------------------------------------------
-- 14. TABEL KELUHAN
-- ------------------------------------------------------------
CREATE TABLE `keluhan` (
  `id` INT(11) AUTO_INCREMENT PRIMARY KEY,
  `user_id` INT(11) NULL,
  `nama` VARCHAR(100) NOT NULL,
  `email` VARCHAR(100) NOT NULL,
  `pesan` TEXT NOT NULL,
  `status` ENUM('baru', 'dibaca', 'dibalas') DEFAULT 'baru',
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
-- ============================================================
--  DATA SAMPLE / DUMMY
-- ============================================================

-- USERS (password: 'password123' di-hash bcrypt, di sini pakai placeholder)
INSERT INTO `users` (`nama`, `email`, `password_hash`, `role`) VALUES
('Admin Utama',         'admin@keripikrajungan.com',     '$2y$10$examplehashADMIN111111111111111111111111111111111111', 'admin'),
('Budi Santoso',        'produksi@keripikrajungan.com',  '$2y$10$examplehashPROD1111111111111111111111111111111111111', 'produksi'),
('Siti Aminah',         'penjualan@keripikrajungan.com', '$2y$10$examplehashSELL1111111111111111111111111111111111111', 'penjualan'),
('Eko Prasetyo',        'eko@gmail.com',                 '$2y$10$examplehashCUST1111111111111111111111111111111111111', 'customer'),
('Dewi Rahayu',         'dewi@gmail.com',                '$2y$10$examplehashCUST2222222222222222222222222222222222222', 'customer'),
('Agus Salim',          'agus@gmail.com',                '$2y$10$examplehashCUST3333333333333333333333333333333333333', 'customer');

-- CUSTOMERS
INSERT INTO `customers` (`user_id`, `alamat`, `telepon`) VALUES
(4, 'Jl. Raya Bangkalan No. 10, Bangkalan',   '081234567890'),
(5, 'Jl. Ahmad Yani No. 5, Pamekasan',         '082345678901'),
(6, 'Jl. Trunojoyo No. 3, Sumenep',            '083456789012');

-- SUPPLIERS
INSERT INTO `suppliers` (`nama_supplier`, `kontak`, `alamat`) VALUES
('CV. Bahan Sejahtera',  '0812-1111-2222 / bahan@example.com', 'Jl. Pelabuhan No. 1, Bangkalan'),
('UD. Rajungan Segar',   '0813-2222-3333 / rajungan@example.com', 'Jl. Pesisir No. 7, Sampang'),
('Toko Bumbu Nusantara', '0814-3333-4444 / bumbu@example.com',  'Jl. Pasar No. 15, Pamekasan');

-- BAHAN BAKU
INSERT INTO `bahan_baku` (`nama_bahan`, `satuan`, `jumlah`, `harga`, `supplier_id`) VALUES
('Rajungan Segar',   'kg',    250, 85000,  2),
('Tepung Tapioka',   'kg',     80, 12000,  1),
('Minyak Goreng',    'liter',  50, 18000,  1),
('Bawah Putih',      'kg',     30, 30000,  3),
('Garam',            'kg',     20,  5000,  3),
('Cabai Merah',      'kg',     15, 45000,  3),
('Daun Jeruk',       'gram',  500,  2000,  3),
('Bawang Merah',     'kg',     25, 35000,  3);

-- PRODUK
INSERT INTO `products` (`nama_produk`, `kategori`, `deskripsi`, `harga`, `stok`) VALUES
('Keripik Rajungan Original',      'Original', 'Keripik rajungan rasa original, gurih dan renyah khas Madura.',  25000, 150),
('Keripik Rajungan Pedas',         'Pedas',    'Keripik rajungan dengan cita rasa pedas menggugah selera.',      27000, 120),
('Keripik Rajungan Balado',        'Balado',   'Keripik rajungan bumbu balado khas Madura yang istimewa.',       28000, 100),
('Keripik Rajungan Barbeque',      'Barbeque', 'Keripik rajungan rasa barbeque smoky yang lezat.',               28000,  80),
('Keripik Rajungan Keju',          'Keju',     'Keripik rajungan topping keju susu yang creamy.',                29000,  75),
('Keripik Rajungan Rumput Laut',   'Rumput Laut','Keripik rajungan dengan taburan rumput laut premium.',         30000,  60);

ALTER TABLE `products` 
ADD COLUMN `gambar` VARCHAR(255) NULL 
AFTER `stok`;

UPDATE `products` SET `gambar` = 'original.png' WHERE `nama_produk` = 'Keripik Rajungan Original';
UPDATE `products` SET `gambar` = 'pedas.png'     WHERE `nama_produk` = 'Keripik Rajungan Pedas';
UPDATE `products` SET `gambar` = 'balado.png'    WHERE `nama_produk` = 'Keripik Rajungan Balado';
UPDATE `products` SET `gambar` = 'barbeque.png'  WHERE `nama_produk` = 'Keripik Rajungan Barbeque';
UPDATE `products` SET `gambar` = 'keju.png'      WHERE `nama_produk` = 'Keripik Rajungan Keju';
UPDATE `products` SET `gambar` = 'rumputlaut.png' WHERE `nama_produk` = 'Keripik Rajungan Rumput Laut';

-- PEMBELIAN BAHAN (Header)
INSERT INTO `pembelian_bahan` (`supplier_id`, `tanggal`, `total`, `status`) VALUES
(2, '2025-01-10', 4250000, 'diterima'),
(1, '2025-01-15', 1560000, 'diterima'),
(3, '2025-02-01', 1200000, 'diterima'),
(2, '2025-02-20', 3400000, 'diterima'),
(1, '2025-03-05',  960000, 'pending');

-- PEMBELIAN BAHAN DETAIL
INSERT INTO `pembelian_bahan_detail` (`pembelian_id`, `bahan_id`, `qty`, `harga_satuan`) VALUES
(1, 1, 50, 85000),
(2, 2, 80, 12000),
(2, 3, 30, 18000),
(3, 4, 20, 30000),
(3, 6, 10, 45000),
(3, 7, 500,  2000),
(4, 1, 40, 85000),
(5, 3, 20, 18000),
(5, 2, 40, 12000);

-- PRODUKSI (Header)
INSERT INTO `produksi` (`tanggal`, `hasil_produksi`, `keterangan`, `created_by`) VALUES
('2025-01-12', 200, 'Batch produksi pertama Januari - rasa Original',  2),
('2025-01-19', 180, 'Batch produksi kedua Januari - rasa Pedas',       2),
('2025-02-03', 250, 'Batch produksi pertama Februari - mix rasa',      2),
('2025-02-17', 220, 'Batch produksi kedua Februari - rasa Balado',     2),
('2025-03-01', 300, 'Batch produksi Maret - semua varian',             2);

-- PRODUKSI DETAIL
INSERT INTO `produksi_detail` (`produksi_id`, `bahan_id`, `qty`) VALUES
(1, 1, 30), (1, 2, 15), (1, 3, 10), (1, 4, 5),
(2, 1, 25), (2, 2, 12), (2, 3,  8), (2, 6, 4),
(3, 1, 35), (3, 2, 18), (3, 3, 12), (3, 4, 6), (3, 7, 100),
(4, 1, 30), (4, 2, 15), (4, 3, 10), (4, 8, 5),
(5, 1, 40), (5, 2, 20), (5, 3, 15), (5, 4, 8), (5, 6, 5);

-- PESANAN
INSERT INTO `pesanan` (`customer_id`, `tanggal_pesan`, `total_harga`, `status`, `alamat_kirim`) VALUES
(1, '2025-01-20', 107000, 'selesai',   'Jl. Raya Bangkalan No. 10, Bangkalan'),
(2, '2025-01-25',  55000, 'selesai',   'Jl. Ahmad Yani No. 5, Pamekasan'),
(3, '2025-02-05',  84000, 'dikirim',   'Jl. Trunojoyo No. 3, Sumenep'),
(1, '2025-02-14', 130000, 'diproses',  'Jl. Raya Bangkalan No. 10, Bangkalan'),
(2, '2025-03-01',  57000, 'menunggu',  'Jl. Ahmad Yani No. 5, Pamekasan'),
(3, '2025-03-03',  87000, 'menunggu',  'Jl. Trunojoyo No. 3, Sumenep');

-- PESANAN DETAIL
INSERT INTO `pesanan_detail` (`pesanan_id`, `produk_id`, `jumlah`, `subtotal`) VALUES
(1, 1, 2, 50000),
(1, 2, 1, 27000),
(1, 5, 1, 29000),  -- total 106000 (pembulatan contoh)
(2, 3, 1, 28000),
(2, 1, 1, 25000),  -- total 53000
(3, 2, 2, 54000),
(3, 4, 1, 28000),  -- total 82000
(4, 5, 2, 58000),
(4, 6, 2, 60000),  -- total 118000
(5, 1, 1, 25000),
(5, 4, 1, 28000),  -- total 53000
(6, 2, 1, 27000),
(6, 3, 2, 56000);  -- total 83000

-- PEMBAYARAN
INSERT INTO `pembayaran` (`pesanan_id`, `tanggal_bayar`, `nominal`, `metode`, `bukti`, `status`) VALUES
(1, '2025-01-20', 107000, 'Transfer Bank', 'bukti_001.jpg', 'confirmed'),
(2, '2025-01-25',  55000, 'E-Wallet',      'bukti_002.jpg', 'confirmed'),
(3, '2025-02-05',  84000, 'Transfer Bank', 'bukti_003.jpg', 'confirmed'),
(4, '2025-02-14', 130000, 'COD',           NULL,            'pending');

-- STOK HISTORY (contoh mutasi stok)
INSERT INTO `stok_history` (`ref_type`, `ref_id`, `tipe`, `qty`, `keterangan`, `tanggal`) VALUES
('bahan', 1, 'in',  50, 'Pembelian dari UD. Rajungan Segar',  '2025-01-10 08:00:00'),
('bahan', 2, 'in',  80, 'Pembelian dari CV. Bahan Sejahtera', '2025-01-15 09:00:00'),
('bahan', 1, 'out', 30, 'Dipakai produksi batch 1 Januari',  '2025-01-12 07:00:00'),
('bahan', 2, 'out', 15, 'Dipakai produksi batch 1 Januari',  '2025-01-12 07:00:00'),
('produk', 1, 'in', 200, 'Hasil produksi batch 1',           '2025-01-12 15:00:00'),
('produk', 2, 'in', 180, 'Hasil produksi batch 2',           '2025-01-19 15:00:00'),
('produk', 1, 'out', 2, 'Penjualan pesanan #1',              '2025-01-20 10:00:00'),
('produk', 2, 'out', 1, 'Penjualan pesanan #1',              '2025-01-20 10:00:00');

-- LAPORAN
INSERT INTO `laporan` (`periode`, `total_penjualan`, `total_pengeluaran`, `laba`, `tanggal_generate`) VALUES
('01-2025', 1850000, 1200000, 650000, '2025-01-31 23:59:00'),
('02-2025', 3200000, 1850000, 1350000, '2025-02-28 23:59:00');


-- ============================================================
--  SELESAI
-- ============================================================
