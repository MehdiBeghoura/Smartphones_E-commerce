<?php
function addToCart($productId, $conn, $quantity = 1) {
    if (!isset($_SESSION['cart'])) {
        $_SESSION['cart'] = array();
    }

    $sql = "SELECT stock, brand, model FROM smartphones WHERE id = $productId";
    $result = $conn->query($sql);
    
    if ($result && $result->num_rows > 0) {
        $product = $result->fetch_assoc();
        
        $current_quantity = isset($_SESSION['cart'][$productId]) ? $_SESSION['cart'][$productId] : 0;
        $new_quantity = $current_quantity + $quantity;
        
        $message = "Item added to cart!";
        
        $_SESSION['cart'][$productId] = $new_quantity;
        
        if (isset($_SESSION['user_id'])) {
            saveCartToDatabase($conn);
        }
        
        return ['success' => true, 'message' => $message];
    } else {
        return ['success' => false, 'message' => 'Product not found.'];
    }
}

function removeFromCart($productId) {
    if (isset($_SESSION['cart'][$productId])) {
        unset($_SESSION['cart'][$productId]);
        
        if (isset($_SESSION['user_id'])) {
            global $conn;
            saveCartToDatabase($conn);
        }
    }
}

function saveCartToDatabase($conn) {
    if (!isset($_SESSION['user_id']) || empty($_SESSION['cart'])) {
        return;
    }
    
    $userId = $_SESSION['user_id'];
    
    $clearSql = "DELETE FROM cart WHERE user_id = ?";
    $clearStmt = $conn->prepare($clearSql);
    $clearStmt->bind_param("i", $userId);
    $clearStmt->execute();
    $clearStmt->close();
    
    foreach ($_SESSION['cart'] as $productId => $quantity) {
        $insertSql = "INSERT INTO cart (user_id, smartphone_id, quantity) VALUES (?, ?, ?)";
        $insertStmt = $conn->prepare($insertSql);
        $insertStmt->bind_param("iii", $userId, $productId, $quantity);
        $insertStmt->execute();
        $insertStmt->close();
    }
}

function loadCartFromDatabase($conn) {
    if (!isset($_SESSION['user_id'])) {
        return;
    }
    
    $userId = $_SESSION['user_id'];
    
    if (!isset($_SESSION['cart'])) {
        $_SESSION['cart'] = array();
    }
    
    $sql = "SELECT smartphone_id, quantity FROM cart WHERE user_id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $userId);
    $stmt->execute();
    $result = $stmt->get_result();
    
    while ($row = $result->fetch_assoc()) {
        $_SESSION['cart'][$row['smartphone_id']] = $row['quantity'];
    }
    
    $stmt->close();
}
?>