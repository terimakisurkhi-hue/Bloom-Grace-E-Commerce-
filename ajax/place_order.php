<?php
header('Content-Type: application/json');
require_once __DIR__ . '/../config/db.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !isset($_SESSION['user_id'])) {
    echo json_encode(['success' => false, 'message' => 'Unauthorized request']);
    exit;
}

$user_id = $_SESSION['user_id'];
$name = trim($_POST['name'] ?? '');
$phone = trim($_POST['phone'] ?? '');
$address_line = trim($_POST['address'] ?? '');
$city = trim($_POST['city'] ?? '');
$state = trim($_POST['state'] ?? '');
$pincode = trim($_POST['pincode'] ?? '');

if (empty($name) || empty($phone) || empty($address_line) || empty($city) || empty($state) || empty($pincode)) {
    echo json_encode(['success' => false, 'message' => 'Please fill all required address fields']);
    exit;
}

// Format full address
$full_address = "$name\n$address_line\n$city, $state - $pincode";

// Begin Transaction
mysqli_begin_transaction($conn);

try {
    // 1. Get Cart Items
    $c_query = "SELECT c.quantity, p.id as product_id, p.price, p.stock 
                FROM cart c 
                JOIN products p ON c.product_id = p.id 
                WHERE c.user_id = $user_id FOR UPDATE";
    $c_result = mysqli_query($conn, $c_query);
    
    if (!$c_result || mysqli_num_rows($c_result) === 0) {
        throw new Exception("Cart is empty");
    }
    
    $cart_items = [];
    $subtotal = 0;
    
    while ($row = mysqli_fetch_assoc($c_result)) {
        if ($row['quantity'] > $row['stock']) {
            throw new Exception("Product ID {$row['product_id']} is out of stock or insufficient quantity available.");
        }
        $cart_items[] = $row;
        $subtotal += ($row['price'] * $row['quantity']);
    }
    
    $delivery_fee = ($subtotal > 0 && $subtotal <= 999) ? 50.00 : 0.00;
    $total_amount = $subtotal + $delivery_fee;
    
    // 2. Insert Order
    $o_query = "INSERT INTO orders (user_id, total_amount, address, phone) VALUES (?, ?, ?, ?)";
    $o_stmt = mysqli_prepare($conn, $o_query);
    mysqli_stmt_bind_param($o_stmt, "idss", $user_id, $total_amount, $full_address, $phone);
    
    if (!mysqli_stmt_execute($o_stmt)) {
        throw new Exception("Failed to create order");
    }
    
    $order_id = mysqli_insert_id($conn);
    
    // 3. Insert Order Items & Update Stock
    $oi_query = "INSERT INTO order_items (order_id, product_id, quantity, unit_price) VALUES (?, ?, ?, ?)";
    $oi_stmt = mysqli_prepare($conn, $oi_query);
    
    $s_query = "UPDATE products SET stock = stock - ? WHERE id = ?";
    $s_stmt = mysqli_prepare($conn, $s_query);
    
    foreach ($cart_items as $item) {
        mysqli_stmt_bind_param($oi_stmt, "iiid", $order_id, $item['product_id'], $item['quantity'], $item['price']);
        mysqli_stmt_execute($oi_stmt);
        
        mysqli_stmt_bind_param($s_stmt, "ii", $item['quantity'], $item['product_id']);
        mysqli_stmt_execute($s_stmt);
    }
    
    // 4. Clear Cart
    $d_query = "DELETE FROM cart WHERE user_id = ?";
    $d_stmt = mysqli_prepare($conn, $d_query);
    mysqli_stmt_bind_param($d_stmt, "i", $user_id);
    mysqli_stmt_execute($d_stmt);
    
    mysqli_commit($conn);
    
    echo json_encode([
        'success' => true, 
        'message' => 'Order placed successfully',
        'order_id' => 'ORD-' . str_pad($order_id, 6, "0", STR_PAD_LEFT)
    ]);
    
} catch (Exception $e) {
    mysqli_rollback($conn);
    echo json_encode(['success' => false, 'message' => $e->getMessage()]);
}
?>
