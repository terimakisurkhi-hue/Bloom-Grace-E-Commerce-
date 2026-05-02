<?php
session_start();

$host = 'localhost';
$username = 'root';
$password = '';
$database = 'bloom_grace';

$conn = mysqli_connect($host, $username, $password, $database);

if (!$conn) {
    die(json_encode(['success' => false, 'message' => 'Database connection failed: ' . mysqli_connect_error()]));
}

mysqli_set_charset($conn, 'utf8mb4');
?>
