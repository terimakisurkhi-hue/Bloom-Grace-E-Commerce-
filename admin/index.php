<?php
require_once __DIR__ . '/../config/db.php';

// Admin Auth Check
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../index.php");
    exit();
}

require_once __DIR__ . '/../includes/header.php';

// Fetch stats
$stats = [
    'products' => 0,
    'orders' => 0,
    'users' => 0,
    'revenue' => 0.00
];

$res1 = mysqli_query($conn, "SELECT COUNT(*) as `count` FROM products");
if ($row = mysqli_fetch_assoc($res1)) $stats['products'] = $row['count'];

$res2 = mysqli_query($conn, "SELECT COUNT(*) as `count`, SUM(total_amount) as rev FROM orders");
if ($row = mysqli_fetch_assoc($res2)) {
    $stats['orders'] = $row['count'];
    $stats['revenue'] = $row['rev'] ? $row['rev'] : 0.00;
}

$res3 = mysqli_query($conn, "SELECT COUNT(*) as `count` FROM users WHERE role='user'");
if ($row = mysqli_fetch_assoc($res3)) $stats['users'] = $row['count'];

// Recent orders
$recent_query = "SELECT o.id, o.total_amount, o.status, o.created_at, u.name as customer_name 
                 FROM orders o 
                 JOIN users u ON o.user_id = u.id 
                 ORDER BY o.created_at DESC LIMIT 10";
$recent_result = mysqli_query($conn, $recent_query);

function getStatusBadge($status) {
    $classes = [
        'pending'   => 'bg-yellow-100 text-yellow-800',
        'confirmed' => 'bg-blue-100 text-blue-800',
        'shipped'   => 'bg-purple-100 text-purple-800',
        'delivered' => 'bg-green-100 text-green-800',
        'cancelled' => 'bg-red-100 text-red-800'
    ];
    $class = $classes[$status] ?? 'bg-gray-100 text-gray-800';
    return "<span class='px-2 py-1 rounded-full text-xs font-semibold $class'>" . ucfirst($status) . "</span>";
}
?>

<div class="bg-[var(--cream)] pt-24 pb-16 min-h-screen">
    <div class="container mx-auto px-4 md:px-6">
        <!-- Admin Navigation -->
        <div class="flex flex-col md:flex-row justify-between items-center mb-10 gap-4">
            <h1 class="text-3xl font-heading font-bold text-[var(--deep-green)]">Admin Dashboard</h1>
            <div class="flex flex-wrap gap-2 text-sm font-medium">
                <a href="index.php" class="px-4 py-2 bg-[var(--deep-green)] text-white rounded-lg">Dashboard</a>
                <a href="products.php" class="px-4 py-2 bg-white text-[var(--deep-green)] border border-[var(--deep-green)] rounded-lg hover:bg-[var(--deep-green)] hover:text-white transition">Products</a>
                <a href="orders.php" class="px-4 py-2 bg-white text-[var(--deep-green)] border border-[var(--deep-green)] rounded-lg hover:bg-[var(--deep-green)] hover:text-white transition">Orders</a>
                <a href="users.php" class="px-4 py-2 bg-white text-[var(--deep-green)] border border-[var(--deep-green)] rounded-lg hover:bg-[var(--deep-green)] hover:text-white transition">Users</a>
            </div>
        </div>
        
        <!-- Stats Cards -->
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6 mb-10">
            <div class="bg-white p-6 rounded-2xl shadow-sm border border-gray-100 border-l-4 border-l-[var(--deep-green)]">
                <div class="text-gray-500 font-light text-sm mb-1 uppercase tracking-wider">Total Products</div>
                <div class="text-3xl font-bold text-[var(--charcoal)]"><?php echo $stats['products']; ?></div>
            </div>
            <div class="bg-white p-6 rounded-2xl shadow-sm border border-gray-100 border-l-4 border-l-[var(--rose-gold)]">
                <div class="text-gray-500 font-light text-sm mb-1 uppercase tracking-wider">Total Orders</div>
                <div class="text-3xl font-bold text-[var(--charcoal)]"><?php echo $stats['orders']; ?></div>
            </div>
            <div class="bg-white p-6 rounded-2xl shadow-sm border border-gray-100 border-l-4 border-l-[var(--blush)]">
                <div class="text-gray-500 font-light text-sm mb-1 uppercase tracking-wider">Total Users</div>
                <div class="text-3xl font-bold text-[var(--charcoal)]"><?php echo $stats['users']; ?></div>
            </div>
            <div class="bg-white p-6 rounded-2xl shadow-sm border border-gray-100 border-l-4 border-l-green-600">
                <div class="text-gray-500 font-light text-sm mb-1 uppercase tracking-wider">Total Revenue</div>
                <div class="text-3xl font-bold text-[var(--charcoal)]">₹<?php echo number_format($stats['revenue'], 2); ?></div>
            </div>
        </div>
        
        <!-- Recent Orders -->
        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
            <div class="p-6 border-b border-gray-100 flex justify-between items-center">
                <h2 class="text-xl font-heading font-semibold text-[var(--deep-green)]">Recent Orders</h2>
                <a href="orders.php" class="text-sm text-[var(--rose-gold)] hover:underline">View All</a>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead class="bg-gray-50 text-xs uppercase text-gray-500 tracking-wider font-light">
                        <tr>
                            <th class="px-6 py-4 font-medium">Order ID</th>
                            <th class="px-6 py-4 font-medium">Customer</th>
                            <th class="px-6 py-4 font-medium">Date</th>
                            <th class="px-6 py-4 font-medium">Total</th>
                            <th class="px-6 py-4 font-medium">Status</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                        <?php if (mysqli_num_rows($recent_result) > 0): ?>
                            <?php while($order = mysqli_fetch_assoc($recent_result)): ?>
                                <tr class="hover:bg-gray-50 text-sm">
                                    <td class="px-6 py-4 font-medium text-[var(--charcoal)]">ORD-<?php echo str_pad($order['id'], 6, "0", STR_PAD_LEFT); ?></td>
                                    <td class="px-6 py-4 text-gray-600"><?php echo htmlspecialchars($order['customer_name']); ?></td>
                                    <td class="px-6 py-4 text-gray-500"><?php echo date('M j, Y H:i', strtotime($order['created_at'])); ?></td>
                                    <td class="px-6 py-4 font-medium">₹<?php echo number_format($order['total_amount'], 2); ?></td>
                                    <td class="px-6 py-4"><?php echo getStatusBadge($order['status']); ?></td>
                                </tr>
                            <?php endwhile; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="5" class="px-6 py-8 text-center text-gray-500">No orders found.</td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
        
    </div>
</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
