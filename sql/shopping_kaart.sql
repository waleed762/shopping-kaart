-- Create database and tables for SHOPPING KAART
CREATE DATABASE IF NOT EXISTS shopping_kaart CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci;
USE shopping_kaart;

CREATE TABLE IF NOT EXISTS products (
  id INT AUTO_INCREMENT PRIMARY KEY,
  title VARCHAR(255) NOT NULL,
  slug VARCHAR(255) DEFAULT NULL,
  description TEXT DEFAULT NULL,
  price DECIMAL(10,2) NOT NULL DEFAULT 0.00,
  image VARCHAR(255) DEFAULT NULL,
  category_id INT DEFAULT NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS orders (
  id INT AUTO_INCREMENT PRIMARY KEY,
  paypal_order_id VARCHAR(255) DEFAULT NULL,
  payer_name VARCHAR(255) DEFAULT NULL,
  payer_email VARCHAR(255) DEFAULT NULL,
  total_amount DECIMAL(10,2) DEFAULT 0.00,
  currency VARCHAR(10) DEFAULT 'USD',
  items_json TEXT,
  status ENUM('pending','processing','completed','cancelled') DEFAULT 'pending',
  shipping_address TEXT DEFAULT NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS categories (
  id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(150) NOT NULL,
  slug VARCHAR(150) DEFAULT NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS admins (
  id INT AUTO_INCREMENT PRIMARY KEY,
  username VARCHAR(100) NOT NULL,
  password VARCHAR(255) NOT NULL
);

INSERT INTO products (title, slug, description, price, image) VALUES
('Classic White T-Shirt', 'white-tshirt', 'Comfortable cotton T-shirt', 15.00, 'assets/images/banner.jpg'),
('Blue Denim Jeans', 'denim-jeans', 'Slim fit denim', 40.00, 'assets/images/banner.jpg'),
('Leather Wallet', 'leather-wallet', 'Genuine leather wallet', 25.00, 'assets/images/banner.jpg');