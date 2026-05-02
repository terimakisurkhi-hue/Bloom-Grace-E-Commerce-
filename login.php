<?php
require_once __DIR__ . '/config/db.php';

// Redirect if already logged in
if (isset($_SESSION['user_id'])) {
    header("Location: index.php");
    exit();
}

$error = '';
$redirect = isset($_GET['redirect']) ? $_GET['redirect'] : 'index.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    
    if (empty($email) || empty($password)) {
        $error = 'Please enter both email and password.';
    } else {
        $query = "SELECT * FROM users WHERE email = ?";
        $stmt = mysqli_prepare($conn, $query);
        if ($stmt) {
            mysqli_stmt_bind_param($stmt, "s", $email);
            mysqli_stmt_execute($stmt);
            $result = mysqli_stmt_get_result($stmt);
            
            if ($row = mysqli_fetch_assoc($result)) {
                if (password_verify($password, $row['password'])) {
                    // Password correct, set session
                    $_SESSION['user_id'] = $row['id'];
                    $_SESSION['name'] = $row['name'];
                    $_SESSION['email'] = $row['email'];
                    $_SESSION['role'] = $row['role'];
                    
                    // Safe redirect
                    $allowed_redirects = ['checkout.php', 'index.php', 'cart.php', 'orders.php'];
                    $clean_redirect = basename($redirect);
                    if (!in_array($clean_redirect, $allowed_redirects) && strpos($redirect, 'product.php') === false) {
                        $redirect = 'index.php';
                    }
                    
                    header("Location: " . $redirect);
                    exit();
                } else {
                    $error = 'Invalid email or password.';
                }
            } else {
                $error = 'Invalid email or password.';
            }
        } else {
            $error = 'Database error occurred.';
        }
    }
}

require_once __DIR__ . '/includes/header.php';
?>

<div class="h-screen flex items-center justify-center py-20 bg-[var(--cream)] px-4">
    <div class="w-full max-w-md bg-white p-8 md:p-10 rounded-2xl shadow-sm border border-gray-100">
        <div class="text-center mb-8">
            <h1 class="text-3xl font-heading font-bold text-[var(--deep-green)] tracking-wide mb-2">Welcome Back</h1>
            <p class="text-gray-500 font-light text-sm">Sign in to your account</p>
        </div>
        
        <?php if (!empty($error)): ?>
            <div class="bg-red-50 text-red-600 p-3 rounded mb-6 text-sm flex items-center gap-2">
                <i class="fas fa-exclamation-circle pt-0.5"></i> <?php echo htmlspecialchars($error); ?>
            </div>
        <?php endif; ?>
        
        <form action="login.php?redirect=<?php echo urlencode($redirect); ?>" method="POST" class="space-y-6">
            <div>
                <label for="email" class="form-label">Email Address</label>
                <input type="email" id="email" name="email" class="input-minimal" placeholder="email@example.com" required value="<?php echo htmlspecialchars($_POST['email'] ?? ''); ?>">
            </div>
            
            <div>
                <div class="flex justify-between items-center mb-1">
                    <label for="password" class="form-label mb-0">Password</label>
                    <a href="#" class="text-xs text-[var(--rose-gold)] hover:underline">Forgot password?</a>
                </div>
                <input type="password" id="password" name="password" class="input-minimal" placeholder="••••••••" required>
            </div>
            
            <button type="submit" class="btn-primary w-full py-3 mt-4 text-lg">Sign In</button>
        </form>
        
        <div class="mt-8 text-center text-sm text-gray-500">
            Don't have an account? <a href="register.php?redirect=<?php echo urlencode($redirect); ?>" class="text-[var(--rose-gold)] font-medium hover:underline">Create Account</a>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
