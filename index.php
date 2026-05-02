<?php
require_once __DIR__ . '/config/db.php';
require_once __DIR__ . '/includes/header.php';

// Fetch featured products
$featured_query = "SELECT p.*, c.name as category_name FROM products p LEFT JOIN categories c ON p.category_id = c.id WHERE p.is_featured = 1 LIMIT 4";
$featured_result = mysqli_query($conn, $featured_query);

// Fetch categories for tiles
$categories_query = "SELECT * FROM categories";
$categories_result = mysqli_query($conn, $categories_query);

// Array of nice images for categories manually mapped or default
$cat_images = [
    'Roses' => 'https://images.unsplash.com/photo-1548232938-1a52fc9ad8da?w=800&q=80',
    'Tulips' => 'https://images.unsplash.com/photo-1521743632599-7fb2a91219cd?w=800&q=80',
    'Bouquets' => 'https://images.unsplash.com/photo-1563241598-63470817027c?w=800&q=80',
    'Orchids' => 'https://images.unsplash.com/photo-1509937528035-ad76254b0356?w=800&q=80'
];
?>

<!-- 1. Hero Section -->
<section class="relative h-screen flex items-center justify-center text-center text-white overflow-hidden" 
         style="background-image: url('https://images.unsplash.com/photo-1603417382218-630e227fb6ed?q=80&w=2670&auto=format&fit=crop'); background-size: cover; background-position: center;">
    <div class="absolute inset-0 bg-black/40"></div>
    <div class="relative z-10 px-4 max-w-4xl mx-auto flex flex-col items-center">
        <span class="uppercase tracking-[0.2em] text-sm md:text-base mb-4 font-light text-[var(--cream)]">Welcome to Bloom & Grace</span>
        <h1 class="text-5xl md:text-7xl font-heading font-bold mb-6 drop-shadow-lg leading-tight">Where Every Bloom Tells a Story</h1>
        <p class="text-lg md:text-xl font-light mb-10 max-w-2xl text-[var(--cream)] drop-shadow-md">
            Discover our curated collection of exquisite floral arrangements, designed to bring beauty and joy to life's most precious moments.
        </p>
        <div class="flex flex-col sm:flex-row gap-4">
            <a href="shop.php" class="btn-primary text-lg px-8 py-3 bg-[var(--rose-gold)] border-[var(--rose-gold)]">Shop Now</a>
            <a href="#featured" class="btn-ghost text-lg px-8 py-3 text-white border-white hover:text-white border border-solid">Explore</a>
        </div>
    </div>
</section>

<!-- 4. Marquee/Strip -->
<div class="marquee-container">
    <div class="marquee-content">
        ✨ Free delivery on all orders over ₹999 &nbsp;&nbsp;&nbsp;|&nbsp;&nbsp;&nbsp; 🌸 Fresh flowers delivered daily &nbsp;&nbsp;&nbsp;|&nbsp;&nbsp;&nbsp; 🎁 Complimentary gift wrapping on premium bouquets &nbsp;&nbsp;&nbsp;|&nbsp;&nbsp;&nbsp; ✨ Free delivery on all orders over ₹999 &nbsp;&nbsp;&nbsp;|&nbsp;&nbsp;&nbsp; 🌸 Fresh flowers delivered daily
    </div>
</div>

<!-- 2. Featured Products -->
<section id="featured" class="py-20 px-4 md:px-6 container mx-auto">
    <div class="text-center mb-12">
        <h2 class="text-3xl md:text-4xl section-heading mb-4">Featured Arrangements</h2>
        <p class="text-gray-500 font-light max-w-2xl mx-auto">Hand-picked by our expert florists, these arrangements are our current season favorites.</p>
    </div>
    
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-8">
        <?php while($product = mysqli_fetch_assoc($featured_result)): ?>
            <div class="product-card group relative">
                <a href="product.php?id=<?php echo $product['id']; ?>" class="block overflow-hidden relative">
                    <img src="<?php echo htmlspecialchars($product['image_url']); ?>" alt="<?php echo htmlspecialchars($product['name']); ?>" class="product-image transition-transform duration-700 group-hover:scale-110">
                    <div class="absolute top-4 left-4 bg-white/90 backdrop-blur-sm px-3 py-1 rounded-full text-xs font-semibold text-[var(--deep-green)] shadow-sm">
                        <?php echo htmlspecialchars($product['category_name'] ?? 'Flower'); ?>
                    </div>
                </a>
                <div class="p-5">
                    <a href="product.php?id=<?php echo $product['id']; ?>">
                        <h3 class="text-lg font-heading font-semibold text-[var(--charcoal)] mb-1 hover:text-[var(--rose-gold)] transition"><?php echo htmlspecialchars($product['name']); ?></h3>
                    </a>
                    <div class="flex justify-between items-center mt-4">
                        <span class="text-lg font-medium text-[var(--deep-green)]">₹<?php echo number_format($product['price'], 2); ?></span>
                        <button class="w-10 h-10 rounded-full bg-[var(--cream)] text-[var(--deep-green)] flex items-center justify-center hover:bg-[var(--rose-gold)] hover:text-white transition shadow-sm" data-add-cart data-product-id="<?php echo $product['id']; ?>" title="Add to Cart">
                            <i class="fas fa-shopping-bag"></i>
                        </button>
                    </div>
                </div>
            </div>
        <?php endwhile; ?>
    </div>
</section>

<!-- 5. Why Choose Us -->
<section class="py-16 bg-[var(--blush)]/20 px-4 md:px-6">
    <div class="container mx-auto">
        <div class="grid grid-cols-1 md:grid-cols-3 gap-10 text-center">
            <div class="p-6">
                <div class="w-16 h-16 mx-auto bg-[var(--rose-gold)] text-white rounded-full flex items-center justify-center text-2xl mb-6 shadow-md">
                    <i class="fas fa-leaf"></i>
                </div>
                <h3 class="text-xl font-heading font-bold mb-3 text-[var(--deep-green)]">Fresh Daily</h3>
                <p class="text-sm font-light text-gray-600">Our blooms are sourced daily from premium local and international growers for absolute freshness.</p>
            </div>
            <div class="p-6">
                <div class="w-16 h-16 mx-auto bg-[var(--rose-gold)] text-white rounded-full flex items-center justify-center text-2xl mb-6 shadow-md">
                    <i class="fas fa-shipping-fast"></i>
                </div>
                <h3 class="text-xl font-heading font-bold mb-3 text-[var(--deep-green)]">Same Day Delivery</h3>
                <p class="text-sm font-light text-gray-600">Order before 2 PM and we'll ensure your gift reaches them the very same day in pristine condition.</p>
            </div>
            <div class="p-6">
                <div class="w-16 h-16 mx-auto bg-[var(--rose-gold)] text-white rounded-full flex items-center justify-center text-2xl mb-6 shadow-md">
                    <i class="fas fa-gift"></i>
                </div>
                <h3 class="text-xl font-heading font-bold mb-3 text-[var(--deep-green)]">Gift Wrapping</h3>
                <p class="text-sm font-light text-gray-600">Every bouquet arrives beautifully wrapped with our signature ribbon and a personalized card.</p>
            </div>
        </div>
    </div>
</section>

<!-- 3. Category Tiles -->
<section class="py-20 px-4 md:px-6 container mx-auto">
    <div class="text-center mb-12">
        <h2 class="text-3xl md:text-4xl section-heading mb-4">Shop by Category</h2>
    </div>
    
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
        <?php while($cat = mysqli_fetch_assoc($categories_result)): 
            $img = $cat_images[$cat['name']] ?? 'https://images.unsplash.com/photo-1561141386-77e8ba32af87?w=800&q=80';
        ?>
            <a href="shop.php?category=<?php echo $cat['id']; ?>" class="group block relative h-80 rounded-xl overflow-hidden shadow-sm">
                <img src="<?php echo $img; ?>" class="w-full h-full object-cover transition-transform duration-700 group-hover:scale-110" alt="<?php echo htmlspecialchars($cat['name']); ?>">
                <div class="absolute inset-0 bg-black/20 group-hover:bg-black/40 transition-colors duration-300"></div>
                <div class="absolute inset-0 flex items-center justify-center">
                    <h3 class="text-white text-3xl font-heading font-semibold tracking-wider drop-shadow-md"><?php echo htmlspecialchars($cat['name']); ?></h3>
                </div>
            </a>
        <?php endwhile; ?>
    </div>
</section>

<!-- 6. Testimonials -->
<section class="py-20 bg-[var(--blush)] px-4 md:px-6">
    <div class="container mx-auto">
        <div class="text-center mb-14">
            <h2 class="text-3xl md:text-4xl section-heading mb-4">Words of Love</h2>
        </div>
        
        <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
            <div class="bg-white p-8 rounded-2xl shadow-sm text-center">
                <div class="text-[var(--rose-gold)] text-xl mb-4">
                    <i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i>
                </div>
                <p class="italic font-heading text-lg mb-6 leading-relaxed max-w-sm mx-auto">"The most beautiful peonies I have ever seen. They lasted for over a week and smelled divine. Customer service was also impeccable."</p>
                <div class="font-medium text-[var(--charcoal)]">- Sophie Laurent</div>
            </div>
            <div class="bg-white p-8 rounded-2xl shadow-sm text-center">
                <div class="text-[var(--rose-gold)] text-xl mb-4">
                    <i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i>
                </div>
                <p class="italic font-heading text-lg mb-6 leading-relaxed max-w-sm mx-auto">"I ordered a bouquet for my mother's birthday and it brought her to tears. The arrangement was truly a work of art."</p>
                <div class="font-medium text-[var(--charcoal)]">- Marc Dupont</div>
            </div>
            <div class="bg-white p-8 rounded-2xl shadow-sm text-center">
                <div class="text-[var(--rose-gold)] text-xl mb-4">
                    <i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star-half-alt"></i>
                </div>
                <p class="italic font-heading text-lg mb-6 leading-relaxed max-w-sm mx-auto">"Reliable same-day delivery and stunning packaging. Bloom & Grace is my new go-to for all gifts. Highly recommended!"</p>
                <div class="font-medium text-[var(--charcoal)]">- Elena Rossi</div>
            </div>
        </div>
    </div>
</section>

<!-- 7. Newsletter Bar -->
<section class="py-16 bg-white px-4 md:px-6">
    <div class="container mx-auto max-w-4xl text-center">
        <h2 class="text-3xl font-heading mb-4 text-[var(--deep-green)]">Join our Floral Guild</h2>
        <p class="font-light text-gray-500 mb-8">Subscribe to receive 10% off your first order and exclusive updates on new arrivals.</p>
        <form class="flex flex-col sm:flex-row max-w-lg mx-auto gap-3" onsubmit="event.preventDefault(); showToast('Thank you for subscribing!', 'success'); this.reset();">
            <input type="email" placeholder="Your Email Address" required class="flex-grow px-6 py-3 rounded-full border border-gray-300 focus:outline-none focus:border-[var(--rose-gold)] bg-[var(--cream)]/30">
            <button type="submit" class="btn-primary sm:w-auto w-full">Subscribe</button>
        </form>
    </div>
</section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
