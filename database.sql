-- E-Commerce Database Schema
-- ShopFlipkart - Complete MySQL Database

-- Create Database
CREATE DATABASE IF NOT EXISTS shopflipkart;
USE shopflipkart;

-- Drop existing tables in correct order
DROP TABLE IF EXISTS order_items;
DROP TABLE IF EXISTS orders;
DROP TABLE IF EXISTS cart;
DROP TABLE IF EXISTS wishlist;
DROP TABLE IF EXISTS reviews;
DROP TABLE IF EXISTS products;
DROP TABLE IF EXISTS categories;
DROP TABLE IF EXISTS users;
DROP TABLE IF EXISTS admins;

-- Admins Table
CREATE TABLE admins (
    id INT PRIMARY KEY AUTO_INCREMENT,
    username VARCHAR(50) UNIQUE NOT NULL,
    email VARCHAR(100) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    name VARCHAR(100) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- Users Table
CREATE TABLE users (
    id INT PRIMARY KEY AUTO_INCREMENT,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(100) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    phone VARCHAR(20),
    address TEXT,
    city VARCHAR(50),
    state VARCHAR(50),
    pincode VARCHAR(10),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- Categories Table
CREATE TABLE categories (
    id INT PRIMARY KEY AUTO_INCREMENT,
    name VARCHAR(100) NOT NULL,
    slug VARCHAR(100) UNIQUE NOT NULL,
    description TEXT,
    image VARCHAR(255),
    status ENUM('active', 'inactive') DEFAULT 'active',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- Products Table
CREATE TABLE products (
    id INT PRIMARY KEY AUTO_INCREMENT,
    category_id INT NOT NULL,
    name VARCHAR(200) NOT NULL,
    slug VARCHAR(200) UNIQUE NOT NULL,
    description TEXT,
    original_price DECIMAL(10,2) NOT NULL,
    selling_price DECIMAL(10,2) NOT NULL,
    image VARCHAR(255),
    images JSON,
    stock INT DEFAULT 0,
    brand VARCHAR(100),
    status ENUM('active', 'inactive') DEFAULT 'active',
    featured ENUM('0', '1') DEFAULT '0',
    rating DECIMAL(3,2) DEFAULT 0,
    review_count INT DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (category_id) REFERENCES categories(id) ON DELETE CASCADE
) ENGINE=InnoDB;

-- Cart Table
CREATE TABLE cart (
    id INT PRIMARY KEY AUTO_INCREMENT,
    user_id INT,
    session_id VARCHAR(100),
    product_id INT NOT NULL,
    quantity INT NOT NULL DEFAULT 1,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (product_id) REFERENCES products(id) ON DELETE CASCADE
) ENGINE=InnoDB;

-- Wishlist Table
CREATE TABLE wishlist (
    id INT PRIMARY KEY AUTO_INCREMENT,
    user_id INT NOT NULL,
    product_id INT NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (product_id) REFERENCES products(id) ON DELETE CASCADE,
    UNIQUE KEY unique_wishlist (user_id, product_id)
) ENGINE=InnoDB;

-- Reviews Table
CREATE TABLE reviews (
    id INT PRIMARY KEY AUTO_INCREMENT,
    user_id INT NOT NULL,
    product_id INT NOT NULL,
    rating INT NOT NULL CHECK (rating >= 1 AND rating <= 5),
    review_text TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (product_id) REFERENCES products(id) ON DELETE CASCADE,
    UNIQUE KEY unique_review (user_id, product_id)
) ENGINE=InnoDB;

-- Orders Table
CREATE TABLE orders (
    id INT PRIMARY KEY AUTO_INCREMENT,
    user_id INT NOT NULL,
    order_number VARCHAR(50) UNIQUE NOT NULL,
    first_name VARCHAR(100) NOT NULL,
    last_name VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL,
    phone VARCHAR(20) NOT NULL,
    address TEXT NOT NULL,
    city VARCHAR(50) NOT NULL,
    state VARCHAR(50) NOT NULL,
    pincode VARCHAR(10) NOT NULL,
    payment_method VARCHAR(50) NOT NULL,
    payment_id VARCHAR(100),
    subtotal DECIMAL(10,2) NOT NULL,
    shipping_charge DECIMAL(10,2) DEFAULT 0,
    total DECIMAL(10,2) NOT NULL,
    status ENUM('pending', 'processing', 'shipped', 'delivered', 'cancelled') DEFAULT 'pending',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
) ENGINE=InnoDB;

-- Order Items Table
CREATE TABLE order_items (
    id INT PRIMARY KEY AUTO_INCREMENT,
    order_id INT NOT NULL,
    product_id INT NOT NULL,
    product_name VARCHAR(200) NOT NULL,
    price DECIMAL(10,2) NOT NULL,
    quantity INT NOT NULL,
    total DECIMAL(10,2) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (order_id) REFERENCES orders(id) ON DELETE CASCADE,
    FOREIGN KEY (product_id) REFERENCES products(id) ON DELETE SET NULL
) ENGINE=InnoDB;

-- Insert Default Admin (password: admin123)
INSERT INTO admins (username, email, password, name) VALUES 
('admin', 'admin@shopflipkart.com', 'admin@123', 'Admin');

-- Insert Categories
INSERT INTO categories (name, slug, description, status) VALUES
('Electronics', 'electronics', 'Latest gadgets and electronic devices', 'active'),
('Mobiles', 'mobiles', 'Smartphones and accessories', 'active'),
('Laptops', 'laptops', 'Computers and laptops', 'active'),
('Fashion', 'fashion', 'Clothing and accessories', 'active'),
('Home & Furniture', 'home-furniture', 'Home decor and furniture', 'active'),
('Books', 'books', 'Books and literature', 'active'),
('Sports', 'sports', 'Sports equipment and gear', 'active'),
('Beauty', 'beauty', 'Beauty and personal care products', 'active');

-- Insert Sample Products
INSERT INTO products (category_id, name, slug, description, original_price, selling_price, image, stock, brand, status, featured) VALUES
(2, 'Apple iPhone 14 Pro', 'apple-iphone-14-pro', 'Apple iPhone 14 Pro with A16 Bionic chip, 6.1-inch Super Retina XDR display, and advanced camera system.', 139900, 129900, 'iphone14pro.jpg', 25, 'Apple', 'active', '1'),
(2, 'Samsung Galaxy S23 Ultra', 'samsung-galaxy-s23-ultra', 'Samsung Galaxy S23 Ultra with Snapdragon 8 Gen 2, 200MP camera, and S Pen.', 124999, 109999, 'samsung-s23.jpg', 30, 'Samsung', 'active', '1'),
(2, 'OnePlus 11 5G', 'oneplus-11-5g', 'OnePlus 11 5G with Snapdragon 8 Gen 2, Hasselblad camera, and 100W charging.', 61999, 56999, 'oneplus11.jpg', 40, 'OnePlus', 'active', '1'),
(2, 'Xiaomi Redmi Note 12 Pro', 'xiaomi-redmi-note-12-pro', 'Xiaomi Redmi Note 12 Pro with 108MP camera, 120Hz AMOLED display.', 26999, 22999, 'redmi-note12.jpg', 50, 'Xiaomi', 'active', '1'),
(3, 'HP Pavilion 15', 'hp-pavilion-15', 'HP Pavilion 15 with Intel Core i7, 16GB RAM, 512GB SSD, 15.6-inch FHD display.', 85999, 72999, 'hp-pavilion.jpg', 20, 'HP', 'active', '1'),
(3, 'Dell Inspiron 15', 'dell-inspiron-15', 'Dell Inspiron 15 with Intel Core i5, 8GB RAM, 512GB SSD, Windows 11.', 65999, 54999, 'dell-inspiron.jpg', 25, 'Dell', 'active', '1'),
(3, 'Lenovo ThinkPad E14', 'lenovo-thinkpad-e14', 'Lenovo ThinkPad E14 with Intel Core i5, 16GB RAM, 512GB SSD, 14-inch display.', 74999, 62999, 'lenovo-thinkpad.jpg', 15, 'Lenovo', 'active', '1'),
(1, 'Sony WH-1000XM5', 'sony-wh-1000xm5', 'Sony WH-1000XM5 Wireless Noise Cancelling Headphones with 30-hour battery.', 32990, 27990, 'sony-headphones.jpg', 35, 'Sony', 'active', '1'),
(1, 'Apple AirPods Pro 2', 'apple-airpods-pro-2', 'Apple AirPods Pro 2nd Generation with Active Noise Cancellation.', 24900, 21900, 'airpods-pro.jpg', 50, 'Apple', 'active', '1'),
(1, 'JBL Flip 5 Bluetooth Speaker', 'jbl-flip-5', 'JBL Flip 5 Portable Bluetooth Speaker with 12 hours of playtime.', 5999, 4499, 'jbl-flip5.jpg', 60, 'JBL', 'active', '0'),
(4, 'Men Slim Fit Shirt', 'men-slim-fit-shirt', 'Classic men slim fit cotton shirt, perfect for casual and formal wear.', 1499, 799, 'mens-shirt.jpg', 100, 'Allen Solly', 'active', '0'),
(4, 'Women Floral Kurti', 'women-floral-kurti', 'Beautiful floral print kurti for women, comfortable cotton fabric.', 1299, 699, 'womens-kurti.jpg', 80, 'Libas', 'active', '0'),
(4, 'Nike Running Shoes', 'nike-running-shoes', 'Nike Air Max running shoes for men, lightweight and comfortable.', 8999, 6499, 'nike-shoes.jpg', 45, 'Nike', 'active', '1'),
(5, 'King Size Bed', 'king-size-bed', 'Premium king size bed with wooden frame and comfortable mattress.', 45000, 35000, 'bed.jpg', 10, 'Urban Ladder', 'active', '0'),
(5, 'Dining Table Set', 'dining-table-set', '6-seater dining table set with chairs, modern design.', 35000, 28000, 'dining-table.jpg', 8, 'Royal Oak', 'active', '0'),
(6, 'The Great Indian Novel', 'the-great-indian-novel', 'Best selling novel by Shashi Tharoor in English.', 499, 299, 'book1.jpg', 200, 'Penguin', 'active', '0'),
(7, 'Cricket Bat', 'cricket-bat', 'Professional willow cricket bat with grip, ideal for matches.', 2500, 1799, 'cricket-bat.jpg', 50, 'SG', 'active', '0'),
(8, 'L Oreal Face Cream', 'loreal-face-cream', 'L Oreal Paris Revitalist anti-aging face cream for women.', 999, 699, 'face-cream.jpg', 75, 'L Oreal', 'active', '0'),
(8, 'Dove Shampoo', 'dove-shampoo', 'Dove Intense Moisturizing Shampoo for dry hair.', 499, 349, 'shampoo.jpg', 100, 'Dove', 'active', '0');

-- Insert Sample Users (password: user123)
INSERT INTO users (name, email, password, phone, address, city, state, pincode) VALUES
('John Doe', 'john@example.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', '9876543210', '123 Main Street, Andheri West', 'Mumbai', 'Maharashtra', '400058'),
('Jane Smith', 'jane@example.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', '9876543211', '456 Oak Avenue, Bandra East', 'Mumbai', 'Maharashtra', '400051'),
('Mike Johnson', 'mike@example.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', '9876543212', '789 Pine Road, Powai', 'Mumbai', 'Maharashtra', '400076');

-- Insert Sample Reviews
INSERT INTO reviews (user_id, product_id, rating, review_text) VALUES
(1, 1, 5, 'Amazing phone! Best iPhone yet.'),
(1, 2, 4, 'Great camera but pricey.'),
(2, 1, 5, 'Love the design and performance.'),
(2, 5, 4, 'Good laptop for office work.'),
(3, 3, 5, 'Excellent value for money!');
