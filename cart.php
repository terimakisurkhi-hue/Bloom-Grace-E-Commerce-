<?php
require_once __DIR__ . '/config/db.php';
require_once __DIR__ . '/includes/header.php';

if (!isset($_SESSION['user_id'])) {
    ?>
    <div class="min-h-[60vh] flex flex-col items-center justify-center text-center px-4">
        <div class="w-24 h-24 bg-gray-100 rounded-full flex items-center justify-center text-gray-400 text-4xl mb-6">
            <i class="fas fa-shopping-bag"></i>
        </div>
        <h2 class="text-3xl font-heading text-[var(--deep-green)] mb-4">Your Cart is Empty</h2>
        <p class="text-gray-500 font-light mb-8 max-w-md">Please sign in to view your cart and start curating your perfect floral arrangement.</p>
        <a href="login.php?redirect=cart.php" class="btn-primary w-48 text-lg py-3">Sign In</a>
    </div>
    <?php
    require_once __DIR__ . '/includes/footer.php';
    exit();
}

$user_id = $_SESSION['user_id'];
$query = "SELECT c.id as cart_id, c.quantity, p.id as product_id, p.name, p.price, p.image_url, p.stock 
          FROM cart c 
          JOIN products p ON c.product_id = p.id 
          WHERE c.user_id = $user_id";
$result = mysqli_query($conn, $query);

$cart_items = [];
$subtotal = 0;

if ($result) {
    while ($row = mysqli_fetch_assoc($result)) {
        $cart_items[] = $row;
        $subtotal += ($row['price'] * $row['quantity']);
    }
}

$delivery_fee = ($subtotal > 0 && $subtotal <= 999) ? 50.00 : 0.00;
$total = $subtotal + $delivery_fee;
?>

<div class="bg-[var(--cream)] pt-24 pb-16 min-h-screen">
    <div class="container mx-auto px-4 md:px-6">
        <h1 class="text-3xl md:text-4xl font-heading font-bold text-[var(--deep-green)] mb-10">Shopping Cart</h1>
        
        <?php if (empty($cart_items)): ?>
            <div class="bg-white rounded-2xl p-12 text-center shadow-sm border border-gray-100">
                <div class="w-20 h-20 bg-gray-50 rounded-full flex items-center justify-center text-gray-300 text-3xl mx-auto mb-6">
                    <i class="fas fa-shopping-basket"></i>
                </div>
                <h3 class="text-xl font-medium text-[var(--charcoal)] mb-2">No items here yet</h3>
                <p class="text-gray-500 font-light mb-8">Ready to add some beauty to your life?</p>
                <a href="shop.php" class="btn-primary">Browse Collection</a>
            </div>
        <?php else: ?>
            <div class="flex flex-col lg:flex-row gap-8">
                <!-- Left: Cart Items -->
                <div class="w-full lg:w-2/3">
                    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
                        <table class="w-full text-left border-collapse" id="cart-table">
                            <thead class="bg-gray-50 border-b border-gray-100 text-sm uppercase text-gray-500 tracking-wider font-light md:table-header-group hidden">
                                <tr>
                                    <th class="px-6 py-4 font-medium">Product</th>
                                    <th class="px-6 py-4 font-medium text-center">Quantity</th>
                                    <th class="px-6 py-4 font-medium text-right">Subtotal</th>
                                    <th class="px-6 py-4"></th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-100">
                                <?php foreach ($cart_items as $item): ?>
                                    <tr class="md:table-row flex flex-col md:flex-row relative p-4 md:p-0">
                                        <!-- Product Info -->
                                        <td class="px-2 md:px-6 py-4 flex items-center gap-4">
                                            <a href="product.php?id=<?php echo $item['product_id']; ?>" class="w-16 h-16 md:w-20 md:h-20 rounded shadow-sm overflow-hidden flex-shrink-0">
                                                <img src="<?php echo htmlspecialchars($item['image_url']); ?>" alt="<?php echo htmlspecialchars($item['name']); ?>" class="w-full h-full object-cover">
                                            </a>
                                            <div>
                                                <a href="product.php?id=<?php echo $item['product_id']; ?>" class="font-heading font-semibold text-lg text-[var(--charcoal)] hover:text-[var(--rose-gold)] transition block mb-1">
                                                    <?php echo htmlspecialchars($item['name']); ?>
                                                </a>
                                                <div class="text-sm text-gray-500 font-medium">₹<?php echo number_format($item['price'], 2); ?> each</div>
                                            </div>
                                        </td>
                                        
                                        <!-- Quantity -->
                                        <td class="px-2 md:px-6 py-4 md:text-center">
                                            <div class="inline-flex items-center border border-gray-200 rounded-full h-10 px-2 mt-2 md:mt-0">
                                                <input type="number" 
                                                       class="cart-qty-input w-16 text-center text-sm font-medium border-none focus:outline-none appearance-none" 
                                                       value="<?php echo $item['quantity']; ?>" 
                                                       min="1" 
                                                       max="<?php echo $item['stock']; ?>" 
                                                       data-cart-id="<?php echo $item['cart_id']; ?>">
                                            </div>
                                        </td>
                                        
                                        <!-- Subtotal -->
                                        <td class="px-2 md:px-6 py-4 md:text-right font-medium text-[var(--charcoal)] tracking-wide row-subtotal mt-2 md:mt-0">
                                            ₹<?php echo number_format($item['price'] * $item['quantity'], 2); ?>
                                        </td>
                                        
                                        <!-- Remove -->
                                        <td class="px-2 md:px-6 py-4 md:text-right absolute md:relative top-4 right-4 md:top-auto md:right-auto">
                                            <button class="remove-cart-item text-gray-400 hover:text-red-500 transition" data-cart-id="<?php echo $item['cart_id']; ?>" title="Remove item">
                                                <i class="fas fa-trash-alt"></i>
                                            </button>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                    
                    <div class="mt-6">
                        <a href="shop.php" class="text-[var(--deep-green)] hover:text-[var(--rose-gold)] transition flex items-center gap-2 font-medium text-sm">
                            <i class="fas fa-arrow-left"></i> Continue Shopping
                        </a>
                    </div>
                </div>
                
                <!-- Right: Summary -->
                <div class="w-full lg:w-1/3">
                    <div class="bg-white p-6 md:p-8 rounded-2xl shadow-sm border border-gray-100 sticky top-24">
                        <h2 class="text-xl font-heading font-bold text-[var(--deep-green)] border-b border-gray-100 pb-4 mb-6">Order Summary</h2>
                        
                        <div class="space-y-4 text-sm mb-6">
                            <div class="flex justify-between text-gray-600">
                                <span>Subtotal</span>
                                <span class="font-medium text-[var(--charcoal)]" id="summary-subtotal">₹<?php echo number_format($subtotal, 2); ?></span>
                            </div>
                            <div class="flex justify-between text-gray-600">
                                <span>Delivery Fee</span>
                                <span class="font-medium text-[var(--charcoal)]" id="summary-delivery"><?php echo $delivery_fee > 0 ? '₹' . number_format($delivery_fee, 2) : '<span class="text-green-600 font-semibold">Free</span>'; ?></span>
                            </div>
                            <?php if ($delivery_fee > 0): ?>
                            <div class="text-xs text-brand-rose mt-1 text-[var(--rose-gold)]">
                                Add ₹<?php echo number_format(1000 - $subtotal, 2); ?> more to get Free Delivery!
                            </div>
                            <?php endif; ?>
                        </div>
                        
                        <div class="border-t border-gray-100 pt-4 mb-8">
                            <div class="flex justify-between items-center text-lg md:text-xl">
                                <span class="font-bold text-[var(--deep-green)] font-heading">Total</span>
                                <span class="font-bold text-[var(--charcoal)]" id="summary-total">₹<?php echo number_format($total, 2); ?></span>
                            </div>
                        </div>
                        
                        <a href="checkout.php" class="btn-primary w-full py-4 text-lg font-medium shadow flex justify-center items-center gap-2">
                            Proceed to Checkout <i class="fas fa-arrow-right text-sm"></i>
                        </a>
                    </div>
                </div>
            </div>
        <?php endif; ?>
    </div>
</div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
