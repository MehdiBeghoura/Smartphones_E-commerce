<?php
session_start();
require_once 'includes/db.php';
require_once 'includes/cart_functions.php';


if (!isset($_SESSION['user_id'])) {
    if (isset($_SERVER['HTTP_X_REQUESTED_WITH']) && strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) === 'xmlhttprequest') {
        echo json_encode(['success' => false, 'message' => 'Please log in to update your cart.']);
    } else {
        header("Location: login.php");
    }
    exit();
}


if (!isset($_POST['product_id']) || !isset($_POST['quantity'])) {
    if (isset($_SERVER['HTTP_X_REQUESTED_WITH']) && strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) === 'xmlhttprequest') {
        echo json_encode(['success' => false, 'message' => 'Invalid request.']);
    } else {
        $_SESSION['cart_message'] = 'Invalid request.';
        $_SESSION['cart_message_type'] = 'error';
        header("Location: cart.php");
    }
    exit();
}

$productId = intval($_POST['product_id']);
$quantity = intval($_POST['quantity']);


if ($quantity < 1) {
    $quantity = 1;
}


$sql = "SELECT id FROM smartphones WHERE id = $productId";
$result = $conn->query($sql);

if ($result && $result->num_rows > 0) {
 
    $message = "Cart updated successfully!";
    
   
    if ($quantity > 0) {
        $_SESSION['cart'][$productId] = $quantity;
    } else {
        unset($_SESSION['cart'][$productId]);
    }
    
 
    saveCartToDatabase($conn);
    
    $success = true;
} else {
    $message = "Product not found.";
    $success = false;
}


if (isset($_SERVER['HTTP_X_REQUESTED_WITH']) && strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) === 'xmlhttprequest') {
    echo json_encode(['success' => $success, 'message' => $message]);
} else {
    $_SESSION['cart_message'] = $message;
    $_SESSION['cart_message_type'] = $success ? 'success' : 'error';
    header("Location: cart.php");
}

$conn->close();
?> 