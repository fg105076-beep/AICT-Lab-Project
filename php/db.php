<?php
// ============================================================
// db.php  –  Database Connection
// ============================================================
// Change these values to match your XAMPP / phpMyAdmin setup.
// Default XAMPP settings:  host=localhost, user=root, pass=''
// ============================================================

define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');          // XAMPP default: empty password
define('DB_NAME', 'boystore');

// Create connection
$conn = mysqli_connect(DB_HOST, DB_USER, DB_PASS, DB_NAME);

// Check connection
if (!$conn) {
    die('<p style="color:red;font-family:Arial;padding:20px;">
         ❌ Database connection failed: ' . mysqli_connect_error() . '
         <br>Make sure XAMPP MySQL is running and you have run database.sql.
         </p>');
}

// Set character encoding to UTF-8
mysqli_set_charset($conn, 'utf8');
?>
