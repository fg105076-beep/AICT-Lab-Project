<?php
// ============================================================
// update_cart.php  –  Change qty or remove a cart item
// POST params:  cart_id, action (increase / decrease / remove)
// ============================================================

session_start();
require 'db.php';

$session_id = $_SESSION['cart_session'] ?? '';
$response   = ['success' => false, 'message' => ''];

if ($_SERVER['REQUEST_METHOD'] === 'POST' && !empty($session_id)) {

    $cart_id = intval($_POST['cart_id'] ?? 0);
    $action  = $_POST['action'] ?? '';

    if ($cart_id <= 0) {
        $response['message'] = 'Invalid cart item.';
        echo json_encode($response);
        exit;
    }

    if ($action === 'remove') {
        // Delete the cart row
        $sql  = "DELETE FROM cart WHERE id = ? AND session_id = ?";
        $stmt = mysqli_prepare($conn, $sql);
        mysqli_stmt_bind_param($stmt, 'is', $cart_id, $session_id);
        mysqli_stmt_execute($stmt);
        $response['success'] = true;
        $response['message'] = 'Item removed.';

    } elseif ($action === 'increase') {
        $sql  = "UPDATE cart SET qty = qty + 1 WHERE id = ? AND session_id = ?";
        $stmt = mysqli_prepare($conn, $sql);
        mysqli_stmt_bind_param($stmt, 'is', $cart_id, $session_id);
        mysqli_stmt_execute($stmt);
        $response['success'] = true;

    } elseif ($action === 'decrease') {
        // Get current qty first
        $check = "SELECT qty FROM cart WHERE id = ? AND session_id = ?";
        $s     = mysqli_prepare($conn, $check);
        mysqli_stmt_bind_param($s, 'is', $cart_id, $session_id);
        mysqli_stmt_execute($s);
        $res = mysqli_stmt_get_result($s);
        $row = mysqli_fetch_assoc($res);

        if ($row && $row['qty'] > 1) {
            $sql  = "UPDATE cart SET qty = qty - 1 WHERE id = ? AND session_id = ?";
            $stmt = mysqli_prepare($conn, $sql);
            mysqli_stmt_bind_param($stmt, 'is', $cart_id, $session_id);
            mysqli_stmt_execute($stmt);
        } else {
            // qty would become 0 → remove entirely
            $sql  = "DELETE FROM cart WHERE id = ? AND session_id = ?";
            $stmt = mysqli_prepare($conn, $sql);
            mysqli_stmt_bind_param($stmt, 'is', $cart_id, $session_id);
            mysqli_stmt_execute($stmt);
        }
        $response['success'] = true;

    } else {
        $response['message'] = 'Unknown action.';
    }

} else {
    $response['message'] = 'Invalid request.';
}

header('Content-Type: application/json');
echo json_encode($response);
?>
