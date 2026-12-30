CREATE DATABASE IF NOT EXISTS cafe_db;
USE cafe_db;

CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    full_name VARCHAR(100) NOT NULL,
    username VARCHAR(50) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    role VARCHAR(20) NOT NULL,
    remember_token VARCHAR(64) NULL
);

CREATE TABLE IF NOT EXISTS orders (
    id INT AUTO_INCREMENT PRIMARY KEY,
    customer_name VARCHAR(100) NOT NULL,
    table_no INT NOT NULL,
    items TEXT NOT NULL,
    total INT NOT NULL,
    order_type VARCHAR(20) NOT NULL,
    status VARCHAR(20) NOT NULL DEFAULT 'Pending',
    in_queue TINYINT NOT NULL DEFAULT 1,
    created_at DATETIME NOT NULL
);

-- Makes an older orders table able to hold long item lists
ALTER TABLE orders MODIFY items TEXT NOT NULL;

CREATE TABLE IF NOT EXISTS items (
    id INT AUTO_INCREMENT PRIMARY KEY,
    code VARCHAR(20) NOT NULL UNIQUE,
    name VARCHAR(100) NOT NULL,
    category VARCHAR(50) NOT NULL,
    price INT NOT NULL
);

-- Starting menu
INSERT IGNORE INTO items (code, name, category, price) VALUES
('C-101', 'Espresso Coffee', 'Hot Drink', 120),
('C-102', 'Cold Coffee', 'Cold Drink', 150),
('F-201', 'Chicken Sandwich', 'Snacks', 180),
('F-202', 'Chocolate Muffin', 'Dessert', 100);

-- Default admin: username admin, password 1234 (saved as a hash)
INSERT IGNORE INTO users (full_name, username, password, role)
VALUES ('Admin', 'admin', '$2y$12$2.a.gcwUXAVcuUhu/M7pyeimEk134PqOpkqoel1Xx1BfBHBllgRU6', 'Admin');
