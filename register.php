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
    $name = trim($_POST['name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    $confirm_password = $_POST['confirm_password'] ?? '';
    
    if (empty($name) || empty($email) || empty($password)) {
        $error = 'Please fill in all fields.';
    } elseif ($password !== $confirm_password) {
        $error = 'Passwords do not match.';
    } elseif (strlen($password) < 6) {
        $error = 'Password must be at least 6 characters.';
    } else {
        // Check if email exists
        $check_query = "SELECT id FROM users WHERE email = ?";
        $stmt_check = mysqli_prepare($conn, $check_query);
        mysqli_stmt_bind_param($stmt_check, "s", $email);
        mysqli_stmt_execute($stmt_check);
        $result_check = mysqli_stmt_get_result($stmt_check);
        
        if (mysqli_num_rows($result_check) > 0) {
            $error = 'An account with this email already exists.';
        } else {
            // Hash password and insert
            $hashed = password_hash($password, PASSWORD_BCRYPT);
            
            $insert_query = "INSERT INTO users (name, email, password) VALUES (?, ?, ?)";
            $stmt_in = mysqli_prepare($conn, $insert_query);
            
            if ($stmt_in) {
                mysqli_stmt_bind_param($stmt_in, "sss", $name, $email, $hashed);
                if (mysqli_stmt_execute($stmt_in)) {
                    // Log user in automatically
                    $_SESSION['user_id'] = mysqli_insert_id($conn);
                    $_SESSION['name'] = $name;
                    $_SESSION['email'] = $email;
                    $_SESSION['role'] = 'user';
                    
                    // Safe redirect
                    $allowed_redirects = ['checkout.php', 'index.php', 'cart.php', 'orders.php'];
                    $clean_redirect = basename($redirect);
                    if (!in_array($clean_redirect, $allowed_redirects) && strpos($redirect, 'product.php') === false) {
                        $redirect = 'index.php';
                    }
                    
                    header("Location: " . $redirect);
                    exit();
                } else {
                    $error = 'Registration failed. Please try again.';
                }
            } else {
                $error = 'Database error occurred.';
            }
        }
    }
}

require_once __DIR__ . '/includes/header.php';
?>

<div class="py-20 bg-[var(--cream)] px-4 flex items-center justify-center min-h-screen">
    <div class="w-full max-w-md bg-white p-8 md:p-10 rounded-2xl shadow-sm border border-gray-100">
        <div class="text-center mb-8">
            <h1 class="text-3xl font-heading font-bold text-[var(--deep-green)] tracking-wide mb-2">Create Account</h1>
            <p class="text-gray-500 font-light text-sm">Join Bloom & Grace to manage your orders</p>
        </div>
        
        <?php if (!empty($error)): ?>
            <div class="bg-red-50 text-red-600 p-3 rounded mb-6 text-sm flex items-center gap-2">
                <i class="fas fa-exclamation-circle pt-0.5"></i> <?php echo htmlspecialchars($error); ?>
            </div>
        <?php endif; ?>
        
        <form action="register.php?redirect=<?php echo urlencode($redirect); ?>" method="POST" class="space-y-5">
            <div>
                <label for="name" class="form-label">Full Name</label>
                <input type="text" id="name" name="name" class="input-minimal" placeholder="Jane Doe" required value="<?php echo htmlspecialchars($_POST['name'] ?? ''); ?>">
            </div>
            
            <div>
                <label for="email" class="form-label">Email Address</label>
                <input type="email" id="email" name="email" class="input-minimal" placeholder="email@example.com" required value="<?php echo htmlspecialchars($_POST['email'] ?? ''); ?>">
            </div>
            
            <div>
                <label for="password" class="form-label">Password</label>
                <input type="password" id="password" name="password" class="input-minimal" placeholder="••••••••" required>
            </div>
            
            <div>
                <label for="confirm_password" class="form-label">Confirm Password</label>
                <input type="password" id="confirm_password" name="confirm_password" class="input-minimal" placeholder="••••••••" required>
            </div>
            
            <button type="submit" class="btn-primary w-full py-3 mt-4 text-lg">Create Account</button>
        </form>
        
        <div class="mt-8 text-center text-sm text-gray-500">
            Already have an account? <a href="login.php?redirect=<?php echo urlencode($redirect); ?>" class="text-[var(--rose-gold)] font-medium hover:underline">Sign In</a>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
