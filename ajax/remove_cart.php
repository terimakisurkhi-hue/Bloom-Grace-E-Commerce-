<?php
header('Content-Type: application/json');
require_once __DIR__ . '/../config/db.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !isset($_SESSION['user_id'])) {
    echo json_encode(['success' => false, 'message' => 'Unauthorized request']);
    exit;
}

$user_id = $_SESSION['user_id'];
$cart_id = isset($_POST['cart_id']) ? (int)$_POST['cart_id'] : 0;

if ($cart_id <= 0) {
    echo json_encode(['success' => false, 'message' => 'Invalid data']);
    exit;
}

// Delete item belonging to user
$dq = "DELETE FROM cart WHERE id = ? AND user_id = ?";
$ds = mysqli_prepare($conn, $dq);
mysqli_stmt_bind_param($ds, "ii", $cart_id, $user_id);
mysqli_stmt_execute($ds);

if (mysqli_stmt_affected_rows($ds) > 0) {
    // Calculate new totals
    $totals_q = "SELECT SUM(c.quantity) as count, SUM(c.quantity * p.price) as subtotal 
                 FROM cart c JOIN products p ON c.product_id = p.id 
                 WHERE c.user_id = $user_id";
    $t_res = mysqli_query($conn, $totals_q);
    $t_data = mysqli_fetch_assoc($t_res);
    
    $cart_subtotal = (float)$t_data['subtotal'];
    $delivery_fee = ($cart_subtotal > 0 && $cart_subtotal <= 999) ? 50.00 : 0.00;
    
    echo json_encode([
        'success' => true,
        'cart_subtotal' => $cart_subtotal,
        'delivery_fee' => $delivery_fee,
        'cart_total' => $cart_subtotal + $delivery_fee,
        'cart_count' => (int)$t_data['count']
    ]);
} else {
    echo json_encode(['success' => false, 'message' => 'Item not found or already removed']);
}
?>
