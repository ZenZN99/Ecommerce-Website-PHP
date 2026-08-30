-- =====================================================
-- Zen Store - Database Schema
-- =====================================================

CREATE DATABASE IF NOT EXISTS zen_store CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE zen_store;

-- -------------------------
-- Users table
-- -------------------------
CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    full_name VARCHAR(150) NOT NULL,
    email VARCHAR(150) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    role ENUM('customer','admin') DEFAULT 'customer',
    phone VARCHAR(30) DEFAULT NULL,
    address VARCHAR(255) DEFAULT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- -------------------------
-- Categories table
-- -------------------------
CREATE TABLE categories (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    slug VARCHAR(120) NOT NULL UNIQUE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- -------------------------
-- Products table
-- -------------------------
CREATE TABLE products (
    id INT AUTO_INCREMENT PRIMARY KEY,
    category_id INT DEFAULT NULL,
    name VARCHAR(200) NOT NULL,
    slug VARCHAR(220) NOT NULL UNIQUE,
    description TEXT,
    price DECIMAL(10,2) NOT NULL,
    old_price DECIMAL(10,2) DEFAULT NULL,
    stock INT DEFAULT 0,
    image VARCHAR(255) DEFAULT 'no-image.png',
    is_featured TINYINT(1) DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (category_id) REFERENCES categories(id) ON DELETE SET NULL
) ENGINE=InnoDB;

-- -------------------------
-- Orders table
-- -------------------------
CREATE TABLE orders (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    full_name VARCHAR(150) NOT NULL,
    phone VARCHAR(30) NOT NULL,
    address VARCHAR(255) NOT NULL,
    total DECIMAL(10,2) NOT NULL,
    status ENUM('pending','processing','shipped','completed','cancelled') DEFAULT 'pending',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
) ENGINE=InnoDB;

-- -------------------------
-- Order items table
-- -------------------------
CREATE TABLE order_items (
    id INT AUTO_INCREMENT PRIMARY KEY,
    order_id INT NOT NULL,
    product_id INT NOT NULL,
    product_name VARCHAR(200) NOT NULL,
    price DECIMAL(10,2) NOT NULL,
    quantity INT NOT NULL,
    FOREIGN KEY (order_id) REFERENCES orders(id) ON DELETE CASCADE,
    FOREIGN KEY (product_id) REFERENCES products(id) ON DELETE CASCADE
) ENGINE=InnoDB;

-- -------------------------
-- Sample data
-- -------------------------
INSERT INTO categories (name, slug) VALUES
('Electronics', 'electronics'),
('Fashion', 'fashion'),
('Home & Living', 'home-living'),
('Beauty', 'beauty');

INSERT INTO products (category_id, name, slug, description, price, old_price, stock, image, is_featured) VALUES
(1, 'Wireless Headphones', 'wireless-headphones', 'Premium noise-cancelling wireless headphones with 30h battery life.', 89.99, 129.99, 25, 'headphones.jpg', 1),
(1, 'Smart Watch Pro', 'smart-watch-pro', 'Track your fitness, sleep and notifications on the go.', 149.00, 199.00, 15, 'smartwatch.jpg', 1),
(2, 'Classic Leather Jacket', 'classic-leather-jacket', 'Genuine leather jacket, timeless design for every season.', 120.00, NULL, 10, 'jacket.jpg', 1),
(3, 'Minimalist Table Lamp', 'minimalist-table-lamp', 'Soft ambient lighting for your workspace or bedroom.', 34.50, 45.00, 40, 'lamp.jpg', 0),
(4, 'Organic Face Serum', 'organic-face-serum', 'Hydrating serum with vitamin C for glowing skin.', 22.00, NULL, 60, 'serum.jpg', 1),
(2, 'Running Sneakers', 'running-sneakers', 'Lightweight breathable sneakers built for performance.', 75.00, 95.00, 30, 'sneakers.jpg', 0),
(1, 'Portable Bluetooth Speaker', 'bluetooth-speaker', 'Compact speaker with rich bass and 12h playtime.', 45.00, NULL, 50, 'speaker.jpg', 0),
(3, 'Ceramic Vase Set', 'ceramic-vase-set', 'Set of 3 handmade ceramic vases for home decor.', 38.00, NULL, 20, 'vase.jpg', 0);

-- To create the FIRST admin account:
-- 1) Register a normal account from register.php on the site.
-- 2) Then run the line below in phpMyAdmin/MySQL (replace the email):
--    UPDATE users SET role = 'admin' WHERE email = 'your-email@example.com';
