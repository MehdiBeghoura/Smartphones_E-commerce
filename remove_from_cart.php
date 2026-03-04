<?php
session_start();
require_once 'includes/cart_functions.php';
require_once 'includes/db.php';

if (isset($_SESSION['user_id']) && !isset($_SESSION['cart_loaded'])) {
    loadCartFromDatabase($conn);
    $_SESSION['cart_loaded'] = true;
}

if (!isset($_GET['id']) || empty($_GET['id'])) {
    die("Product ID not provided.");
}

$productId = intval($_GET['id']);
removeFromCart($productId);



header("Location: cart.php");
exit();
?>
