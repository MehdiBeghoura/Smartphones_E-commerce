<?php
session_start();
require_once 'includes/db.php';
include 'includes/header.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$cart = isset($_SESSION['cart']) ? $_SESSION['cart'] : array();

if (empty($cart)) {
    echo "<div class='order-container'><p>Your cart is empty.</p></div>";
    include 'includes/footer.php';
    exit();
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $user_id = $_SESSION['user_id'];
    try {
        $conn->begin_transaction();

        $insufficient_stock = [];
        foreach ($cart as $productId => $quantity) {
            $stmt = $conn->prepare("SELECT stock, brand, model FROM smartphones WHERE id = ?");
            $stmt->bind_param("i", $productId);
            $stmt->execute();
            $result = $stmt->get_result();
            $product = $result->fetch_assoc();
            $stmt->close();
            if (!$product || $product['stock'] < $quantity) {
                $insufficient_stock[] = ($product ? $product['brand'] . ' ' . $product['model'] : 'Unknown product') . " (Available: " . ($product ? $product['stock'] : '0') . ", Requested: $quantity)";
            }
        }
        if (!empty($insufficient_stock)) {
            echo "<div class='order-container'><p class='checkout-message error-message'>Order failed: Insufficient stock for the following items:<br>" . implode('<br>', array_map('htmlspecialchars', $insufficient_stock)) . "</p></div>";
            $conn->rollback();
            include 'includes/footer.php';
            exit();
        }

        $stmt = $conn->prepare("DELETE FROM cart WHERE user_id = ?");
        $stmt->bind_param("i", $user_id);
        $stmt->execute();
        $stmt->close();
        
        foreach ($cart as $productId => $quantity) {
            $stmt = $conn->prepare("INSERT INTO cart (user_id, smartphone_id, quantity) VALUES (?, ?, ?)");
            $stmt->bind_param("iii", $user_id, $productId, $quantity);
            $stmt->execute();
            $stmt->close();
        }
        
        $stmt = $conn->prepare("CALL PlaceOrder(?)");
        $stmt->bind_param("i", $user_id);
        $stmt->execute();
        
        $stmt = $conn->prepare("SELECT MAX(id) AS order_id FROM orders WHERE user_id = ?");
        $stmt->bind_param("i", $user_id);
        $stmt->execute();
        $result = $stmt->get_result();
        $row = $result->fetch_assoc();
        $order_id = $row['order_id'];
        $stmt->close();
        
        $conn->commit();
        
        unset($_SESSION['cart']);
        
        echo "<div class='order-container'><p class='checkout-message success-message'>Order placed successfully! Your order ID is $order_id.</p></div>";
        include 'includes/footer.php';
        exit();
    } catch (Exception $e) {
        $conn->rollback();
        echo "<div class='order-container'><p class='checkout-message error-message'>Error processing your order: " . htmlspecialchars($e->getMessage()) . "</p></div>";
        include 'includes/footer.php';
        exit();
    }
}
?>

<div class="order-container">
    <h1>Checkout</h1>
    <h2>Order Summary</h2>
    <table>
      <tr>
         <th>Product</th>
         <th>Quantity</th>
         <th>Price</th>
         <th>Subtotal</th>
      </tr>
      <?php
      $total = 0;
      foreach ($cart as $productId => $quantity) {
         $sql = "SELECT brand, model, price FROM smartphones WHERE id = $productId";
         $result = $conn->query($sql);
         if($result && $result->num_rows > 0) {
            $row = $result->fetch_assoc();
            $subtotal = $row['price'] * $quantity;
            $total += $subtotal;
            echo "<tr>";
            echo "<td>" . $row['brand'] . " " . $row['model'] . "</td>";
            echo "<td>" . $quantity . "</td>";
            echo "<td>$" . number_format($row['price'],2) . "</td>";
            echo "<td>$" . number_format($subtotal,2) . "</td>";
            echo "</tr>";
         }
      }
      echo "<tr><td colspan='3' class='align-right'><strong>Total:</strong></td><td><strong>$" . number_format($total,2) . "</strong></td></tr>";
      ?>
    </table>
    <form method="post" action="checkout.php" class="checkout-form-container">
       <input type="submit" value="Place Order" class="place-order-button">
    </form>
    <a class="back-link" href="cart.php">← Back to Cart</a>
</div>

<?php
include 'includes/footer.php';
$conn->close();
?>