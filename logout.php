<?php
session_start();
require_once 'includes/db.php';
require_once 'includes/cart_functions.php';

// If user is logged in and has items in cart, save to database before logout
if (isset($_SESSION['user_id']) && isset($_SESSION['cart']) && !empty($_SESSION['cart'])) {
    saveCartToDatabase($conn);
}

$_SESSION = array();

session_destroy();

if (ini_get("session.use_cookies")) {
    setcookie(session_name(), '', time() - 42000);
}

header("Location: login.php");
exit();
?>
