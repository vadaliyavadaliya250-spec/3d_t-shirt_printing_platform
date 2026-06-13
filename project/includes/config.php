<?php
// Database Configuration – Dhruvi Sports
define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_NAME', 'dhruvi_sports');

$conn = mysqli_connect(DB_HOST, DB_USER, DB_PASS, DB_NAME);
if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}
mysqli_set_charset($conn, "utf8mb4");

// Session helpers
function isCustomerLoggedIn() {
    return isset($_SESSION['customer_id']);
}
function isAdminLoggedIn() {
    return isset($_SESSION['admin_id']);
}
function redirect($url) {
    header("Location: $url");
    exit;
}
function sanitize($conn, $val) {
    return mysqli_real_escape_string($conn, trim($val));
}
?>
