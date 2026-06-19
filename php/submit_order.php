<?php
// ============================================================
// submit_order.php  –  Save customer + order to database
// POST params: full_name, phone, address, email, payment_method
// ============================================================

session_start();
require 'db.php';

$session_id = $_SESSION['cart_session'] ?? '';
$response   = ['success' => false, 'message' => ''];

if ($_SERVER['REQUEST_METHOD'] === 'POST' && !empty($session_id)) {

    // ---------- 1. Sanitize customer inputs ----------
    $full_name      = trim($_POST['full_name']      ?? '');
    $phone          = trim($_POST['phone']           ?? '');
    $address        = trim($_POST['address']         ?? '');
    $email          = trim($_POST['email']           ?? '');
    $payment_method = trim($_POST['payment_method']  ?? '');

    // Basic validation
    if (empty($full_name) || empty($phone) || empty($address) || empty($payment_method)) {
        $response['message'] = 'Please fill in all required fields.';
        echo json_encode($response);
        exit;
    }

    // ---------- 2. Fetch cart items ----------
    $cart_sql = "SELECT c.qty, p.id AS product_id, p.price
                 FROM cart c
                 JOIN products p ON c.product_id = p.id
                 WHERE c.session_id = ?";
    $stmt     = mysqli_prepare($conn, $cart_sql);
    mysqli_stmt_bind_param($stmt, 's', $session_id);
    mysqli_stmt_execute($stmt);
    $cart_result = mysqli_stmt_get_result($stmt);
    $cart_items  = mysqli_fetch_all($cart_result, MYSQLI_ASSOC);

    if (empty($cart_items)) {
        $response['message'] = 'Your cart is empty.';
        echo json_encode($response);
        exit;
    }

    // Calculate total
    $total = 0;
    foreach ($cart_items as $item) {
        $total += $item['price'] * $item['qty'];
    }

    // ---------- 3. Insert customer ----------
    $cust_sql  = "INSERT INTO customers (full_name, phone, address, email)
                  VALUES (?, ?, ?, ?)";
    $stmt2     = mysqli_prepare($conn, $cust_sql);
    mysqli_stmt_bind_param($stmt2, 'ssss', $full_name, $phone, $address, $email);
    mysqli_stmt_execute($stmt2);
    $customer_id = mysqli_insert_id($conn);

    // ---------- 4. Insert order ----------
    $order_sql = "INSERT INTO orders (customer_id, total_amount, payment_method)
                  VALUES (?, ?, ?)";
    $stmt3     = mysqli_prepare($conn, $order_sql);
    mysqli_stmt_bind_param($stmt3, 'ids', $customer_id, $total, $payment_method);
    mysqli_stmt_execute($stmt3);
    $order_id  = mysqli_insert_id($conn);

    // ---------- 5. Insert order items ----------
    $item_sql = "INSERT INTO order_items (order_id, product_id, qty, unit_price)
                 VALUES (?, ?, ?, ?)";
    $stmt4    = mysqli_prepare($conn, $item_sql);

    foreach ($cart_items as $item) {
        mysqli_stmt_bind_param($stmt4, 'iiid',
            $order_id,
            $item['product_id'],
            $item['qty'],
            $item['price']
        );
        mysqli_stmt_execute($stmt4);
    }

    // ---------- 6. Clear the cart ----------
    $clear_sql = "DELETE FROM cart WHERE session_id = ?";
    $stmt5     = mysqli_prepare($conn, $clear_sql);
    mysqli_stmt_bind_param($stmt5, 's', $session_id);
    mysqli_stmt_execute($stmt5);

    $response['success']    = true;
    $response['order_id']   = $order_id;
    $response['total']      = number_format($total, 2);
    $response['name']       = $full_name;
    $response['payment']    = $payment_method;
    $response['message']    = "Order #$order_id placed successfully!";

} else {
    $response['message'] = 'Invalid request.';
}

header('Content-Type: application/json');
echo json_encode($response);
?>
