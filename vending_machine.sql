-- ============================================================
-- DATABASE: Vending Machine POS System
-- Praktikum Pemrograman Website - CodeIgniter 4
-- ============================================================

CREATE DATABASE IF NOT EXISTS `vending_machine_db`
    CHARACTER SET utf8mb4
    COLLATE utf8mb4_unicode_ci;

USE `vending_machine_db`;

-- ============================================================
-- TABEL: products
-- Menyimpan data produk yang dijual di vending machine
-- ============================================================
CREATE TABLE `products` (
    `id`         INT(11)        NOT NULL AUTO_INCREMENT,
    `name`       VARCHAR(100)   NOT NULL COMMENT 'Nama produk',
    `price`      DECIMAL(10,2)  NOT NULL COMMENT 'Harga produk',
    `stock`      INT(11)        NOT NULL DEFAULT 0 COMMENT 'Jumlah stok tersedia',
    `image`      VARCHAR(255)   NULL     COMMENT 'Path gambar produk (opsional)',
    `created_at` DATETIME       NULL,
    `updated_at` DATETIME       NULL,
    PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================================
-- TABEL: carts
-- Menyimpan sesi keranjang belanja
-- ============================================================
CREATE TABLE `carts` (
    `id`         INT(11)   NOT NULL AUTO_INCREMENT,
    `session_id` VARCHAR(128) NOT NULL COMMENT 'Identifikasi sesi pengguna',
    `status`     ENUM('active','completed','cancelled') NOT NULL DEFAULT 'active',
    `created_at` DATETIME  NULL,
    `updated_at` DATETIME  NULL,
    PRIMARY KEY (`id`),
    INDEX `idx_session` (`session_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================================
-- TABEL: cart_items
-- Menyimpan item-item dalam keranjang (relasi ke products & carts)
-- ============================================================
CREATE TABLE `cart_items` (
    `id`         INT(11)       NOT NULL AUTO_INCREMENT,
    `cart_id`    INT(11)       NOT NULL COMMENT 'FK ke tabel carts',
    `product_id` INT(11)       NOT NULL COMMENT 'FK ke tabel products',
    `qty`        INT(11)       NOT NULL DEFAULT 1 COMMENT 'Jumlah item',
    `price`      DECIMAL(10,2) NOT NULL COMMENT 'Harga saat ditambahkan ke keranjang',
    `created_at` DATETIME      NULL,
    `updated_at` DATETIME      NULL,
    PRIMARY KEY (`id`),
    -- Foreign Key: cart_items -> carts
    CONSTRAINT `fk_cart_items_cart`
        FOREIGN KEY (`cart_id`) REFERENCES `carts`(`id`)
        ON DELETE CASCADE ON UPDATE CASCADE,
    -- Foreign Key: cart_items -> products
    CONSTRAINT `fk_cart_items_product`
        FOREIGN KEY (`product_id`) REFERENCES `products`(`id`)
        ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================================
-- DATA AWAL (SEED): Produk contoh untuk demo
-- ============================================================
INSERT INTO `products` (`name`, `price`, `stock`, `created_at`, `updated_at`) VALUES
('Aqua 600ml',       3000.00,  50, NOW(), NOW()),
('Teh Botol Sosro',  5000.00,  30, NOW(), NOW()),
('Coca-Cola 330ml',  8000.00,  25, NOW(), NOW()),
('Sprite 330ml',     8000.00,  25, NOW(), NOW()),
('Pocari Sweat',    10000.00,  20, NOW(), NOW()),
('Indomie Goreng',   4000.00,  40, NOW(), NOW()),
('Chitato Original', 7000.00,  35, NOW(), NOW()),
('Oreo Original',    6000.00,  45, NOW(), NOW()),
('Kopiko 78°C',      5000.00,  30, NOW(), NOW()),
('RedBull 250ml',   15000.00,  15, NOW(), NOW()),
('Tango Wafer',      4500.00,  50, NOW(), NOW()),
('Silverqueen Mini', 9000.00,  20, NOW(), NOW());