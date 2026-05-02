<?php
require_once __DIR__ . '/config/db.php';
require_once __DIR__ . '/includes/auth_check.php';
require_once __DIR__ . '/includes/header.php';

$user_id = $_SESSION['user_id'];
$query = "SELECT c.quantity, p.name, p.price, p.image_url 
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

if (empty($cart_items)) {
    // Cannot checkout empty cart
    echo "<script>window.location.href = 'cart.php';</script>";
    exit();
}

$delivery_fee = ($subtotal > 0 && $subtotal <= 999) ? 50.00 : 0.00;
$total = $subtotal + $delivery_fee;
?>

<div class="bg-[var(--cream)] pt-24 pb-16 min-h-screen">
    <div class="container mx-auto px-4 md:px-6 max-w-6xl">
        <h1 class="text-3xl md:text-4xl font-heading font-bold text-[var(--deep-green)] mb-10">Checkout</h1>
        
        <!-- Order Success Block (Hidden by default) -->
        <div id="order-success" class="hidden bg-white rounded-2xl p-12 text-center shadow-sm border border-gray-100 max-w-2xl mx-auto">
            <div class="w-20 h-20 bg-green-100 text-green-600 rounded-full flex items-center justify-center text-3xl mx-auto mb-6">
                <i class="fas fa-check"></i>
            </div>
            <h2 class="text-3xl font-heading text-[var(--deep-green)] mb-4">Thank You for Your Order!</h2>
            <p class="text-gray-600 mb-2 font-light">Your order has been placed successfully.</p>
            <p class="text-gray-600 mb-8 font-light">Order Reference: <span id="success-order-id" class="font-bold text-[var(--charcoal)] flex-shrink-0"></span></p>
            <a href="orders.php" class="btn-primary">View My Orders</a>
        </div>
        
        <!-- Checkout Form Block -->
        <div id="checkout-form" class="flex flex-col lg:flex-row gap-8">
            <!-- Left: Delivery Details Form -->
            <div class="w-full lg:w-3/5">
                <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6 md:p-8">
                    <h2 class="text-2xl font-heading font-semibold text-[var(--deep-green)] mb-6">Delivery Details</h2>
                    
                    <form id="checkout-form-inner" class="space-y-6">
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div>
                                <label class="form-label">Full Name</label>
                                <input type="text" name="name" required class="input-minimal" value="<?php echo htmlspecialchars($_SESSION['name']); ?>">
                            </div>
                            <div>
                                <label class="form-label">Phone Number</label>
                                <input type="tel" name="phone" required class="input-minimal" placeholder="e.g. +33 6 12 34 56 78">
                            </div>
                        </div>
                        
                        <div>
                            <label class="form-label">Address Line 1</label>
                            <input type="text" name="address" required class="input-minimal" placeholder="Street address or P.O. Box">
                        </div>
                        
                        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                            <div>
                                <label class="form-label">City</label>
                                <input type="text" name="city" required class="input-minimal">
                            </div>
                            <div>
                                <label class="form-label">State / Province</label>
                                <input type="text" name="state" required class="input-minimal">
                            </div>
                            <div>
                                <label class="form-label">Postal / Zip Code</label>
                                <input type="text" name="pincode" required class="input-minimal">
                            </div>
                        </div>

                        <!-- Payment Method Section (Visual only for real-world) -->
                        <h2 class="text-2xl font-heading font-semibold text-[var(--deep-green)] pt-6 mt-6 border-t border-gray-100 mb-6">Payment Method</h2>
                        
                        <div class="space-y-3">
                            <label class="flex items-center gap-3 p-4 border border-[var(--rose-gold)] rounded-lg bg-[var(--cream)]/30 cursor-pointer">
                                <input type="radio" name="payment_method" value="cod" checked class="custom-checkbox">
                                <div>
                                    <div class="font-medium text-[var(--charcoal)]">Cash on Delivery</div>
                                    <div class="text-xs text-gray-500 font-light mt-1">Pay when your beautiful flowers arrive.</div>
                                </div>
                            </label>
                        </div>
                        
                        <button type="submit" id="place-order-btn" class="btn-primary w-full py-4 text-lg font-medium shadow mt-8">
                            Place Order
                        </button>
                    </form>
                </div>
            </div>
            
            <!-- Right: Order Summary (Read-only) -->
            <div class="w-full lg:w-2/5">
                <div class="bg-white p-6 md:p-8 rounded-2xl shadow-sm border border-gray-100 sticky top-24">
                    <h2 class="text-xl font-heading font-bold text-[var(--deep-green)] border-b border-gray-100 pb-4 mb-6">Order Summary</h2>
                    
                    <div class="space-y-4 mb-6 max-h-[40vh] overflow-y-auto pr-2">
                        <?php foreach ($cart_items as $item): ?>
                            <div class="flex gap-4">
                                <div class="w-16 h-16 rounded overflow-hidden flex-shrink-0 border border-gray-100">
                                    <img src="<?php echo htmlspecialchars($item['image_url']); ?>" class="w-full h-full object-cover">
                                </div>
                                <div class="flex-grow">
                                    <h4 class="font-medium text-[var(--charcoal)] text-sm mb-1"><?php echo htmlspecialchars($item['name']); ?></h4>
                                    <div class="text-xs text-gray-500">Qty: <?php echo $item['quantity']; ?></div>
                                </div>
                                <div class="font-medium text-[var(--charcoal)] text-sm">
                                    ₹<?php echo number_format($item['price'] * $item['quantity'], 2); ?>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                    
                    <div class="space-y-3 text-sm mb-6 border-t border-gray-100 pt-6">
                        <div class="flex justify-between text-gray-600">
                            <span>Subtotal</span>
                            <span class="font-medium text-[var(--charcoal)]">₹<?php echo number_format($subtotal, 2); ?></span>
                        </div>
                        <div class="flex justify-between text-gray-600">
                            <span>Delivery Fee</span>
                            <span class="font-medium text-[var(--charcoal)]"><?php echo $delivery_fee > 0 ? '₹' . number_format($delivery_fee, 2) : '<span class="text-green-600 font-semibold">Free</span>'; ?></span>
                        </div>
                    </div>
                    
                    <div class="border-t border-gray-100 pt-4">
                        <div class="flex justify-between items-center text-lg md:text-xl">
                            <span class="font-bold text-[var(--deep-green)] font-heading">Total</span>
                            <span class="font-bold text-[var(--charcoal)]">₹<?php echo number_format($total, 2); ?></span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
