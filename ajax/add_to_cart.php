<?php
header('Content-Type: application/json');
require_once __DIR__ . '/../config/db.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(['success' => false, 'message' => 'Invalid request method']);
    exit;
}

if (!isset($_SESSION['user_id'])) {
    // Return error telling JS to redirect
    echo json_encode(['success' => false, 'message' => 'Please login first', 'redirect' => 'login.php?redirect=' . urlencode($_SERVER['HTTP_REFERER'])]);
    exit;
}

$user_id = $_SESSION['user_id'];
$product_id = isset($_POST['product_id']) ? (int)$_POST['product_id'] : 0;
$quantity = isset($_POST['quantity']) ? (int)$_POST['quantity'] : 1;

if ($product_id <= 0 || $quantity <= 0) {
    echo json_encode(['success' => false, 'message' => 'Invalid product or quantity']);
    exit;
}

// Check stock and existence
$query = "SELECT stock FROM products WHERE id = ?";
$stmt = mysqli_prepare($conn, $query);
if ($stmt) {
    mysqli_stmt_bind_param($stmt, "i", $product_id);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
    if ($row = mysqli_fetch_assoc($result)) {
        if ($row['stock'] < $quantity) {
            echo json_encode(['success' => false, 'message' => 'Not enough stock available']);
            exit;
        }
    } else {
        echo json_encode(['success' => false, 'message' => 'Product not found']);
        exit;
    }
}

// Check if already in cart
$cart_query = "SELECT id, quantity FROM cart WHERE user_id = ? AND product_id = ?";
$cart_stmt = mysqli_prepare($conn, $cart_query);
if ($cart_stmt) {
    mysqli_stmt_bind_param($cart_stmt, "ii", $user_id, $product_id);
    mysqli_stmt_execute($cart_stmt);
    $cart_result = mysqli_stmt_get_result($cart_stmt);
    
    if ($cart_row = mysqli_fetch_assoc($cart_result)) {
        // Update quantity
        $new_qty = $cart_row['quantity'] + $quantity;
        $update_query = "UPDATE cart SET quantity = ? WHERE id = ?";
        $u_stmt = mysqli_prepare($conn, $update_query);
        mysqli_stmt_bind_param($u_stmt, "ii", $new_qty, $cart_row['id']);
        mysqli_stmt_execute($u_stmt);
    } else {
        // Insert new
        $insert_query = "INSERT INTO cart (user_id, product_id, quantity) VALUES (?, ?, ?)";
        $i_stmt = mysqli_prepare($conn, $insert_query);
        mysqli_stmt_bind_param($i_stmt, "iii", $user_id, $product_id, $quantity);
        mysqli_stmt_execute($i_stmt);
    }
}

// Get new cart count
$cc_res = mysqli_query($conn, "SELECT SUM(quantity) AS count FROM cart WHERE user_id = $user_id");
$cart_count = 0;
if ($cc_res && $row = mysqli_fetch_assoc($cc_res)) {
    $cart_count = (int)$row['count'];
}

echo json_encode([
    'success' => true, 
    'message' => 'Added to cart successfully',
    'cart_count' => $cart_count
]);
?>
