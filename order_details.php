<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

require_once 'includes/db.php';
include 'includes/header.php';

if (!isset($_GET['order_id']) || !is_numeric($_GET['order_id'])) {
    echo "<div class='order-container'>";
    echo "<div class='alert alert-danger'>Invalid order ID.</div>";
    echo "<a class='button button-primary' href='profile.php'>Back to Order History</a>";
    echo "</div>";
    include 'includes/footer.php';
    exit();
}

$order_id = (int)$_GET['order_id'];
$user_id = $_SESSION['user_id'];

$check_stmt = $conn->prepare("SELECT user_id FROM orders WHERE id = ?");
$check_stmt->bind_param("i", $order_id);
$check_stmt->execute();
$check_result = $check_stmt->get_result();

if ($check_result->num_rows === 0) {
    echo "<div class='order-container'>";
    echo "<div class='alert alert-danger'>Order not found.</div>";
    echo "<a class='button button-primary' href='profile.php'>Back to Order History</a>";
    echo "</div>";
    include 'includes/footer.php';
    $check_stmt->close();
    $conn->close();
    exit();
}

$order_owner = $check_result->fetch_assoc();
$check_stmt->close();

if ($order_owner['user_id'] != $user_id) {
    echo "<div class='order-container'>";
    echo "<div class='alert alert-danger'>You do not have permission to view this order.</div>";
    echo "<a class='button button-primary' href='profile.php'>Back to Order History</a>";
    echo "</div>";
    include 'includes/footer.php';
    $conn->close();
    exit();
}

echo "<div class='order-container'>";
echo "<h2>Order Details</h2>";

$stmt = $conn->prepare("CALL OrderDetails(?)");
if ($stmt === false) {
    error_log("Prepare failed: (" . $conn->errno . ") " . $conn->error);
    echo "<div class='alert alert-danger'>An error occurred while retrieving order details. Please try again later.</div>";
} else {
    $stmt->bind_param("i", $order_id);
    
    if ($stmt->execute()) {
        $result = $stmt->get_result();
        if ($result && $result->num_rows > 0) {
            $orderHeader = $result->fetch_assoc();
            
            echo "<div class='order-header'>";
            echo "<h4>Order #" . htmlspecialchars($orderHeader['order_id']) . "</h4>";
            echo "</div>";
            echo "<div class='order-details'>";
            echo "<div class='order-details-grid'>";
            
            echo "<div class='order-detail-item'>";
            echo "<strong>Customer</strong>";
            echo "<div class='order-detail-value'>" . htmlspecialchars($orderHeader['username']) . "</div>";
            echo "</div>";
            
            echo "<div class='order-detail-item'>";
            echo "<strong>Email</strong>";
            echo "<div class='order-detail-value'>" . htmlspecialchars($orderHeader['email']) . "</div>";
            echo "</div>";
            
            $date = new DateTime($orderHeader['order_date']);
            
            echo "<div class='order-detail-item'>";
            echo "<strong>Order Date</strong>";
            echo "<div class='order-detail-value'>" . htmlspecialchars($date->format('F j, Y, g:i a')) . "</div>";
            echo "</div>";
            
            echo "<div class='order-detail-item'>";
            echo "<strong>Status</strong>";
            $statusClass = "";
            if ($orderHeader['status'] == 'completed') $statusClass = "status-completed";
            else if ($orderHeader['status'] == 'cancelled') $statusClass = "status-cancelled";
            else $statusClass = "status-pending";
            
            echo "<div class='order-detail-value'><span class='status-badge " . $statusClass . "'>" . 
                htmlspecialchars(ucfirst($orderHeader['status'])) . "</span></div>";
            echo "</div>";
            
            echo "</div>";
            echo "</div>";
            
            $stmt->next_result();
            $result = $stmt->get_result();
            
            if ($result && $result->num_rows > 0) {
                echo "<h4 class='order-items-title'>Items Ordered</h4>";
                echo "<div class='table-responsive'>";
                echo "<table class='data-table'>";
                echo "<thead><tr><th>Product</th><th>Quantity</th><th>Unit Price</th><th>Line Total</th></tr></thead>";
                echo "<tbody>";
                
                $total = 0;
                while ($item = $result->fetch_assoc()) {
                    echo "<tr>";
                    echo "<td data-label='Product'>" . htmlspecialchars($item['brand'] . ' ' . $item['model']) . "</td>";
                    echo "<td data-label='Quantity'>" . htmlspecialchars($item['quantity']) . "</td>";
                    echo "<td data-label='Unit Price'>$" . htmlspecialchars(number_format($item['unit_price'], 2)) . "</td>";
                    echo "<td data-label='Line Total'>$" . htmlspecialchars(number_format($item['line_total'], 2)) . "</td>";
                    echo "</tr>";
                    
                    $total += $item['line_total'];
                }
                
                echo "</tbody>";
                echo "<tfoot>";
                echo "<tr>";
                echo "<th colspan='3' class='align-right'>Total:</th>";
                echo "<th>$" . number_format($orderHeader['total_price'], 2) . "</th>";
                echo "</tr>";
                echo "</tfoot>";
                echo "</table>";
                echo "</div>";
                
                if ($orderHeader['status'] == 'pending') {
                    echo "<form action='cancel_order.php' method='post' class='margin-top-small' onsubmit='return confirm(\"Are you sure you want to cancel this order?\")'>";
                    echo "<input type='hidden' name='order_id' value='" . htmlspecialchars($order_id) . "'>";
                    echo "<button type='submit' class='button button-danger'>Cancel Order</button>";
                    echo "</form>";
                }
            } else {
                echo "<div class='alert alert-warning'>No items found for this order.</div>";
            }
        } else {
            echo "<div class='alert alert-warning'>Order information not found.</div>";
        }
    } else {
        error_log("Execute failed: (" . $stmt->errno . ") " . $stmt->error);
        echo "<div class='alert alert-danger'>An error occurred while retrieving order details. Please try again later.</div>";
    }
    $stmt->close();
}

echo "<div class='margin-top-large'>";
echo "<a class='button button-primary' href='profile.php'>Back to Order History</a>";
echo "</div>";
echo "</div>";

include 'includes/footer.php';
$conn->close();
?>