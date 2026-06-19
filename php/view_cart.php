<?php
// ============================================================
// view_cart.php  –  Fetch all cart items for this session
// Returns JSON array of cart items
// ============================================================

session_start();
require 'db.php';

$session_id = $_SESSION['cart_session'] ?? '';
$items      = [];

if (!empty($session_id)) {

    // Join cart with products to get full product info
    $sql = "SELECT c.id       AS cart_id,
                   c.qty,
                   p.id       AS product_id,
                   p.name,
                   p.price,
                   p.image,
                   p.category
            FROM   cart c
            JOIN   products p ON c.product_id = p.id
            WHERE  c.session_id = ?
            ORDER BY c.added_at ASC";

    $stmt = mysqli_prepare($conn, $sql);
    mysqli_stmt_bind_param($stmt, 's', $session_id);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);

    while ($row = mysqli_fetch_assoc($result)) {
        $items[] = [
            'cart_id'    => $row['cart_id'],
            'product_id' => $row['product_id'],
            'name'       => $row['name'],
            'price'      => floatval($row['price']),
            'qty'        => intval($row['qty']),
            'image'      => $row['image'],
            'subtotal'   => floatval($row['price']) * intval($row['qty'])
        ];
    }
}

header('Content-Type: application/json');
echo json_encode(['success' => true, 'items' => $items]);
?>
