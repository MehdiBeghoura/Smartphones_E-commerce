<?php
session_start();
require_once 'includes/cart_functions.php';
require_once 'includes/db.php';


if (isset($_SESSION['user_id']) && !isset($_SESSION['cart_loaded'])) {
    loadCartFromDatabase($conn);
    $_SESSION['cart_loaded'] = true;
}

if (!isset($_SESSION['user_id'])) {
    if (isset($_SERVER['HTTP_X_REQUESTED_WITH']) && strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) === 'xmlhttprequest') {
        echo json_encode(['success' => false, 'message' => 'Please log in to add items to your cart.', 'redirect' => 'login.php']);
    } else {
        header("Location: login.php");
    }
    exit();
}

if (!isset($_GET['id']) || empty($_GET['id'])) {
    if (isset($_SERVER['HTTP_X_REQUESTED_WITH']) && strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) === 'xmlhttprequest') {
        echo json_encode(['success' => false, 'message' => 'Product ID not provided.']);
    } else {
        die("Product ID not provided.");
    }
    exit();
}

$productId = intval($_GET['id']);
$quantity = isset($_GET['quantity']) ? intval($_GET['quantity']) : 1;


if ($quantity < 1) {
    $quantity = 1;
}


$result = addToCart($productId, $conn, $quantity);

if (isset($_SERVER['HTTP_X_REQUESTED_WITH']) && strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) === 'xmlhttprequest') {
    echo json_encode($result);
} else {
    $_SESSION['cart_message'] = $result['message'];
    $_SESSION['cart_message_type'] = $result['success'] ? 'success' : 'error';
    if ($result['success']) {
        header("Location: cart.php");
    } else {
        $redirect_url = isset($_SERVER['HTTP_REFERER']) ? $_SERVER['HTTP_REFERER'] : 'index.php';
        header("Location: " . $redirect_url);
    }
}
?>