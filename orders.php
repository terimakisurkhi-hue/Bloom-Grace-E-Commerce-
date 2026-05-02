<?php
require_once __DIR__ . '/config/db.php';
require_once __DIR__ . '/includes/auth_check.php';
require_once __DIR__ . '/includes/header.php';

$user_id = $_SESSION['user_id'];

// Get all orders for this user
$query = "SELECT * FROM orders WHERE user_id = $user_id ORDER BY created_at DESC";
$result = mysqli_query($conn, $query);

function getStatusBadge($status) {
    $classes = [
        'pending'   => 'bg-yellow-100 text-yellow-800',
        'confirmed' => 'bg-blue-100 text-blue-800',
        'shipped'   => 'bg-purple-100 text-purple-800',
        'delivered' => 'bg-green-100 text-green-800',
        'cancelled' => 'bg-red-100 text-red-800'
    ];
    $class = $classes[$status] ?? 'bg-gray-100 text-gray-800';
    $label = ucfirst($status);
    return "<span class='px-3 py-1 rounded-full text-xs font-semibold $class'>$label</span>";
}
?>

<div class="bg-[var(--cream)] pt-24 pb-16 min-h-screen">
    <div class="container mx-auto px-4 md:px-6 max-w-4xl">
        <h1 class="text-3xl md:text-4xl font-heading font-bold text-[var(--deep-green)] mb-10">My Orders</h1>
        
        <?php if (mysqli_num_rows($result) === 0): ?>
            <div class="bg-white rounded-2xl p-12 text-center shadow-sm border border-gray-100 flex flex-col items-center">
                <div class="w-16 h-16 bg-gray-50 rounded-full flex items-center justify-center text-gray-300 text-2xl mb-6">
                    <i class="fas fa-box-open"></i>
                </div>
                <h3 class="text-xl font-medium text-[var(--charcoal)] mb-2">No orders yet</h3>
                <p class="text-gray-500 font-light mb-8">You haven't placed any orders with us. Time to treat yourself!</p>
                <a href="shop.php" class="btn-primary">Browse Collection</a>
            </div>
        <?php else: ?>
            <div class="space-y-6">
                <?php while ($order = mysqli_fetch_assoc($result)): 
                    $order_id = $order['id'];
                    $formatted_id = 'ORD-' . str_pad($order_id, 6, "0", STR_PAD_LEFT);
                    
                    // Fetch items for this order
                    $i_query = "SELECT oi.quantity, oi.unit_price, p.name, p.image_url 
                                FROM order_items oi 
                                JOIN products p ON oi.product_id = p.id 
                                WHERE oi.order_id = $order_id";
                    $i_result = mysqli_query($conn, $i_query);
                ?>
                    <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden accordion-item">
                        <!-- Order Header (Clickable) -->
                        <div class="p-6 flex flex-col md:flex-row justify-between items-start md:items-center cursor-pointer hover:bg-gray-50 transition" onclick="this.nextElementSibling.classList.toggle('hidden')">
                            <div class="flex-grow mb-4 md:mb-0">
                                <div class="flex items-center gap-4 mb-2">
                                    <h3 class="text-lg font-bold text-[var(--deep-green)]"><?php echo $formatted_id; ?></h3>
                                    <?php echo getStatusBadge($order['status']); ?>
                                </div>
                                <div class="text-sm text-gray-500 font-light">
                                    Placed on <?php echo date('F j, Y', strtotime($order['created_at'])); ?> &bull; ₹<?php echo number_format($order['total_amount'], 2); ?>
                                </div>
                            </div>
                            <div class="text-[var(--rose-gold)] flex items-center gap-2">
                                <span class="text-sm font-medium">View Details</span>
                                <i class="fas fa-chevron-down text-xs"></i>
                            </div>
                        </div>
                        
                        <!-- Order Details (Hidden by default) -->
                        <div class="hidden border-t border-gray-100 bg-gray-50/50 p-6">
                            <div class="flex flex-col md:flex-row gap-8">
                                <!-- Items List -->
                                <div class="w-full md:w-2/3">
                                    <h4 class="font-semibold text-[var(--charcoal)] mb-4 text-sm uppercase tracking-wider">Items in Order</h4>
                                    <div class="space-y-4">
                                        <?php while ($item = mysqli_fetch_assoc($i_result)): ?>
                                            <div class="flex items-center gap-4">
                                                <div class="w-16 h-16 rounded border border-gray-200 overflow-hidden flex-shrink-0 bg-white">
                                                    <img src="<?php echo htmlspecialchars($item['image_url']); ?>" class="w-full h-full object-cover">
                                                </div>
                                                <div class="flex-grow">
                                                    <div class="font-medium text-[var(--charcoal)]"><?php echo htmlspecialchars($item['name']); ?></div>
                                                    <div class="text-sm text-gray-500">Qty: <?php echo $item['quantity']; ?> &times; ₹<?php echo number_format($item['unit_price'], 2); ?></div>
                                                </div>
                                                <div class="font-medium text-[var(--charcoal)]">
                                                    ₹<?php echo number_format($item['quantity'] * $item['unit_price'], 2); ?>
                                                </div>
                                            </div>
                                        <?php endwhile; ?>
                                    </div>
                                </div>
                                
                                <!-- Delivery Address -->
                                <div class="w-full md:w-1/3">
                                    <h4 class="font-semibold text-[var(--charcoal)] mb-4 text-sm uppercase tracking-wider">Delivery Details</h4>
                                    <div class="bg-white p-4 rounded-lg border border-gray-100 text-sm font-light text-gray-600 leading-relaxed">
                                        <?php echo nl2br(htmlspecialchars($order['address'])); ?><br><br>
                                        <i class="fas fa-phone-alt text-[var(--rose-gold)] mr-2"></i> <?php echo htmlspecialchars($order['phone']); ?>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                <?php endwhile; ?>
            </div>
        <?php endif; ?>
    </div>
</div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
