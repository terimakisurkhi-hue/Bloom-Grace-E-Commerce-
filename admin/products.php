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

// Handle AJAX Delete
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'delete') {
    header('Content-Type: application/json');
    $id = (int)$_POST['id'];
    $dq = "DELETE FROM products WHERE id = ?";
    $ds = mysqli_prepare($conn, $dq);
    mysqli_stmt_bind_param($ds, "i", $id);
    if(mysqli_stmt_execute($ds)) {
        echo json_encode(['success' => true]);
    } else {
        echo json_encode(['success' => false, 'message' => 'Database error']);
    }
    exit();
}

// Handle Add/Edit via standard POST
$toast_msg = '';
$toast_type = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && in_array($_POST['action'], ['add', 'edit'])) {
    $id = isset($_POST['id']) ? (int)$_POST['id'] : 0;
    $name = $_POST['name'];
    $category_id = $_POST['category_id'];
    $price = $_POST['price'];
    $stock = $_POST['stock'];
    $image_url = $_POST['image_url'];
    $description = $_POST['description'];
    $is_featured = isset($_POST['is_featured']) ? 1 : 0;
    
    if ($_POST['action'] === 'add') {
        $q = "INSERT INTO products (category_id, name, description, price, stock, image_url, is_featured) VALUES (?, ?, ?, ?, ?, ?, ?)";
        $s = mysqli_prepare($conn, $q);
        mysqli_stmt_bind_param($s, "issdisi", $category_id, $name, $description, $price, $stock, $image_url, $is_featured);
        if(mysqli_stmt_execute($s)) {
            $toast_msg = "Product added successfully";
            $toast_type = "success";
        } else {
            $toast_msg = "Failed to add product";
            $toast_type = "error";
        }
    } else if ($_POST['action'] === 'edit' && $id > 0) {
        $q = "UPDATE products SET category_id=?, name=?, description=?, price=?, stock=?, image_url=?, is_featured=? WHERE id=?";
        $s = mysqli_prepare($conn, $q);
        mysqli_stmt_bind_param($s, "issdisii", $category_id, $name, $description, $price, $stock, $image_url, $is_featured, $id);
        if(mysqli_stmt_execute($s)) {
            $toast_msg = "Product updated successfully";
            $toast_type = "success";
        } else {
            $toast_msg = "Failed to update product";
            $toast_type = "error";
        }
    }
}

$query = "SELECT p.*, c.name as cat_name FROM products p LEFT JOIN categories c ON p.category_id = c.id ORDER BY p.created_at DESC";
$result = mysqli_query($conn, $query);

$cat_query = "SELECT * FROM categories ORDER BY name ASC";
$cat_result = mysqli_query($conn, $cat_query);
$categories = [];
while($cRow = mysqli_fetch_assoc($cat_result)) $categories[] = $cRow;

require_once __DIR__ . '/../includes/header.php';
?>

<div class="bg-[var(--cream)] pt-24 pb-16 min-h-screen relative">
    <div class="container mx-auto px-4 md:px-6">
        
        <?php if($toast_msg): ?>
            <!-- Inline block for standard POST response -->
            <div class="mb-4 p-4 rounded-lg <?php echo $toast_type=='success'?'bg-green-100 text-green-800':'bg-red-100 text-red-800'; ?>">
                <?php echo htmlspecialchars($toast_msg); ?>
            </div>
            <!-- Hack to use existing toast JS if main.js is loaded -->
            <script>
                document.addEventListener('DOMContentLoaded', () => {
                    if(typeof showToast === 'function') {
                        showToast(<?php echo json_encode($toast_msg); ?>, <?php echo json_encode($toast_type); ?>);
                    }
                });
            </script>
        <?php endif; ?>

        <!-- Admin Navigation -->
        <div class="flex flex-col md:flex-row justify-between items-center mb-10 gap-4">
            <h1 class="text-3xl font-heading font-bold text-[var(--deep-green)]">Products Management</h1>
            <div class="flex flex-wrap gap-2 text-sm font-medium">
                <a href="index.php" class="px-4 py-2 bg-white text-[var(--deep-green)] border border-[var(--deep-green)] rounded-lg hover:bg-[var(--deep-green)] hover:text-white transition">Dashboard</a>
                <a href="products.php" class="px-4 py-2 bg-[var(--deep-green)] text-white rounded-lg">Products</a>
                <a href="orders.php" class="px-4 py-2 bg-white text-[var(--deep-green)] border border-[var(--deep-green)] rounded-lg hover:bg-[var(--deep-green)] hover:text-white transition">Orders</a>
                <a href="users.php" class="px-4 py-2 bg-white text-[var(--deep-green)] border border-[var(--deep-green)] rounded-lg hover:bg-[var(--deep-green)] hover:text-white transition">Users</a>
            </div>
        </div>
        
        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
            <div class="p-6 border-b border-gray-100 flex flex-col md:flex-row justify-between items-center gap-4">
                <h2 class="text-xl font-heading font-semibold text-[var(--deep-green)]">Inventory List</h2>
                <button onclick="openModal('add')" class="btn-primary flex items-center gap-2">
                    <i class="fas fa-plus text-xs"></i> Add Product
                </button>
            </div>
            
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead class="bg-gray-50 text-xs uppercase text-gray-500 tracking-wider font-light">
                        <tr>
                            <th class="px-6 py-4 font-medium w-16">Image</th>
                            <th class="px-6 py-4 font-medium">Name</th>
                            <th class="px-6 py-4 font-medium">Category</th>
                            <th class="px-6 py-4 font-medium">Price</th>
                            <th class="px-6 py-4 font-medium">Stock</th>
                            <th class="px-6 py-4 font-medium">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                        <?php while($item = mysqli_fetch_assoc($result)): ?>
                            <tr class="hover:bg-gray-50 text-sm" id="product-row-<?php echo $item['id']; ?>">
                                <td class="px-6 py-4">
                                    <div class="w-12 h-12 rounded border border-gray-200 overflow-hidden bg-white">
                                        <img src="<?php echo htmlspecialchars($item['image_url']); ?>" class="w-full h-full object-cover">
                                    </div>
                                </td>
                                <td class="px-6 py-4 font-medium text-[var(--charcoal)]">
                                    <?php echo htmlspecialchars($item['name']); ?>
                                    <?php if($item['is_featured']): ?>
                                        <span class="ml-2 inline-block px-1.5 py-0.5 rounded bg-[var(--rose-gold)]/20 text-[var(--rose-gold)] text-[10px] uppercase font-bold">Featured</span>
                                    <?php endif; ?>
                                </td>
                                <td class="px-6 py-4 text-gray-600"><?php echo htmlspecialchars($item['cat_name']); ?></td>
                                <td class="px-6 py-4 font-medium text-[var(--charcoal)]">₹<?php echo number_format($item['price'], 2); ?></td>
                                <td class="px-6 py-4">
                                    <?php if($item['stock'] > 10): ?>
                                        <span class="text-green-600 font-medium"><?php echo $item['stock']; ?></span>
                                    <?php elseif($item['stock'] > 0): ?>
                                        <span class="text-yellow-600 font-medium"><?php echo $item['stock']; ?></span>
                                    <?php else: ?>
                                        <span class="text-red-500 font-medium whitespace-nowrap">Out of Stock</span>
                                    <?php endif; ?>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <button class="text-blue-500 hover:text-blue-700 mr-3 px-2 py-1 transition edit-btn rounded bg-blue-50" 
                                            onclick='openModal("edit", <?php echo json_encode($item); ?>)'>
                                        <i class="fas fa-edit"></i> Edit
                                    </button>
                                    <button class="text-red-500 hover:text-red-700 px-2 py-1 transition rounded bg-red-50"
                                            onclick="deleteProduct(<?php echo $item['id']; ?>)">
                                        <i class="fas fa-trash-alt"></i> Delete
                                    </button>
                                </td>
                            </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<!-- Add / Edit Modal -->
<div id="product-modal" class="fixed inset-0 bg-black/50 z-[100] hidden flex items-center justify-center backdrop-blur-sm p-4 overflow-y-auto">
    <div class="bg-white rounded-2xl shadow-xl w-full max-w-2xl max-h-screen overflow-y-auto relative">
        <div class="p-6 border-b border-gray-100 flex justify-between items-center sticky top-0 bg-white z-10">
            <h2 id="modal-title" class="text-2xl font-heading font-bold text-[var(--deep-green)]">Add Product</h2>
            <button onclick="closeModal()" class="text-gray-400 hover:text-[var(--charcoal)] transition p-2">
                <i class="fas fa-times text-xl"></i>
            </button>
        </div>
        
        <div class="p-6 border-b border-gray-100 max-h-[70vh] overflow-y-auto">
            <form id="product-form" method="POST" action="products.php" class="space-y-5">
                <input type="hidden" name="action" id="form-action" value="add">
                <input type="hidden" name="id" id="form-id" value="">
                
                <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                    <div>
                        <label class="form-label">Product Name</label>
                        <input type="text" name="name" id="form-name" required class="input-minimal">
                    </div>
                    <div>
                        <label class="form-label">Category</label>
                        <select name="category_id" id="form-category" required class="input-minimal bg-transparent">
                            <?php foreach($categories as $cat): ?>
                                <option value="<?php echo $cat['id']; ?>"><?php echo htmlspecialchars($cat['name']); ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                </div>
                
                <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                    <div>
                        <label class="form-label">Price (₹)</label>
                        <input type="number" step="0.01" name="price" id="form-price" required class="input-minimal">
                    </div>
                    <div>
                        <label class="form-label">Stock Quantity</label>
                        <input type="number" name="stock" id="form-stock" required class="input-minimal">
                    </div>
                </div>
                
                <div>
                    <label class="form-label">Image URL</label>
                    <input type="url" name="image_url" id="form-img" required class="input-minimal" placeholder="https://images.unsplash.com/...">
                </div>
                
                <div>
                    <label class="form-label">Description</label>
                    <textarea name="description" id="form-desc" rows="4" class="w-full border border-gray-200 rounded-lg p-3 text-sm focus:outline-none focus:border-[var(--deep-green)] resize-none"></textarea>
                </div>
                
                <div class="pt-2">
                    <label class="flex items-center gap-3 cursor-pointer">
                        <input type="checkbox" name="is_featured" id="form-featured" class="custom-checkbox">
                        <span class="text-sm font-medium text-[var(--charcoal)]">Mark as Featured Product</span>
                    </label>
                </div>
            </form>
        </div>
        
        <div class="p-6 bg-gray-50 rounded-b-2xl flex justify-end gap-3 sticky bottom-0">
            <button onclick="closeModal()" class="px-6 py-2 rounded-full border border-gray-300 text-gray-600 hover:bg-gray-100 transition font-medium">Cancel</button>
            <button onclick="document.getElementById('product-form').submit()" class="btn-primary text-white font-medium">Save Product</button>
        </div>
    </div>
</div>

<script>
const modal = document.getElementById('product-modal');

function openModal(action, data = null) {
    document.getElementById('product-form').reset();
    document.getElementById('form-action').value = action;
    
    if (action === 'edit' && data) {
        document.getElementById('modal-title').textContent = 'Edit Product';
        document.getElementById('form-id').value = data.id;
        document.getElementById('form-name').value = data.name;
        document.getElementById('form-category').value = data.category_id;
        document.getElementById('form-price').value = data.price;
        document.getElementById('form-stock').value = data.stock;
        document.getElementById('form-img').value = data.image_url;
        document.getElementById('form-desc').value = data.description;
        document.getElementById('form-featured').checked = (data.is_featured == 1);
    } else {
        document.getElementById('modal-title').textContent = 'Add Product';
    }
    
    modal.classList.remove('hidden');
    document.body.style.overflow = 'hidden';
}

function closeModal() {
    modal.classList.add('hidden');
    document.body.style.overflow = 'auto';
}

function deleteProduct(id) {
    if(confirm('Are you sure you want to delete this product?')) {
        const formData = new FormData();
        formData.append('action', 'delete');
        formData.append('id', id);
        
        fetch('products.php', {
            method: 'POST',
            body: formData,
            headers: {'X-Requested-With': 'XMLHttpRequest'}
        })
        .then(res => res.json())
        .then(data => {
            if(data.success) {
                const tr = document.getElementById('product-row-' + id);
                if(tr) {
                     tr.style.opacity = '0';
                     setTimeout(() => tr.remove(), 300);
                }
                if(typeof showToast === 'function') showToast('Product deleted', 'success');
            } else {
                if(typeof showToast === 'function') showToast(data.message || 'Error deleting product', 'error');
                else alert('Error deleting product');
            }
        });
    }
}
</script>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
