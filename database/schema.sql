CREATE DATABASE IF NOT EXISTS simora_db CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE simora_db;

CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(191) NOT NULL UNIQUE,
    password_hash VARCHAR(255) NOT NULL,
    role ENUM('customer','admin') DEFAULT 'customer',
    favourite_category VARCHAR(80) NOT NULL DEFAULT '',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS categories (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(80) NOT NULL UNIQUE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS products (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(150) NOT NULL,
    category VARCHAR(80) NOT NULL,
    price DECIMAL(10,2) NOT NULL,
    price_type ENUM('fixed','range','custom') DEFAULT 'fixed',
    price_max DECIMAL(10,2) DEFAULT NULL,
    stock INT DEFAULT 0,
    availability ENUM('ready','made_to_order') DEFAULT 'ready',
    description TEXT,
    image VARCHAR(255) DEFAULT '',
    tags VARCHAR(255) DEFAULT '',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS orders (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    customer_name VARCHAR(100) NOT NULL,
    phone VARCHAR(30) NOT NULL,
    city VARCHAR(100) NOT NULL,
    address VARCHAR(500) NOT NULL,
    total DECIMAL(10,2) NOT NULL,
    status ENUM('Pending','Verified','Shipped','Delivered','Cancelled') DEFAULT 'Pending',
    payment_reference VARCHAR(150) DEFAULT '',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS order_items (
    id INT AUTO_INCREMENT PRIMARY KEY,
    order_id INT NOT NULL,
    product_id INT NOT NULL,
    product_name VARCHAR(150) NOT NULL,
    quantity INT DEFAULT 1,
    unit_price DECIMAL(10,2) NOT NULL,
    custom_size VARCHAR(50) DEFAULT '',
    custom_color VARCHAR(50) DEFAULT '',
    custom_note VARCHAR(255) DEFAULT '',
    FOREIGN KEY (order_id) REFERENCES orders(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS subscribers (
    id INT AUTO_INCREMENT PRIMARY KEY,
    email VARCHAR(191) NOT NULL UNIQUE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Safe for an existing database: only adds missing pricing columns.
ALTER TABLE products ADD COLUMN IF NOT EXISTS price_type ENUM('fixed','range','custom') DEFAULT 'fixed';
ALTER TABLE products ADD COLUMN IF NOT EXISTS price_max DECIMAL(10,2) NULL;

-- Keep account preferences when updating an existing Simora database.
ALTER TABLE users ADD COLUMN IF NOT EXISTS favourite_category VARCHAR(80) NOT NULL DEFAULT '';
