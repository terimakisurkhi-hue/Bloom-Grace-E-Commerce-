<?php
require_once __DIR__ . '/config/db.php';
require_once __DIR__ . '/includes/header.php';

// Fetch all categories for sidebar
$cat_query = "SELECT * FROM categories ORDER BY name ASC";
$cat_result = mysqli_query($conn, $cat_query);

// Pre-check category if passed in URL
$preselected_cat = isset($_GET['category']) ? (int)$_GET['category'] : 0;
?>

<!-- Shop Header -->
<div class="bg-[var(--deep-green)] pt-24 pb-12 px-4 text-center">
    <h1 class="text-4xl md:text-5xl font-heading text-white mb-2">Our Collection</h1>
    <p class="font-light text-gray-300">Browse our exquisite selection of fresh flowers and elegant arrangements.</p>
</div>

<section class="py-12 px-4 md:px-6 container mx-auto">
    <div class="flex flex-col md:flex-row gap-8">
        
        <!-- Left Sidebar (Filters) -->
        <aside class="w-full md:w-1/4 lg:w-1/5">
            <div class="bg-white p-6 rounded-2xl shadow-sm sticky top-24 border border-gray-100">
                <div class="flex justify-between items-center md:mb-6 mb-2 cursor-pointer md:cursor-default" onclick="document.getElementById('mobile-filters').classList.toggle('hidden')">
                    <h3 class="text-xl font-heading font-semibold text-[var(--deep-green)]">Filters</h3>
                    <i class="fas fa-chevron-down md:hidden text-gray-400"></i>
                </div>
                
                <form id="shop-filters-form" class="md:block hidden" id="mobile-filters">
                    <!-- Search -->
                    <div class="mb-6">
                        <label class="form-label font-medium mb-2">Search</label>
                        <div class="relative">
                            <input type="text" name="search" placeholder="Search products..." class="w-full pl-8 pr-3 py-2 border border-gray-200 rounded-lg text-sm focus:outline-none focus:border-[var(--rose-gold)] transition">
                            <i class="fas fa-search absolute left-3 top-3 text-gray-400 text-xs"></i>
                        </div>
                    </div>
                    
                    <!-- Categories -->
                    <div class="mb-6">
                        <label class="form-label font-medium mb-3">Categories</label>
                        <div class="flex flex-col gap-2 max-h-48 overflow-y-auto pr-2">
                            <?php while($cat = mysqli_fetch_assoc($cat_result)): ?>
                                <label class="flex items-center gap-3 cursor-pointer group">
                                    <input type="checkbox" name="category_ids[]" value="<?php echo $cat['id']; ?>" class="custom-checkbox" 
                                    <?php echo ($preselected_cat === (int)$cat['id']) ? 'checked' : ''; ?>>
                                    <span class="text-sm text-gray-600 group-hover:text-[var(--rose-gold)] transition"><?php echo htmlspecialchars($cat['name']); ?></span>
                                </label>
                            <?php endwhile; ?>
                        </div>
                    </div>
                    
                    <!-- Price Range -->
                    <div class="mb-6">
                        <label class="form-label font-medium mb-3">Price Range (₹)</label>
                        <div class="flex flex-col gap-3">
                            <input type="range" name="max_price" min="0" max="2000" step="50" value="2000" class="w-full accent-[var(--deep-green)]" oninput="document.getElementById('price-val').textContent = this.value">
                            <div class="flex justify-between text-xs text-gray-500 uppercase tracking-wide">
                                <span>₹0</span>
                                <span>₹<span id="price-val">2000</span></span>
                            </div>
                            <input type="hidden" name="min_price" value="0">
                        </div>
                    </div>
                    
                    <input type="hidden" name="page" id="current-page" value="1">
                    
                    <button type="button" onclick="document.getElementById('shop-filters-form').reset(); document.getElementById('price-val').textContent='2000'; fetchProducts();" class="w-full py-2 text-sm text-[var(--charcoal)] border border-gray-200 rounded-lg hover:bg-gray-50 transition">
                        Clear Filters
                    </button>
                </form>
            </div>
        </aside>
        
        <!-- Right Content (Product Grid) -->
        <main class="w-full md:w-3/4 lg:w-4/5">
            <!-- Active Filters / Sorting Bar (Optional extra) -->
            <div class="flex justify-between items-center mb-6">
                <p class="text-sm text-gray-500">Showing our collection</p>
            </div>
            
            <!-- Products Grid Container -->
            <div id="product-grid" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6 transition-opacity duration-300">
                <!-- Products will be injected here via AJAX -->
                <div class="col-span-full py-12 flex justify-center">
                    <i class="fas fa-circle-notch fa-spin text-3xl text-[var(--rose-gold)]"></i>
                </div>
            </div>
            
            <!-- Pagination Container -->
            <div id="pagination-container" class="mt-12 flex justify-center gap-2">
                <!-- Pagination injected via AJAX -->
            </div>
        </main>
        
    </div>
</section>

<!-- Ensure AJAX runs on page load -->
<script>
document.addEventListener('DOMContentLoaded', () => {
    // Manually fetch once since main.js might rely on input event
    if(typeof fetchProducts === 'function') {
        fetchProducts();
    } else {
        // Fallback if fetchProducts is not globally accessible, 
        // though it's inside DOMContentLoaded in main.js
        const form = document.getElementById('shop-filters-form');
        const grid = document.getElementById('product-grid');
        
        if (form && grid) {
            const formData = new FormData(form);
            fetch('ajax/get_products.php', {
                method: 'POST',
                body: formData
            })
            .then(res => res.json())
            .then(data => {
                if (data.success) {
                    grid.innerHTML = data.html;
                }
            });
        }
    }
});

// Helper for pagination clicking
document.addEventListener('click', (e) => {
    const pageBtn = e.target.closest('[data-page]');
    if (pageBtn && !pageBtn.disabled) {
        document.getElementById('current-page').value = pageBtn.getAttribute('data-page');
        // trigger input event so main.js debounce picks it up
        document.getElementById('current-page').dispatchEvent(new Event('input', { bubbles: true }));
    }
});
</script>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
