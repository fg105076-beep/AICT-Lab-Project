<?php
// ============================================================
// add_to_cart.php  –  Add a product to the cart table
// Called via AJAX (POST) from product pages
// ============================================================

session_start();
require 'db.php';

// Create a unique session ID for this visitor if not already set
if (empty($_SESSION['cart_session'])) {
    $_SESSION['cart_session'] = session_id();
}

$session_id = $_SESSION['cart_session'];
$response   = ['success' => false, 'message' => ''];

// Only accept POST requests
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    // Get and sanitize inputs
    $product_id = intval($_POST['product_id'] ?? 0);
    $qty        = intval($_POST['qty']        ?? 1);

    if ($product_id <= 0 || $qty <= 0) {
        $response['message'] = 'Invalid product or quantity.';
        echo json_encode($response);
        exit;
    }

    // Check if this product is already in the cart for this session
    $check_sql = "SELECT id, qty FROM cart
                  WHERE session_id = ? AND product_id = ?";
    $stmt = mysqli_prepare($conn, $check_sql);
    mysqli_stmt_bind_param($stmt, 'si', $session_id, $product_id);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);

    if ($row = mysqli_fetch_assoc($result)) {
        // Product already in cart → update quantity
        $new_qty     = $row['qty'] + $qty;
        $cart_row_id = $row['id'];

        $update_sql  = "UPDATE cart SET qty = ? WHERE id = ?";
        $stmt2       = mysqli_prepare($conn, $update_sql);
        mysqli_stmt_bind_param($stmt2, 'ii', $new_qty, $cart_row_id);
        mysqli_stmt_execute($stmt2);

        $response['success'] = true;
        $response['message'] = 'Cart updated.';
    } else {
        // New product → insert into cart
        $insert_sql = "INSERT INTO cart (session_id, product_id, qty)
                       VALUES (?, ?, ?)";
        $stmt3      = mysqli_prepare($conn, $insert_sql);
        mysqli_stmt_bind_param($stmt3, 'sii', $session_id, $product_id, $qty);
        mysqli_stmt_execute($stmt3);

        $response['success'] = true;
        $response['message'] = 'Product added to cart.';
    }

    // Return total cart item count for the badge
    $count_sql  = "SELECT SUM(qty) AS total FROM cart WHERE session_id = ?";
    $stmt4      = mysqli_prepare($conn, $count_sql);
    mysqli_stmt_bind_param($stmt4, 's', $session_id);
    mysqli_stmt_execute($stmt4);
    $count_result = mysqli_stmt_get_result($stmt4);
    $count_row    = mysqli_fetch_assoc($count_result);
    $response['cart_count'] = intval($count_row['total'] ?? 0);

} else {
    $response['message'] = 'Invalid request method.';
}

// Send JSON response back to JavaScript
header('Content-Type: application/json');
echo json_encode($response);
?>
