<?php
session_start();

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../login.php");
    exit();
}

require_once '../includes/db.php';
include '../includes/header.php';


if (!isset($_GET['order_id']) || empty($_GET['order_id'])) {
    echo "<div class='container'><p>Order ID not provided.</p></div>";
    include '../includes/footer.php';
    exit();
}

$order_id = intval($_GET['order_id']);


$sql = "SELECT od.*, s.brand, s.model, s.image_url 
        FROM order_details od
        INNER JOIN smartphones s ON od.smartphone_id = s.id
        WHERE od.order_id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $order_id);
$stmt->execute();
$result = $stmt->get_result();
?>

<div class="order-details-page-wrapper">
    <h1>Order Details for Order #<?php echo $order_id; ?></h1>

    <?php
   
    $status_stmt = $conn->prepare("SELECT status FROM orders WHERE id = ?");
    if ($status_stmt) {
        $status_stmt->bind_param("i", $order_id);
        $status_stmt->execute();
        $status_result = $status_stmt->get_result();
        if ($status_row = $status_result->fetch_assoc()) {
            if ($status_row['status'] === 'cancelled') {
                echo "<div class='status-banner error-banner' role='alert'><strong>Order Cancelled</strong></div>";
            } elseif ($status_row['status'] === 'completed') {
                echo "<div class='status-banner success-banner' role='alert'><strong>Order Confirmed</strong></div>";
            }
        }
       
    } else {
        echo "<p class='text-danger'>Error fetching order status.</p>";
    }
    ?>

    <?php if ($result && $result->num_rows > 0): ?>
        <table border="1" cellpadding="5" cellspacing="0">
            <tr>
                <th>Brand</th>
                <th>Model</th>
                <th>Quantity</th>
                <th>Price</th>
                <th>Subtotal</th>
            </tr>
            <?php while ($row = $result->fetch_assoc()):
                $subtotal = $row['price'] * $row['quantity'];
            ?>
            <tr>
                <td><?php echo htmlspecialchars($row['brand']); ?></td>
                <td><?php echo htmlspecialchars($row['model']); ?></td>
                <td><?php echo htmlspecialchars($row['quantity']); ?></td>
                <td>$<?php echo number_format($row['price'], 2); ?></td>
                <td>$<?php echo number_format($subtotal, 2); ?></td>
            </tr>
            <?php endwhile; ?>
        </table>
    <?php else: ?>
        <p>No details found for this order.</p>
    <?php endif; ?>
    <br>

    <?php
   
    if (isset($status_row) && $status_row['status'] === 'pending') {
        echo "<div class='admin-order-actions'>";
        echo "<a href='manage_order_action.php?action=confirm&order_id=" . $order_id . "' class='action-button confirm-button' onclick=\"return confirm('Confirm this order?');\">Confirm Order</a>";
        echo "<a href='manage_order_action.php?action=cancel&order_id=" . $order_id . "' class='action-button cancel-button' onclick=\"return confirm('Cancel this order?');\">Cancel Order</a>";
        echo "</div>";
    }
    
    if (isset($status_stmt) && $status_stmt) {
        $status_stmt->close();
    }
    ?>

    <a class="back-link" href="orders.php">← Back to Orders</a>
</div>

<?php
$stmt->close();
include '../includes/footer.php';
$conn->close();
?>
