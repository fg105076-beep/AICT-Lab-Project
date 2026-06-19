-- =========================================================
-- BOY STORE DATABASE
-- Import this file using phpMyAdmin (XAMPP) to create
-- the database, tables, and sample product data.
-- =========================================================

-- Create the database
CREATE DATABASE IF NOT EXISTS boy_store;
USE boy_store;

-- ---------------------------------------------------------
-- Table: products
-- Stores all products shown on the website
-- ---------------------------------------------------------
CREATE TABLE products (
    product_id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    category VARCHAR(50) NOT NULL,
    price DECIMAL(10,2) NOT NULL,
    image VARCHAR(255) NOT NULL,
    description VARCHAR(255)
);

-- ---------------------------------------------------------
-- Table: customers
-- Stores customer details entered during checkout
-- ---------------------------------------------------------
CREATE TABLE customers (
    customer_id INT AUTO_INCREMENT PRIMARY KEY,
    full_name VARCHAR(100) NOT NULL,
    phone VARCHAR(20) NOT NULL,
    address VARCHAR(255) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- ---------------------------------------------------------
-- Table: cart
-- Stores items added to cart for each visitor (by session_id)
-- ---------------------------------------------------------
CREATE TABLE cart (
    cart_id INT AUTO_INCREMENT PRIMARY KEY,
    session_id VARCHAR(100) NOT NULL,
    product_id INT NOT NULL,
    quantity INT NOT NULL DEFAULT 1,
    added_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (product_id) REFERENCES products(product_id)
);

-- ---------------------------------------------------------
-- Table: orders
-- Stores one row for every order placed
-- ---------------------------------------------------------
CREATE TABLE orders (
    order_id INT AUTO_INCREMENT PRIMARY KEY,
    customer_id INT NOT NULL,
    total_amount DECIMAL(10,2) NOT NULL,
    payment_method VARCHAR(50) NOT NULL,
    order_date TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (customer_id) REFERENCES customers(customer_id)
);

-- ---------------------------------------------------------
-- Table: order_items
-- Stores each product that belongs to an order
-- ---------------------------------------------------------
CREATE TABLE order_items (
    order_item_id INT AUTO_INCREMENT PRIMARY KEY,
    order_id INT NOT NULL,
    product_id INT NOT NULL,
    quantity INT NOT NULL,
    price DECIMAL(10,2) NOT NULL,
    FOREIGN KEY (order_id) REFERENCES orders(order_id),
    FOREIGN KEY (product_id) REFERENCES products(product_id)
);

-- ---------------------------------------------------------
-- Sample products
-- T-Shirt categories use the prefix "tshirt-" so the
-- Collection page can filter by sub-category
-- ---------------------------------------------------------
INSERT INTO products (name, category, price, image, description) VALUES
('Oversized T-Shirt', 'tshirt-oversized', 20.00, 'https://images.unsplash.com/photo-1521572163474-6864f9cf17ab?w=500', 'Comfortable loose-fit oversized t-shirt'),
('Graphic Print T-Shirt', 'tshirt-graphic', 22.00, 'https://images.unsplash.com/photo-1503341504253-dff4815485f1?w=500', 'Trendy t-shirt with graphic print design'),
('Polo Shirt', 'tshirt-polo', 25.00, 'https://images.unsplash.com/photo-1586363104862-3a5e2ab60d99?w=500', 'Classic collared polo shirt'),
('Sports T-Shirt', 'tshirt-sports', 18.00, 'https://images.unsplash.com/photo-1542291026-7eec264c27ff?w=500', 'Breathable sports t-shirt for workouts'),
('Casual T-Shirt', 'tshirt-casual', 15.00, 'https://images.unsplash.com/photo-1576566588028-4147f3842f27?w=500', 'Everyday casual cotton t-shirt'),
('Printed T-Shirt', 'tshirt-printed', 19.00, 'https://images.unsplash.com/photo-1576871337622-98d48d1cf531?w=500', 'Stylish printed pattern t-shirt'),
('Red Sneakers', 'sneakers', 40.00, 'https://images.unsplash.com/photo-1542291026-7eec264c27ff?w=500', 'Bright red casual sneakers'),
('White Sneakers', 'sneakers', 50.00, 'https://images.unsplash.com/photo-1600185365483-26d7a4cc7519?w=500', 'Clean white everyday sneakers'),
('Black Watch', 'watches', 70.00, 'https://images.unsplash.com/photo-1523275335684-37898b6baf30?w=500', 'Elegant black wrist watch'),
('Luxury Watch', 'watches', 95.00, 'https://images.unsplash.com/photo-1547996160-81dfa63595aa?w=500', 'Premium luxury wrist watch');
