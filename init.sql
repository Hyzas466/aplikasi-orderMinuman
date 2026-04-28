-- =============================================
-- SipOrder - Database Initialization
-- =============================================

USE siporder_db;

-- Table: menu_items (Daftar Menu Minuman)
CREATE TABLE IF NOT EXISTS menu_items (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    category ENUM('Kopi', 'Teh', 'Jus', 'Smoothie', 'Milkshake', 'Lainnya') NOT NULL DEFAULT 'Lainnya',
    price DECIMAL(10, 2) NOT NULL,
    description TEXT,
    image_url VARCHAR(255) DEFAULT NULL,
    is_available TINYINT(1) NOT NULL DEFAULT 1,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Table: orders (Daftar Pesanan)
CREATE TABLE IF NOT EXISTS orders (
    id INT AUTO_INCREMENT PRIMARY KEY,
    customer_name VARCHAR(100) NOT NULL,
    menu_item_id INT NOT NULL,
    quantity INT NOT NULL DEFAULT 1,
    size ENUM('Small', 'Medium', 'Large') NOT NULL DEFAULT 'Medium',
    ice_level ENUM('No Ice', 'Less Ice', 'Normal', 'Extra Ice') NOT NULL DEFAULT 'Normal',
    sugar_level ENUM('No Sugar', 'Less Sugar', 'Normal', 'Extra Sugar') NOT NULL DEFAULT 'Normal',
    notes TEXT,
    total_price DECIMAL(10, 2) NOT NULL,
    status ENUM('Pending', 'Processing', 'Completed', 'Cancelled') NOT NULL DEFAULT 'Pending',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (menu_item_id) REFERENCES menu_items(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- =============================================
-- Seed Data: Menu Minuman
-- =============================================
INSERT INTO menu_items (name, category, price, description, image_url, is_available) VALUES
('Espresso', 'Kopi', 18000.00, 'Kopi espresso murni dengan rasa bold dan intense', NULL, 1),
('Cappuccino', 'Kopi', 25000.00, 'Espresso dengan steamed milk dan foam lembut', NULL, 1),
('Caffe Latte', 'Kopi', 28000.00, 'Espresso dengan susu segar dan sedikit foam', NULL, 1),
('Americano', 'Kopi', 20000.00, 'Espresso dengan air panas, rasa clean dan bold', NULL, 1),
('Mocha Latte', 'Kopi', 32000.00, 'Perpaduan espresso, cokelat, dan susu yang creamy', NULL, 1),
('Matcha Latte', 'Teh', 30000.00, 'Teh matcha Jepang premium dengan susu segar', NULL, 1),
('Thai Tea', 'Teh', 22000.00, 'Teh Thailand klasik dengan creamer yang manis', NULL, 1),
('Lemon Tea', 'Teh', 18000.00, 'Teh segar dengan perasan lemon alami', NULL, 1),
('Orange Juice', 'Jus', 25000.00, 'Jus jeruk segar tanpa pengawet', NULL, 1),
('Mango Juice', 'Jus', 27000.00, 'Jus mangga manis dari buah pilihan', NULL, 1),
('Strawberry Smoothie', 'Smoothie', 30000.00, 'Smoothie strawberry segar dengan yogurt', NULL, 1),
('Banana Smoothie', 'Smoothie', 28000.00, 'Smoothie pisang creamy dengan susu dan madu', NULL, 1),
('Chocolate Milkshake', 'Milkshake', 32000.00, 'Milkshake cokelat tebal dengan whipped cream', NULL, 1),
('Vanilla Milkshake', 'Milkshake', 30000.00, 'Milkshake vanilla klasik yang lembut', NULL, 1),
('Coconut Water', 'Lainnya', 15000.00, 'Air kelapa muda segar langsung dari buahnya', NULL, 1);

-- =============================================
-- Seed Data: Sample Orders
-- =============================================
INSERT INTO orders (customer_name, menu_item_id, quantity, size, ice_level, sugar_level, notes, total_price, status) VALUES
('Galih Rasyid', 3, 2, 'Large', 'Normal', 'Less Sugar', 'Topping boba', 56000.00, 'Completed'),
('Ahmad Faiz', 6, 1, 'Medium', 'Less Ice', 'Normal', '', 30000.00, 'Processing'),
('Siti Nurhaliza', 11, 1, 'Large', 'Normal', 'Extra Sugar', 'Extra whipped cream', 30000.00, 'Pending'),
('Budi Santoso', 1, 3, 'Small', 'No Ice', 'No Sugar', '', 54000.00, 'Completed'),
('Dewi Kartini', 13, 1, 'Medium', 'Normal', 'Normal', '', 32000.00, 'Processing');
