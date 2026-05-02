<?php
require_once __DIR__ . '/../config/db.php';

// Admin Auth Check
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../index.php");
    exit();
}

require_once __DIR__ . '/../includes/header.php';

$query = "SELECT id, name, email, role, created_at FROM users ORDER BY created_at DESC";
$result = mysqli_query($conn, $query);
?>

<div class="bg-[var(--cream)] pt-24 pb-16 min-h-screen">
    <div class="container mx-auto px-4 md:px-6">
        <!-- Admin Navigation -->
        <div class="flex flex-col md:flex-row justify-between items-center mb-10 gap-4">
            <h1 class="text-3xl font-heading font-bold text-[var(--deep-green)]">User Management</h1>
            <div class="flex flex-wrap gap-2 text-sm font-medium">
                <a href="index.php" class="px-4 py-2 bg-white text-[var(--deep-green)] border border-[var(--deep-green)] rounded-lg hover:bg-[var(--deep-green)] hover:text-white transition">Dashboard</a>
                <a href="products.php" class="px-4 py-2 bg-white text-[var(--deep-green)] border border-[var(--deep-green)] rounded-lg hover:bg-[var(--deep-green)] hover:text-white transition">Products</a>
                <a href="orders.php" class="px-4 py-2 bg-white text-[var(--deep-green)] border border-[var(--deep-green)] rounded-lg hover:bg-[var(--deep-green)] hover:text-white transition">Orders</a>
                <a href="users.php" class="px-4 py-2 bg-[var(--deep-green)] text-white rounded-lg">Users</a>
            </div>
        </div>
        
        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
            <div class="p-6 border-b border-gray-100">
                <h2 class="text-xl font-heading font-semibold text-[var(--deep-green)]">All Registered Users</h2>
            </div>
            
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead class="bg-gray-50 text-xs uppercase text-gray-500 tracking-wider font-light">
                        <tr>
                            <th class="px-6 py-4 font-medium">ID</th>
                            <th class="px-6 py-4 font-medium">Name</th>
                            <th class="px-6 py-4 font-medium">Email</th>
                            <th class="px-6 py-4 font-medium">Role</th>
                            <th class="px-6 py-4 font-medium">Joined Date</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                        <?php while($user = mysqli_fetch_assoc($result)): ?>
                            <tr class="hover:bg-gray-50 text-sm">
                                <td class="px-6 py-4 text-gray-500">#<?php echo $user['id']; ?></td>
                                <td class="px-6 py-4 font-medium text-[var(--charcoal)]"><?php echo htmlspecialchars($user['name']); ?></td>
                                <td class="px-6 py-4 text-gray-600"><?php echo htmlspecialchars($user['email']); ?></td>
                                <td class="px-6 py-4">
                                    <?php if($user['role'] === 'admin'): ?>
                                        <span class="px-2 py-1 rounded bg-[var(--rose-gold)]/20 text-[var(--rose-gold)] text-xs font-bold uppercase">Admin</span>
                                    <?php else: ?>
                                        <span class="px-2 py-1 rounded bg-gray-100 text-gray-600 text-xs font-bold uppercase">User</span>
                                    <?php endif; ?>
                                </td>
                                <td class="px-6 py-4 text-gray-500"><?php echo date('M j, Y', strtotime($user['created_at'])); ?></td>
                            </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            </div>
        </div>
        
    </div>
</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
