<?php
require_once __DIR__ . '/config/db.php';

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

$query = "SELECT p.*, c.name as category_name 
          FROM products p 
          LEFT JOIN categories c ON p.category_id = c.id 
          WHERE p.id = $id";
$result = mysqli_query($conn, $query);

if (!$result || mysqli_num_rows($result) === 0) {
    header("Location: shop.php");
    exit();
}

$product = mysqli_fetch_assoc($result);

// Fetch related products
$cat_id = $product['category_id'] ? $product['category_id'] : 0;
$related_query = "SELECT p.*, c.name as category_name 
                  FROM products p 
                  LEFT JOIN categories c ON p.category_id = c.id 
                  WHERE p.category_id = $cat_id AND p.id != $id 
                  LIMIT 4";
$related_result = mysqli_query($conn, $related_query);

require_once __DIR__ . '/includes/header.php';
?>

<div class="bg-[var(--cream)] pt-24 pb-8">
    <div class="container mx-auto px-4 md:px-6">
        <!-- Breadcrumb -->
        <div class="flex items-center text-sm text-gray-500 mb-8 font-light">
            <a href="index.php" class="hover:text-[var(--rose-gold)] transition">Home</a>
            <span class="mx-2">/</span>
            <a href="shop.php" class="hover:text-[var(--rose-gold)] transition">Shop</a>
            <span class="mx-2">/</span>
            <a href="shop.php?category=<?php echo $cat_id; ?>" class="hover:text-[var(--rose-gold)] transition"><?php echo htmlspecialchars($product['category_name'] ?? 'All'); ?></a>
            <span class="mx-2">/</span>
            <span class="text-[var(--charcoal)] truncate max-w-xs"><?php echo htmlspecialchars($product['name']); ?></span>
        </div>

        <div class="flex flex-col md:flex-row gap-12 bg-white rounded-2xl p-6 md:p-10 shadow-sm border border-gray-100">
            <!-- Left: Images -->
            <div class="w-full md:w-1/2 flex flex-col gap-4">
                <div class="overflow-hidden rounded-xl bg-gray-50 aspect-square">
                    <img src="<?php echo htmlspecialchars($product['image_url']); ?>" alt="<?php echo htmlspecialchars($product['name']); ?>" class="w-full h-full object-cover" id="main-image">
                </div>
                <!-- Thumbnail strip -->
                <div class="flex gap-4 overflow-x-auto pb-2">
                    <div class="w-20 h-20 rounded-lg overflow-hidden border-2 border-[var(--rose-gold)] cursor-pointer flex-shrink-0">
                        <img src="<?php echo htmlspecialchars($product['image_url']); ?>" class="w-full h-full object-cover">
                    </div>
                    <!-- Reuse same image as placeholder for thumbnails if needed -->
                    <div class="w-20 h-20 rounded-lg overflow-hidden border border-gray-200 cursor-pointer flex-shrink-0 hover:border-[var(--rose-gold)] transition opacity-60 hover:opacity-100">
                        <img src="<?php echo htmlspecialchars($product['image_url']); ?>" class="w-full h-full object-cover">
                    </div>
                </div>
            </div>
            
            <!-- Right: Details -->
            <div class="w-full md:w-1/2 flex flex-col justify-center">
                <div class="mb-2 text-xs font-semibold text-[var(--rose-gold)] uppercase tracking-widest">
                    <?php echo htmlspecialchars($product['category_name'] ?? ''); ?>
                </div>
                
                <h1 class="text-3xl md:text-4xl font-heading font-bold text-[var(--deep-green)] mb-3 leading-tight">
                    <?php echo htmlspecialchars($product['name']); ?>
                </h1>
                
                <div class="flex items-center gap-4 mb-6 text-sm">
                    <div class="text-[var(--rose-gold)]">
                        <i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star-half-alt"></i>
                    </div>
                    <span class="text-gray-500 font-light">4.5 (24 Reviews)</span>
                    <span class="text-gray-300">|</span>
                    <?php if ($product['stock'] > 0): ?>
                        <span class="text-green-600 bg-green-50 px-2 py-1 rounded text-xs font-medium"><i class="fas fa-check-circle mr-1"></i>In Stock</span>
                    <?php else: ?>
                        <span class="text-red-500 bg-red-50 px-2 py-1 rounded text-xs font-medium"><i class="fas fa-times-circle mr-1"></i>Out of Stock</span>
                    <?php endif; ?>
                </div>
                
                <div class="text-3xl font-medium text-[var(--charcoal)] mb-8">
                    ₹<?php echo number_format($product['price'], 2); ?>
                </div>
                
                <div class="prose text-gray-600 font-light mb-8 max-w-none leading-relaxed">
                    <?php echo nl2br(htmlspecialchars($product['description'])); ?>
                </div>
                
                <?php if ($product['stock'] > 0): ?>
                    <form class="flex flex-col sm:flex-row gap-4 align-middle" onsubmit="event.preventDefault(); document.querySelector('[data-add-cart]').click();">
                        <div class="flex items-center border border-gray-300 rounded-full bg-white px-2 h-12 w-32 justify-between">
                            <button type="button" id="qty-minus" class="w-8 h-8 flex items-center justify-center text-gray-500 hover:text-[var(--rose-gold)] transition"><i class="fas fa-minus text-xs"></i></button>
                            <input type="number" id="product-quantity" value="1" min="1" max="<?php echo $product['stock']; ?>" class="w-8 text-center text-[var(--charcoal)] font-medium border-none focus:outline-none appearance-none bg-transparent">
                            <button type="button" id="qty-plus" class="w-8 h-8 flex items-center justify-center text-gray-500 hover:text-[var(--rose-gold)] transition"><i class="fas fa-plus text-xs"></i></button>
                        </div>
                        
                        <div class="flex flex-1 gap-3">
                            <button type="button" data-add-cart data-product-id="<?php echo $product['id']; ?>" class="flex-1 btn-primary h-12 flex items-center justify-center gap-2">
                                <i class="fas fa-shopping-bag"></i> Add to Cart
                            </button>
                            <button type="button" class="flex-1 btn-ghost h-12 flex items-center justify-center gap-2" onclick="
                                const qty = document.getElementById('product-quantity').value;
                                const formData = new FormData();
                                formData.append('product_id', <?php echo $product['id']; ?>);
                                formData.append('quantity', qty);
                                fetch('ajax/add_to_cart.php', { method: 'POST', body: formData })
                                .then(res => res.json())
                                .then(data => { if(data.success) { window.location.href='checkout.php'; } });
                            ">
                                Buy Now
                            </button>
                        </div>
                    </form>
                <?php else: ?>
                    <div class="bg-gray-100 text-gray-500 p-4 rounded-xl text-center font-medium">
                        Currently Unavailable
                    </div>
                <?php endif; ?>
                
                <div class="mt-8 pt-8 border-t border-gray-100 grid grid-cols-2 gap-4 text-sm text-gray-500 font-light">
                    <div class="flex items-center gap-2"><i class="fas fa-truck text-[var(--rose-gold)]"></i> Same day delivery available</div>
                    <div class="flex items-center gap-2"><i class="fas fa-gift text-[var(--rose-gold)]"></i> Complimentary wrapping</div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Related Products -->
<?php if (mysqli_num_rows($related_result) > 0): ?>
<section class="py-16 px-4 md:px-6 container mx-auto">
    <div class="flex justify-between items-end mb-8 border-b border-gray-200 pb-4">
        <h2 class="text-2xl md:text-3xl section-heading">You May Also Like</h2>
        <a href="shop.php?category=<?php echo $cat_id; ?>" class="text-[var(--rose-gold)] hover:text-black transition text-sm font-medium">View Collection <i class="fas fa-arrow-right ml-1"></i></a>
    </div>
    
    <div class="flex overflow-x-auto hide-scrollbar gap-6 pb-4 -mx-4 px-4 md:mx-0 md:px-0 scroll-smooth" style="scrollbar-width: none;">
        <?php while($related = mysqli_fetch_assoc($related_result)): ?>
            <div class="w-64 flex-shrink-0 product-card group relative">
                <a href="product.php?id=<?php echo $related['id']; ?>" class="block overflow-hidden h-48">
                    <img src="<?php echo htmlspecialchars($related['image_url']); ?>" alt="<?php echo htmlspecialchars($related['name']); ?>" class="w-full h-full object-cover transition-transform duration-700 group-hover:scale-110">
                </a>
                <div class="p-4">
                    <a href="product.php?id=<?php echo $related['id']; ?>">
                        <h3 class="text-base font-heading font-semibold text-[var(--charcoal)] mb-1 truncate hover:text-[var(--rose-gold)] transition"><?php echo htmlspecialchars($related['name']); ?></h3>
                    </a>
                    <div class="text-[var(--deep-green)] font-medium">₹<?php echo number_format($related['price'], 2); ?></div>
                </div>
            </div>
        <?php endwhile; ?>
    </div>
</section>
<?php endif; ?>

<style>
/* Utilities for horizontal scroll */
.hide-scrollbar::-webkit-scrollbar {
  display: none;
}
</style>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
