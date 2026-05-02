<?php
// Calculate cart count if logged in
$cart_count = 0;
if (isset($_SESSION['user_id'])) {
    $uid = $_SESSION['user_id'];
    $cc_res = mysqli_query($conn, "SELECT SUM(quantity) AS count FROM cart WHERE user_id = $uid");
    if ($cc_res && $row = mysqli_fetch_assoc($cc_res)) {
        $cart_count = (int)$row['count'];
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Bloom & Grace | Where Every Bloom Tells a Story</title>
    
    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:wght@400;600;700&family=Jost:wght@300;400;500&display=swap" rel="stylesheet">
    
    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>
    
    <!-- Custom CSS -->
    <link rel="stylesheet" href="assets/css/style.css">
    
    <!-- Font Awesome Icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body class="bg-[var(--cream)] text-[var(--charcoal)] overflow-x-hidden font-body flex flex-col min-h-screen">

<!-- Navbar -->
<nav id="navbar" class="fixed w-full top-0 z-50 transition-all duration-300 py-4">
    <div class="container mx-auto px-4 md:px-6 flex justify-between items-center">
        <!-- Logo -->
        <a href="index.php" class="text-2xl md:text-3xl font-heading font-bold text-[var(--deep-green)] tracking-wide">
            Bloom & Grace
        </a>
        
        <!-- Mobile Menu Button -->
        <button id="mobile-menu-btn" class="md:hidden text-[var(--deep-green)] text-2xl">
            <i class="fas fa-bars"></i>
        </button>
        
        <!-- Desktop Nav -->
        <div class="hidden md:flex items-center space-x-8 text-[var(--deep-green)] font-medium">
            <a href="index.php" class="hover:text-[var(--rose-gold)] transition">Home</a>
            <a href="shop.php" class="hover:text-[var(--rose-gold)] transition">Shop</a>
            <a href="about.php" class="hover:text-[var(--rose-gold)] transition">About</a>
            <a href="contact.php" class="hover:text-[var(--rose-gold)] transition">Contact</a>
        </div>
        
        <!-- Desktop Icons -->
        <div class="hidden md:flex items-center space-x-6 text-[var(--deep-green)]">
            <?php if (isset($_SESSION['user_id'])): ?>
                <?php if ($_SESSION['role'] === 'admin'): ?>
                    <a href="admin/index.php" class="hover:text-[var(--rose-gold)] transition" title="Admin Dashboard"><i class="fas fa-chart-line"></i></a>
                <?php else: ?>
                    <a href="orders.php" class="hover:text-[var(--rose-gold)] transition" title="My Orders"><i class="fas fa-user"></i></a>
                <?php endif; ?>
                <a href="ajax/logout.php" class="hover:text-[var(--rose-gold)] transition" title="Logout"><i class="fas fa-sign-out-alt"></i></a>
            <?php else: ?>
                <a href="login.php" class="hover:text-[var(--rose-gold)] transition" title="Login"><i class="fas fa-user"></i></a>
            <?php endif; ?>
            
            <a href="cart.php" class="relative hover:text-[var(--rose-gold)] transition text-xl">
                <i class="fas fa-shopping-bag"></i>
                <span id="cart-badge" class="absolute -top-2 -right-2 bg-red-500 text-white text-xs font-bold rounded-full w-5 h-5 flex items-center justify-center <?php echo ($cart_count > 0 ? '' : 'hidden'); ?>">
                    <?php echo $cart_count; ?>
                </span>
            </a>
        </div>
    </div>
    
    <!-- Mobile Nav Menu (Internal) -->
    <div id="mobile-menu" class="hidden md:hidden absolute top-full left-0 w-full bg-white shadow-md border-t border-gray-100 flex-col py-4 px-6 gap-4 font-medium text-[var(--deep-green)] z-40 relative">
        <!-- Close Button (Added inside relative to avoid overlap, or handled cleanly in the flow) -->
        <a href="index.php" class="block py-2 border-b border-gray-100 hover:text-[var(--rose-gold)]">Home</a>
        <a href="shop.php" class="block py-2 border-b border-gray-100 hover:text-[var(--rose-gold)]">Shop</a>
        <a href="about.php" class="block py-2 border-b border-gray-100 hover:text-[var(--rose-gold)]">About</a>
        <a href="contact.php" class="block py-2 border-b border-gray-100 hover:text-[var(--rose-gold)]">Contact</a>
        
        <div class="flex items-center space-x-6 py-4">
            <?php if (isset($_SESSION['user_id'])): ?>
                <?php if ($_SESSION['role'] === 'admin'): ?>
                    <a href="admin/index.php" class="hover:text-[var(--rose-gold)] transition"><i class="fas fa-chart-line mr-2"></i>Dashboard</a>
                <?php else: ?>
                    <a href="orders.php" class="hover:text-[var(--rose-gold)] transition"><i class="fas fa-user mr-2"></i>Orders</a>
                <?php endif; ?>
                <a href="ajax/logout.php" class="hover:text-[var(--rose-gold)] transition"><i class="fas fa-sign-out-alt mr-2"></i>Logout</a>
            <?php else: ?>
                <a href="login.php" class="hover:text-[var(--rose-gold)] transition"><i class="fas fa-user mr-2"></i>Login</a>
            <?php endif; ?>
            <a href="cart.php" class="relative hover:text-[var(--rose-gold)] transition">
                <i class="fas fa-shopping-bag text-xl"></i>
                <span id="cart-badge-mobile" class="absolute -top-2 -right-3 bg-red-500 text-white text-xs font-bold rounded-full w-5 h-5 flex items-center justify-center <?php echo ($cart_count > 0 ? '' : 'hidden'); ?>">
                    <?php echo $cart_count; ?>
                </span>
            </a>
        </div>
    </div>
</nav>

<!-- Main container for separating header and content clearly if needed -->
<main class="flex-grow">
