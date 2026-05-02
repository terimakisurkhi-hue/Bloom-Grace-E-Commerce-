<?php
header('Content-Type: application/json');
require_once __DIR__ . '/../config/db.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !isset($_SESSION['user_id'])) {
    echo json_encode(['success' => false, 'message' => 'Unauthorized request']);
    exit;
}

$user_id = $_SESSION['user_id'];
$cart_id = isset($_POST['cart_id']) ? (int)$_POST['cart_id'] : 0;
$quantity = isset($_POST['quantity']) ? (int)$_POST['quantity'] : 1;

if ($cart_id <= 0 || $quantity <= 0) {
    echo json_encode(['success' => false, 'message' => 'Invalid data']);
    exit;
}

// Ensure the item belongs to the user and gets price/stock info
$q = "SELECT c.quantity, p.price, p.stock FROM cart c JOIN products p ON c.product_id = p.id WHERE c.id = ? AND c.user_id = ?";
$s = mysqli_prepare($conn, $q);
mysqli_stmt_bind_param($s, "ii", $cart_id, $user_id);
mysqli_stmt_execute($s);
$r = mysqli_stmt_get_result($s);

if ($row = mysqli_fetch_assoc($r)) {
    if ($quantity > $row['stock']) {
        echo json_encode(['success' => false, 'message' => 'Requested quantity exceeds available stock']);
        exit;
    }
    
    // Update quantity
    $uq = "UPDATE cart SET quantity = ? WHERE id = ?";
    $us = mysqli_prepare($conn, $uq);
    mysqli_stmt_bind_param($us, "ii", $quantity, $cart_id);
    mysqli_stmt_execute($us);
    
    // Calculate new totals
    $totals_q = "SELECT SUM(c.quantity) as count, SUM(c.quantity * p.price) as subtotal 
                 FROM cart c JOIN products p ON c.product_id = p.id 
                 WHERE c.user_id = $user_id";
    $t_res = mysqli_query($conn, $totals_q);
    $t_data = mysqli_fetch_assoc($t_res);
    
    $cart_subtotal = (float)$t_data['subtotal'];
    $delivery_fee = ($cart_subtotal > 0 && $cart_subtotal <= 999) ? 50.00 : 0.00;
    $cart_total = $cart_subtotal + $delivery_fee;
    
    echo json_encode([
        'success' => true,
        'item_subtotal' => $quantity * $row['price'],
        'cart_subtotal' => $cart_subtotal,
        'delivery_fee' => $delivery_fee,
        'cart_total' => $cart_total,
        'cart_count' => (int)$t_data['count']
    ]);
} else {
    echo json_encode(['success' => false, 'message' => 'Item not found in cart']);
}
?>
