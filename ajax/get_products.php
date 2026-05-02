<?php
header('Content-Type: application/json');
require_once __DIR__ . '/../config/db.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(['success' => false, 'message' => 'Invalid request method']);
    exit;
}

$page = isset($_POST['page']) ? max(1, (int)$_POST['page']) : 1;
$limit = 9;
$offset = ($page - 1) * $limit;

$where_clauses = ["1=1"];
$params = [];
$types = "";

// Search filter
if (!empty($_POST['search'])) {
    $search = "%" . $_POST['search'] . "%";
    $where_clauses[] = "(p.name LIKE ? OR p.description LIKE ?)";
    $params[] = $search;
    $params[] = $search;
    $types .= "ss";
}

// Price filter
$min_price = isset($_POST['min_price']) ? (float)$_POST['min_price'] : 0;
$max_price = isset($_POST['max_price']) ? (float)$_POST['max_price'] : 2000;

$where_clauses[] = "p.price BETWEEN ? AND ?";
$params[] = $min_price;
$params[] = $max_price;
$types .= "dd";

// Categories filter
if (!empty($_POST['category_ids']) && is_array($_POST['category_ids'])) {
    $cat_ids = array_map('intval', $_POST['category_ids']);
    $placeholders = implode(',', array_fill(0, count($cat_ids), '?'));
    $where_clauses[] = "p.category_id IN ($placeholders)";
    foreach ($cat_ids as $cid) {
        $params[] = $cid;
        $types .= "i";
    }
}

$where_sql = implode(' AND ', $where_clauses);

// Count query for pagination (optional, but requested implicitly by pagination)
// We'll focus just on the card HTML as per instructions
$query = "SELECT p.*, c.name as category_name 
          FROM products p 
          LEFT JOIN categories c ON p.category_id = c.id 
          WHERE $where_sql 
          ORDER BY p.created_at DESC 
          LIMIT ? OFFSET ?";

$params[] = $limit;
$params[] = $offset;
$types .= "ii";

$stmt = mysqli_prepare($conn, $query);
if ($stmt) {
    if (!empty($params)) {
        mysqli_stmt_bind_param($stmt, $types, ...$params);
    }
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
    
    $html = "";
    
    if (mysqli_num_rows($result) > 0) {
        while ($row = mysqli_fetch_assoc($result)) {
            $html .= '<div class="product-card group relative">';
            $html .= '<a href="product.php?id=' . $row['id'] . '" class="block overflow-hidden relative">';
            $html .= '<img src="' . htmlspecialchars($row['image_url']) . '" alt="' . htmlspecialchars($row['name']) . '" class="product-image transition-transform duration-700 group-hover:scale-110">';
            $html .= '<div class="absolute top-4 left-4 bg-white/90 backdrop-blur-sm px-3 py-1 rounded-full text-xs font-semibold text-[var(--deep-green)] shadow-sm">';
            $html .= htmlspecialchars($row['category_name'] ?? 'Flower');
            $html .= '</div></a>';
            $html .= '<div class="p-5">';
            $html .= '<a href="product.php?id=' . $row['id'] . '">';
            $html .= '<h3 class="text-lg font-heading font-semibold text-[var(--charcoal)] mb-1 hover:text-[var(--rose-gold)] transition">' . htmlspecialchars($row['name']) . '</h3>';
            $html .= '</a>';
            $html .= '<div class="flex justify-between items-center mt-4">';
            $html .= '<span class="text-lg font-medium text-[var(--deep-green)]">₹' . number_format($row['price'], 2) . '</span>';
            $html .= '<button class="w-10 h-10 rounded-full bg-[var(--cream)] text-[var(--deep-green)] flex items-center justify-center hover:bg-[var(--rose-gold)] hover:text-white transition shadow-sm" data-add-cart data-product-id="' . $row['id'] . '" title="Add to Cart">';
            $html .= '<i class="fas fa-shopping-bag"></i></button>';
            $html .= '</div></div></div>';
        }
    } else {
        $html = '<div class="col-span-full py-12 text-center text-gray-500 font-light">No products found matching your criteria. Try adjusting your filters.</div>';
    }
    
    echo json_encode(['success' => true, 'html' => $html]);
} else {
    echo json_encode(['success' => false, 'message' => 'Database query failed']);
}
?>
