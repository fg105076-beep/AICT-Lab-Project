<?php
// ============================================================
// db_autosetup.php
// Creates the database AND tables automatically using PHP,
// as an alternative to importing database.sql in phpMyAdmin.
//
// HOW TO USE:
// 1. Make sure XAMPP MySQL is running.
// 2. Open this file ONCE in your browser:
//    http://localhost/boystore/php/db_autosetup.php
// 3. Read the green confirmation messages on screen.
// 4. After that, the normal db.php file works as usual.
// ============================================================

define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');           // XAMPP default: empty password
define('DB_NAME', 'boystore');

// ---- Step 1: Connect to MySQL WITHOUT picking a database yet ----
$conn = mysqli_connect(DB_HOST, DB_USER, DB_PASS);

if (!$conn) {
    die('Connection failed: ' . mysqli_connect_error());
}

// ---- Step 2: Create the database if it does not already exist ----
$sql = "CREATE DATABASE IF NOT EXISTS " . DB_NAME;
if (mysqli_query($conn, $sql)) {
    echo "Step 1 done -> Database '" . DB_NAME . "' is ready.<br>";
} else {
    die("Error creating database: " . mysqli_error($conn));
}

// ---- Step 3: Select the database for the rest of this script ----
mysqli_select_db($conn, DB_NAME);

// ---- Step 4: Create the products table ----
$sql = "CREATE TABLE IF NOT EXISTS products (
    id          INT AUTO_INCREMENT PRIMARY KEY,
    name        VARCHAR(100)  NOT NULL,
    category    VARCHAR(50)   NOT NULL,
    price       DECIMAL(10,2) NOT NULL,
    image       VARCHAR(300)  NOT NULL,
    description VARCHAR(255)  DEFAULT '',
    created_at  TIMESTAMP     DEFAULT CURRENT_TIMESTAMP
)";
mysqli_query($conn, $sql);
echo "Step 2 done -> Table 'products' is ready.<br>";

// ---- Step 5: Create the customers table ----
$sql = "CREATE TABLE IF NOT EXISTS customers (
    id         INT AUTO_INCREMENT PRIMARY KEY,
    full_name  VARCHAR(100) NOT NULL,
    phone      VARCHAR(20)  NOT NULL,
    address    TEXT         NOT NULL,
    email      VARCHAR(100) DEFAULT '',
    created_at TIMESTAMP    DEFAULT CURRENT_TIMESTAMP
)";
mysqli_query($conn, $sql);
echo "Step 3 done -> Table 'customers' is ready.<br>";

// ---- Step 6: Create the orders table ----
$sql = "CREATE TABLE IF NOT EXISTS orders (
    id             INT AUTO_INCREMENT PRIMARY KEY,
    customer_id    INT           NOT NULL,
    total_amount   DECIMAL(10,2) NOT NULL,
    payment_method VARCHAR(50)   NOT NULL,
    status         VARCHAR(30)   DEFAULT 'Pending',
    created_at     TIMESTAMP     DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (customer_id) REFERENCES customers(id)
)";
mysqli_query($conn, $sql);
echo "Step 4 done -> Table 'orders' is ready.<br>";

// ---- Step 7: Create the order_items table ----
$sql = "CREATE TABLE IF NOT EXISTS order_items (
    id         INT AUTO_INCREMENT PRIMARY KEY,
    order_id   INT           NOT NULL,
    product_id INT           NOT NULL,
    qty        INT           NOT NULL DEFAULT 1,
    unit_price DECIMAL(10,2) NOT NULL,
    FOREIGN KEY (order_id)   REFERENCES orders(id),
    FOREIGN KEY (product_id) REFERENCES products(id)
)";
mysqli_query($conn, $sql);
echo "Step 5 done -> Table 'order_items' is ready.<br>";

// ---- Step 8: Create the cart table ----
$sql = "CREATE TABLE IF NOT EXISTS cart (
    id         INT AUTO_INCREMENT PRIMARY KEY,
    session_id VARCHAR(100) NOT NULL,
    product_id INT          NOT NULL,
    qty        INT          NOT NULL DEFAULT 1,
    added_at   TIMESTAMP    DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (product_id) REFERENCES products(id)
)";
mysqli_query($conn, $sql);
echo "Step 6 done -> Table 'cart' is ready.<br>";

// ---- Step 9: Seed starter products ONLY if the table is empty ----
$check = mysqli_query($conn, "SELECT COUNT(*) AS total FROM products");
$row   = mysqli_fetch_assoc($check);

if ($row['total'] == 0) {

    $products = [
        ['Black T-Shirt',     'tshirt',  15.00, 'https://images.unsplash.com/photo-1521572163474-6864f9cf17ab?w=500'],
        ['White T-Shirt',     'tshirt',  18.00, 'https://images.unsplash.com/photo-1503341504253-dff4815485f1?w=500'],
        ['Oversized T-Shirt', 'tshirt',  22.00, 'https://images.unsplash.com/photo-1583743814966-8936f5b7be1a?w=500'],
        ['Graphic T-Shirt',   'tshirt',  25.00, 'https://images.unsplash.com/photo-1576566588028-4147f3842f27?w=500'],
        ['Polo Shirt',        'tshirt',  30.00, 'https://images.unsplash.com/photo-1598032895397-b9472444bf93?w=500'],
        ['Sports T-Shirt',    'tshirt',  20.00, 'https://images.unsplash.com/photo-1542291026-7eec264c27ff?w=500'],
        ['Casual T-Shirt',    'tshirt',  17.00, 'https://images.unsplash.com/photo-1529374255404-311a2a4f1fd9?w=500'],
        ['Printed T-Shirt',   'tshirt',  23.00, 'https://images.unsplash.com/photo-1562157873-818bc0726f68?w=500'],
        ['Red Sneakers',      'sneaker', 40.00, 'https://images.unsplash.com/photo-1542291026-7eec264c27ff?w=500'],
        ['White Sneakers',    'sneaker', 50.00, 'https://images.unsplash.com/photo-1600185365483-26d7a4cc7519?w=500'],
        ['Black Sneakers',    'sneaker', 55.00, 'https://images.unsplash.com/photo-1491553895911-0055eca6402d?w=500'],
        ['Running Shoes',     'sneaker', 65.00, 'https://images.unsplash.com/photo-1595950653106-6c9ebd614d3a?w=500'],
        ['Black Watch',       'watch',   70.00, 'https://images.unsplash.com/photo-1523275335684-37898b6baf30?w=500'],
        ['Luxury Watch',      'watch',   95.00, 'https://images.unsplash.com/photo-1547996160-81dfa63595aa?w=500'],
        ['Sport Watch',       'watch',   60.00, 'https://images.unsplash.com/photo-1508685096489-7aacd43bd3b1?w=500'],
        ['Classic Watch',     'watch',   80.00, 'https://images.unsplash.com/photo-1587836374828-4dbafa94cf0e?w=500'],
    ];

    $insertSql = "INSERT INTO products (name, category, price, image) VALUES (?, ?, ?, ?)";
    $stmt = mysqli_prepare($conn, $insertSql);

    foreach ($products as $p) {
        mysqli_stmt_bind_param($stmt, 'ssds', $p[0], $p[1], $p[2], $p[3]);
        mysqli_stmt_execute($stmt);
    }

    echo "Step 7 done -> " . count($products) . " starter products inserted.<br>";

} else {
    echo "Step 7 skipped -> Products already exist (" . $row['total'] . " found).<br>";
}

echo "<br><strong style='color:green;'>SETUP COMPLETE! Database 'boystore' is ready to use.</strong>";
echo "<br>You can now open: <a href='../index.html'>http://localhost/boystore/index.html</a>";

mysqli_close($conn);
?>
