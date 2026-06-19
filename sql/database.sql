-- ============================================================
-- BOY STORE - Database Setup
-- Run this file in phpMyAdmin or MySQL command line
-- ============================================================

-- Step 1: Create the database
CREATE DATABASE IF NOT EXISTS boystore;
USE boystore;

-- ============================================================
-- TABLE: products
-- Stores all products (T-Shirts, Sneakers, Watches)
-- ============================================================
CREATE TABLE IF NOT EXISTS products (
    id          INT AUTO_INCREMENT PRIMARY KEY,
    name        VARCHAR(100)   NOT NULL,
    category    VARCHAR(50)    NOT NULL,   -- e.g. tshirt, sneaker, watch
    price       DECIMAL(10,2)  NOT NULL,
    image       VARCHAR(300)   NOT NULL,
    description VARCHAR(255)   DEFAULT '',
    created_at  TIMESTAMP      DEFAULT CURRENT_TIMESTAMP
);

-- ============================================================
-- TABLE: customers
-- Stores customer details entered at checkout
-- ============================================================
CREATE TABLE IF NOT EXISTS customers (
    id         INT AUTO_INCREMENT PRIMARY KEY,
    full_name  VARCHAR(100) NOT NULL,
    phone      VARCHAR(20)  NOT NULL,
    address    TEXT         NOT NULL,
    email      VARCHAR(100) DEFAULT '',
    created_at TIMESTAMP    DEFAULT CURRENT_TIMESTAMP
);

-- ============================================================
-- TABLE: orders
-- One row per order placed by a customer
-- ============================================================
CREATE TABLE IF NOT EXISTS orders (
    id             INT AUTO_INCREMENT PRIMARY KEY,
    customer_id    INT            NOT NULL,
    total_amount   DECIMAL(10,2)  NOT NULL,
    payment_method VARCHAR(50)    NOT NULL,
    status         VARCHAR(30)    DEFAULT 'Pending',
    created_at     TIMESTAMP      DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (customer_id) REFERENCES customers(id)
);

-- ============================================================
-- TABLE: order_items
-- Each row = one product line inside an order
-- ============================================================
CREATE TABLE IF NOT EXISTS order_items (
    id         INT AUTO_INCREMENT PRIMARY KEY,
    order_id   INT            NOT NULL,
    product_id INT            NOT NULL,
    qty        INT            NOT NULL DEFAULT 1,
    unit_price DECIMAL(10,2)  NOT NULL,
    FOREIGN KEY (order_id)   REFERENCES orders(id),
    FOREIGN KEY (product_id) REFERENCES products(id)
);

-- ============================================================
-- TABLE: cart
-- Session-based cart rows (keyed by session_id)
-- ============================================================
CREATE TABLE IF NOT EXISTS cart (
    id         INT AUTO_INCREMENT PRIMARY KEY,
    session_id VARCHAR(100)   NOT NULL,
    product_id INT            NOT NULL,
    qty        INT            NOT NULL DEFAULT 1,
    added_at   TIMESTAMP      DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (product_id) REFERENCES products(id)
);

-- ============================================================
-- SEED DATA: products
-- ============================================================

-- T-Shirts
INSERT INTO products (name, category, price, image, description) VALUES
('Black T-Shirt',        'tshirt', 15.00, 'https://images.unsplash.com/photo-1521572163474-6864f9cf17ab?w=500', 'Classic black cotton tee'),
('White T-Shirt',        'tshirt', 18.00, 'https://images.unsplash.com/photo-1503341504253-dff4815485f1?w=500', 'Clean white everyday tee'),
('Oversized T-Shirt',    'tshirt', 22.00, 'https://images.unsplash.com/photo-1583743814966-8936f5b7be1a?w=500', 'Relaxed oversized fit'),
('Graphic T-Shirt',      'tshirt', 25.00, 'https://images.unsplash.com/photo-1576566588028-4147f3842f27?w=500', 'Bold graphic print'),
('Polo Shirt',           'tshirt', 30.00, 'https://images.unsplash.com/photo-1598032895397-b9472444bf93?w=500', 'Smart casual polo'),
('Sports T-Shirt',       'tshirt', 20.00, 'https://images.unsplash.com/photo-1542291026-7eec264c27ff?w=500', 'Dry-fit sports tee'),
('Casual T-Shirt',       'tshirt', 17.00, 'https://images.unsplash.com/photo-1529374255404-311a2a4f1fd9?w=500', 'Everyday casual wear'),
('Printed T-Shirt',      'tshirt', 23.00, 'https://images.unsplash.com/photo-1562157873-818bc0726f68?w=500', 'Trendy printed design'),

-- Sneakers
('Red Sneakers',         'sneaker', 40.00, 'https://images.unsplash.com/photo-1542291026-7eec264c27ff?w=500', 'Bold red colorway'),
('White Sneakers',       'sneaker', 50.00, 'https://images.unsplash.com/photo-1600185365483-26d7a4cc7519?w=500', 'Clean all-white look'),
('Black Sneakers',       'sneaker', 55.00, 'https://images.unsplash.com/photo-1491553895911-0055eca6402d?w=500', 'Sleek black sneakers'),
('Running Shoes',        'sneaker', 65.00, 'https://images.unsplash.com/photo-1595950653106-6c9ebd614d3a?w=500', 'Lightweight running shoes'),

-- Watches
('Black Watch',          'watch', 70.00, 'https://images.unsplash.com/photo-1523275335684-37898b6baf30?w=500', 'Minimalist black dial'),
('Luxury Watch',         'watch', 95.00, 'https://images.unsplash.com/photo-1547996160-81dfa63595aa?w=500', 'Premium luxury timepiece'),
('Sport Watch',          'watch', 60.00, 'https://images.unsplash.com/photo-1508685096489-7aacd43bd3b1?w=500', 'Rugged sport watch'),
('Classic Watch',        'watch', 80.00, 'https://images.unsplash.com/photo-1587836374828-4dbafa94cf0e?w=500', 'Timeless classic style');
