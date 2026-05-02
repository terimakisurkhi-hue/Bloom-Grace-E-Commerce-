<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (!isset($_SESSION['user_id'])) {
    // Current file location to redirect back
    $current_url = $_SERVER['REQUEST_URI'];
    header("Location: login.php?redirect=" . urlencode($current_url));
    exit();
}
?>
