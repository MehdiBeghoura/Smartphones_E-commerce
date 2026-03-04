<?php
session_start();
require_once 'includes/db.php';
require_once 'includes/cart_functions.php';


if (isset($_SESSION['user_id']) && !isset($_SESSION['cart_loaded'])) {
    loadCartFromDatabase($conn);
    $_SESSION['cart_loaded'] = true;
}

include 'includes/header.php';
$cart = isset($_SESSION['cart']) ? $_SESSION['cart'] : array();
?>

<div class="cart-page-wrapper">
    <h1>Your Shopping Cart</h1>
    <?php if (empty($cart)) : ?>
        <div class="empty-cart-message-block">
            <p class="empty-cart-text">Your cart is empty.</p>
            <a class="back-link" href="index.php">← Back to Smartphones List</a>
        </div>
    <?php else: ?>
        <table class="data-table">
            <thead>
                <tr>
                    <th>Product</th>
                    <th>Quantity</th>
                    <th>Price</th>
                    <th>Subtotal</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
            <?php
            $total = 0;
            foreach ($cart as $productId => $quantity) {
                $sql = "SELECT brand, model, price, image_url, stock FROM smartphones WHERE id = $productId";
                $result = $conn->query($sql);
                if ($result && $result->num_rows > 0) {
                    $product = $result->fetch_assoc();
                    $subtotal = $product['price'] * $quantity;
                    $total += $subtotal;
                    echo "<tr>";
                    echo "<td>" . $product['brand'] . " " . $product['model'] . "</td>";
                    echo "<td class='quantity-cell'>";
                    echo '<form action="update_cart.php" method="post" class="cart-quantity-form">';
                    echo '<input type="hidden" name="product_id" value="' . $productId . '">';
                    echo '<div class="quantity-input-group">';
                    echo '<button type="button" class="quantity-btn minus-btn"><i class="fas fa-minus"></i></button>';
                    echo '<input type="number" name="quantity" value="' . $quantity . '" min="1" data-product-id="' . $productId . '">';
                    echo '<button type="button" class="quantity-btn plus-btn"><i class="fas fa-plus"></i></button>';
                    echo '</div>';
                    echo '<button type="submit" class="update-cart-btn">Update</button>';
                    echo '</form>';
                    echo "</td>";
                    echo "<td>$" . number_format($product['price'], 2) . "</td>";
                    echo "<td>$" . number_format($subtotal, 2) . "</td>";
                    echo '<td class="actions"><a class="remove-item-button" href="remove_from_cart.php?id=' . $productId . '"><i class="fas fa-trash"></i> Remove</a></td>';
                    echo "</tr>";
                }
            }
            ?>
            <tr class="total-row">
                <td colspan="3" class="align-right"><strong>Total:</strong></td>
                <td colspan="2"><strong>$<?php echo number_format($total, 2); ?></strong></td>
            </tr>
            </tbody>
        </table>
        <div class="cart-actions">
            <a class="checkout-button" href="checkout.php">Proceed to Checkout</a>
        </div>
        <a class="back-link" href="index.php">← Back to Smartphones List</a>
    <?php endif; ?>
</div>

<?php 
include 'includes/footer.php';
$conn->close(); 
?>