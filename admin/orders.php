<?php
require_once __DIR__ . '/../config/db.php';

// Admin Auth Check
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    if(!empty($_SERVER['HTTP_X_REQUESTED_WITH']) && strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) == 'xmlhttprequest') {
        echo json_encode(['success' => false, 'message' => 'Unauthorized']);
        exit();
    }
    header("Location: ../index.php");
    exit();
}

// Handle AJAX Status Update
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'update_status') {
    header('Content-Type: application/json');
    $id = (int)$_POST['id'];
    $status = in_array($_POST['status'], ['pending','confirmed','shipped','delivered','cancelled']) ? $_POST['status'] : 'pending';
    
    $uq = "UPDATE orders SET status = ? WHERE id = ?";
    $us = mysqli_prepare($conn, $uq);
    mysqli_stmt_bind_param($us, "si", $status, $id);
    if(mysqli_stmt_execute($us)) {
        echo json_encode(['success' => true]);
    } else {
        echo json_encode(['success' => false, 'message' => 'Database update failed']);
    }
    exit();
}

$query = "SELECT o.*, u.name as customer_name, u.email 
          FROM orders o 
          JOIN users u ON o.user_id = u.id 
          ORDER BY o.created_at DESC";
$result = mysqli_query($conn, $query);

function getStatusBadgeClasses($status) {
    $classes = [
        'pending'   => 'bg-yellow-100 text-yellow-800',
        'confirmed' => 'bg-blue-100 text-blue-800',
        'shipped'   => 'bg-purple-100 text-purple-800',
        'delivered' => 'bg-green-100 text-green-800',
        'cancelled' => 'bg-red-100 text-red-800'
    ];
    return $classes[$status] ?? 'bg-gray-100 text-gray-800';
}

require_once __DIR__ . '/../includes/header.php';
?>

<div class="bg-[var(--cream)] pt-24 pb-16 min-h-screen">
    <div class="container mx-auto px-4 md:px-6">
        <!-- Admin Navigation -->
        <div class="flex flex-col md:flex-row justify-between items-center mb-10 gap-4">
            <h1 class="text-3xl font-heading font-bold text-[var(--deep-green)]">Orders Management</h1>
            <div class="flex flex-wrap gap-2 text-sm font-medium">
                <a href="index.php" class="px-4 py-2 bg-white text-[var(--deep-green)] border border-[var(--deep-green)] rounded-lg hover:bg-[var(--deep-green)] hover:text-white transition">Dashboard</a>
                <a href="products.php" class="px-4 py-2 bg-white text-[var(--deep-green)] border border-[var(--deep-green)] rounded-lg hover:bg-[var(--deep-green)] hover:text-white transition">Products</a>
                <a href="orders.php" class="px-4 py-2 bg-[var(--deep-green)] text-white rounded-lg">Orders</a>
                <a href="users.php" class="px-4 py-2 bg-white text-[var(--deep-green)] border border-[var(--deep-green)] rounded-lg hover:bg-[var(--deep-green)] hover:text-white transition">Users</a>
            </div>
        </div>
        
        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
            <div class="p-6 border-b border-gray-100">
                <h2 class="text-xl font-heading font-semibold text-[var(--deep-green)]">All Orders</h2>
            </div>
            
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse min-w-[800px]">
                    <thead class="bg-gray-50 text-xs uppercase text-gray-500 tracking-wider font-light">
                        <tr>
                            <th class="px-6 py-4 font-medium">Order ID</th>
                            <th class="px-6 py-4 font-medium">Customer</th>
                            <th class="px-6 py-4 font-medium">Date & Time</th>
                            <th class="px-6 py-4 font-medium">Total Amount</th>
                            <th class="px-6 py-4 font-medium">Status Control</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                        <?php while($order = mysqli_fetch_assoc($result)): 
                            $statsClass = getStatusBadgeClasses($order['status']);
                        ?>
                            <tr class="hover:bg-gray-50 text-sm">
                                <td class="px-6 py-4 font-medium text-[var(--charcoal)]">
                                    ORD-<?php echo str_pad($order['id'], 6, "0", STR_PAD_LEFT); ?>
                                </td>
                                <td class="px-6 py-4">
                                    <div class="font-medium text-[var(--charcoal)]"><?php echo htmlspecialchars($order['customer_name']); ?></div>
                                    <div class="text-xs text-gray-400"><?php echo htmlspecialchars($order['email']); ?></div>
                                </td>
                                <td class="px-6 py-4 text-gray-500">
                                    <?php echo date('M j, Y H:i', strtotime($order['created_at'])); ?>
                                </td>
                                <td class="px-6 py-4 font-medium text-[var(--deep-green)]">
                                    ₹<?php echo number_format($order['total_amount'], 2); ?>
                                </td>
                                <td class="px-6 py-4">
                                    <!-- Dynamic Select dropdown for Status -->
                                    <select onchange="updateOrderStatus(<?php echo $order['id']; ?>, this)" 
                                            class="status-select px-3 py-1.5 rounded-full text-xs font-bold uppercase transition focus:outline-none cursor-pointer border border-transparent hover:border-gray-300 <?php echo $statsClass; ?>">
                                        <option value="pending" class="bg-white text-gray-800" <?php echo $order['status']=='pending'?'selected':''; ?>>Pending</option>
                                        <option value="confirmed" class="bg-white text-gray-800" <?php echo $order['status']=='confirmed'?'selected':''; ?>>Confirmed</option>
                                        <option value="shipped" class="bg-white text-gray-800" <?php echo $order['status']=='shipped'?'selected':''; ?>>Shipped</option>
                                        <option value="delivered" class="bg-white text-gray-800" <?php echo $order['status']=='delivered'?'selected':''; ?>>Delivered</option>
                                        <option value="cancelled" class="bg-white text-gray-800" <?php echo $order['status']=='cancelled'?'selected':''; ?>>Cancelled</option>
                                    </select>
                                </td>
                            </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<script>
// Keep mapping for updating colours on change
const statusClasses = {
    'pending': 'bg-yellow-100 text-yellow-800',
    'confirmed': 'bg-blue-100 text-blue-800',
    'shipped': 'bg-purple-100 text-purple-800',
    'delivered': 'bg-green-100 text-green-800',
    'cancelled': 'bg-red-100 text-red-800'
};

function updateOrderStatus(id, selectElement) {
    const newStatus = selectElement.value;
    
    // Optimistic UI Class update
    Object.values(statusClasses).forEach(cls => {
        const parts = cls.split(' ');
        parts.forEach(p => selectElement.classList.remove(p));
    });
    
    const newClasses = statusClasses[newStatus].split(' ');
    newClasses.forEach(p => selectElement.classList.add(p));
    
    const formData = new FormData();
    formData.append('action', 'update_status');
    formData.append('id', id);
    formData.append('status', newStatus);
    
    fetch('orders.php', {
        method: 'POST',
        body: formData,
        headers: {'X-Requested-With': 'XMLHttpRequest'}
    })
    .then(res => res.json())
    .then(data => {
        if(data.success) {
            if(typeof showToast === 'function') showToast('Order status updated', 'success');
        } else {
            if(typeof showToast === 'function') showToast('Failed to update status', 'error');
        }
    })
    .catch(err => {
        if(typeof showToast === 'function') showToast('Network error', 'error');
        console.error(err);
    });
}
</script>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
