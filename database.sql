-- Database Borcelle Adventure
-- Import file ini ke phpMyAdmin atau MySQL

CREATE DATABASE IF NOT EXISTS dbbrocelle CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE dbbrocelle;

-- Tabel Users
CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(100) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    phone VARCHAR(20),
    address TEXT,
    role ENUM('user', 'admin') DEFAULT 'user',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Tabel Categories
CREATE TABLE IF NOT EXISTS categories (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL UNIQUE,
    slug VARCHAR(100) NOT NULL UNIQUE,
    description TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Tabel Products
CREATE TABLE IF NOT EXISTS products (
    id INT AUTO_INCREMENT PRIMARY KEY,
    category_id INT NOT NULL,
    name VARCHAR(200) NOT NULL,
    slug VARCHAR(200) NOT NULL,
    description TEXT,
    price DECIMAL(10, 2) NOT NULL,
    price_unit VARCHAR(50) NOT NULL,
    image VARCHAR(255),
    stock INT DEFAULT 0,
    details JSON,
    status ENUM('active', 'inactive') DEFAULT 'active',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (category_id) REFERENCES categories(id) ON DELETE CASCADE,
    INDEX idx_category (category_id),
    INDEX idx_status (status)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Tabel Orders
CREATE TABLE IF NOT EXISTS orders (
    id INT AUTO_INCREMENT PRIMARY KEY,
    order_number VARCHAR(50) UNIQUE NOT NULL,
    user_id INT NOT NULL,
    total_amount DECIMAL(10, 2) NOT NULL,
    shipping_cost DECIMAL(10, 2) DEFAULT 0,
    payment_method VARCHAR(50),
    payment_status ENUM('pending', 'paid', 'failed', 'refunded') DEFAULT 'pending',
    order_status ENUM('pending', 'confirmed', 'processing', 'shipped', 'delivered', 'cancelled') DEFAULT 'pending',
    pickup_date DATE,
    return_date DATE,
    shipping_address TEXT,
    notes TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    INDEX idx_user (user_id),
    INDEX idx_order_number (order_number),
    INDEX idx_payment_status (payment_status)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Tabel Order Items
CREATE TABLE IF NOT EXISTS order_items (
    id INT AUTO_INCREMENT PRIMARY KEY,
    order_id INT NOT NULL,
    product_id INT NOT NULL,
    quantity INT NOT NULL,
    price DECIMAL(10, 2) NOT NULL,
    subtotal DECIMAL(10, 2) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (order_id) REFERENCES orders(id) ON DELETE CASCADE,
    FOREIGN KEY (product_id) REFERENCES products(id) ON DELETE CASCADE,
    INDEX idx_order (order_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Tabel Payments
CREATE TABLE IF NOT EXISTS payments (
    id INT AUTO_INCREMENT PRIMARY KEY,
    order_id INT NOT NULL,
    payment_method VARCHAR(50) NOT NULL,
    amount DECIMAL(10, 2) NOT NULL,
    status ENUM('pending', 'paid', 'failed', 'refunded') DEFAULT 'pending',
    transaction_id VARCHAR(100),
    payment_proof VARCHAR(255),
    paid_at TIMESTAMP NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (order_id) REFERENCES orders(id) ON DELETE CASCADE,
    INDEX idx_order (order_id),
    INDEX idx_status (status)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Insert Default Admin
INSERT INTO users (name, email, password, role) VALUES
('Admin Borcelle', 'admin@borcelle.com', 'password', 'admin');
-- Password default: password

-- Insert Categories
INSERT INTO categories (name, slug, description) VALUES
('Rekomendasi', 'rekomendasi', 'Produk rekomendasi terbaik'),
('Tenda', 'tenda', 'Berbagai jenis tenda untuk camping'),
('Sleeping Bag', 'sleeping-bag', 'Sleeping bag untuk tidur nyaman'),
('Carrier', 'carrier', 'Tas carrier untuk hiking'),
('Headlamp', 'headlamp', 'Headlamp untuk aktivitas malam'),
('Hammock', 'hammock', 'Hammock untuk relaksasi'),
('Fly Sheet', 'fly-sheet', 'Fly sheet untuk perlindungan tambahan'),
('Sepatu', 'sepatu', 'Sepatu tracking dan hiking'),
('Tracking Pole', 'tracking-pole', 'Trekking pole untuk pendakian'),
('Kursi Portable', 'kursi-portable', 'Kursi portable untuk camping'),
('Cooking Set', 'cooking-set', 'Peralatan masak lengkap'),
('Kompor', 'kompor', 'Kompor portable'),
('Gas', 'gas', 'Tabung gas untuk kompor'),
('Matras', 'matras', 'Matras tidur portabel');

-- Insert Products
INSERT INTO products (category_id, name, slug, description, price, price_unit, image, stock, details) VALUES
(2, 'Tenda NSM Expedition 6', 'tenda-nsm-expedition-6', 'Tenda berkualitas tinggi untuk ekspedisi dengan kapasitas 6 orang. Tahan cuaca ekstrem dan mudah dipasang.', 99000, 'jam', '/Brocelle/assets/images/products/tenda_nsm_expedition_6.png', 5, '["Kapasitas: 6 orang", "Material: Waterproof polyester", "Dimensi: 300x300x180 cm", "Berat: 8.5 kg", "Tahan angin hingga 60 km/jam"]'),
(2, 'Tenda Borneo Expedition 4', 'tenda-borneo-expedition-4', 'Tenda dome dengan kapasitas 4 orang, cocok untuk camping keluarga.', 50000, '2 jam', '/Brocelle/assets/images/products/tenda_borneo_expedition_4.png', 8, '["Kapasitas: 4 orang", "Material: Nylon tahan air", "Dimensi: 240x240x150 cm", "Berat: 5.2 kg"]'),
(2, 'Tenda GO pro Expedition 4', 'tenda-go-pro-expedition-4', 'Tenda profesional untuk petualangan outdoor dengan fitur lengkap.', 50000, '34 jam', '/Brocelle/assets/images/products/tenda_gopro_expedition_4.png', 6, '["Kapasitas: 4 orang", "Material: High-grade polyester", "Dimensi: 250x250x160 cm", "Berat: 6 kg"]'),
(3, 'Sleeping Bag Model Mummy', 'sleeping-bag-model-mummy', 'Sleeping bag model mummy dengan isolasi termal yang baik untuk cuaca dingin.', 8000, '24 jam', '/Brocelle/assets/images/products/sleeping_bag_mummy.png', 15, '["Material: Polyester fill", "Suhu nyaman: -5°C hingga 15°C", "Berat: 1.2 kg", "Dimensi: 220x80 cm"]'),
(4, 'Carrier 45L', 'carrier-45l', 'Tas carrier 45 liter dengan sistem suspensi yang nyaman untuk hiking.', 15000, '24 jam', '/Brocelle/assets/images/products/carrier_45l.png', 10, '["Kapasitas: 45L", "Material: Nylon", "Sistem suspensi: Adjustable", "Berat: 1.8 kg"]'),
(4, 'Carrier 60L', 'carrier-60l', 'Tas carrier 60 liter untuk perjalanan multi-hari dengan fitur lengkap.', 20000, '24 jam', '/Brocelle/assets/images/products/carrier_60l.png', 8, '["Kapasitas: 60L", "Material: Polyester", "Rain cover included", "Berat: 2.2 kg"]'),
(5, 'Head Lamp', 'head-lamp', 'Headlamp LED dengan berbagai mode pencahayaan untuk aktivitas malam.', 5000, '24 jam', '/Brocelle/assets/images/products/headlamp.png', 20, '["LED: 3 mode (low, medium, high)", "Baterai: 3x AAA", "Jangkauan: 50-100 meter", "Waterproof: IPX4"]'),
(6, 'Hammock', 'hammock', 'Hammock portabel dengan tali pengikat untuk relaksasi di alam.', 5000, '24 jam', '/Brocelle/assets/images/hammock.png', 12, '["Material: Nylon parachute", "Kapasitas: 2 orang", "Berat: 0.5 kg", "Dimensi: 300x200 cm"]'),
(7, 'Fly Sheet', 'fly-sheet', 'Fly sheet tahan air untuk perlindungan tambahan tenda.', 10000, '24 jam', '/Brocelle/assets/images/flysheet.png', 10, '["Material: Waterproof polyester", "Dimensi: 300x300 cm", "Berat: 1.5 kg", "UV protection"]'),
(8, 'Sepatu Tracking', 'sepatu-tracking', 'Sepatu tracking dengan grip yang kuat untuk medan terjal.', 34000, '24 jam', '/Brocelle/assets/images/products/sepatu_tracking.jpg', 15, '["Material: Leather & mesh", "Sole: Vibram", "Waterproof", "Ukuran: 38-45"]'),
(9, 'Tracking Pole', 'tracking-pole', 'Trekking pole aluminium dengan sistem anti-shock.', 15000, '24 jam', '/Brocelle/assets/images/products/tracking_pole.jpg', 18, '["Material: Aluminum alloy", "Panjang: 65-135 cm (adjustable)", "Berat: 280g per pole", "Anti-shock system"]'),
(10, 'Kursi Portable', 'kursi-portable', 'Kursi portable yang ringan dan mudah dibawa untuk camping.', 15000, '24 jam', '/Brocelle/assets/images/products/kursi_portable.jpg', 14, '["Material: Aluminum alloy", "Dimensi: 35x35x58 cm", "Berat: 900g", "Kapasitas: 120 kg"]'),
(11, 'Cooking Set', 'cooking-set', 'Set peralatan masak lengkap untuk kebutuhan camping.', 10000, '24 jam', '/Brocelle/assets/images/products/cooking_set.jpg', 16, '["Material: Anodized aluminum", "Non-stick coating", "Komponen: Panci, wajan, mangkuk, sendok", "Berat: 1.2 kg"]'),
(12, 'Kompor', 'kompor', 'Kompor portable dengan sistem piezo ignition.', 10000, '24 jam', '/Brocelle/assets/images/products/kompor.jpg', 12, '["Material: Stainless steel & aluminum", "Bahan bakar: Butane/propane", "Daya: 3000W", "Piezo ignition"]'),
(13, 'Gas', 'gas', 'Tabung gas untuk kompor portable.', 5000, '24 jam', '/Brocelle/assets/images/products/gas.jpg', 30, '["Kapasitas: 230g", "Bahan bakar: Butane/propane mix", "Kompatibel dengan kompor screw-type"]'),
(14, 'Matras', 'matras', 'Matras tidur portabel dengan isolasi yang baik.', 5000, '24 jam', '/Brocelle/assets/images/products/matras.jpg', 20, '["Material: Foam & PVC", "Dimensi: 200x60 cm", "Berat: 0.8 kg", "Tebal: 1.5 cm"]');
