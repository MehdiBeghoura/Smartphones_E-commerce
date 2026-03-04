<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

require_once 'includes/db.php';
include 'includes/header.php';

$user_id = $_SESSION['user_id'];
$orders = [];

echo "<div class='order-container'>";
echo "<h2>Order History for " . htmlspecialchars($_SESSION['username']) . "</h2>";

$stmt = $conn->prepare("CALL OrderHistory(?)");
if ($stmt === false) {
    error_log("Prepare failed: (" . $conn->errno . ") " . $conn->error);
    echo "<p>An error occurred while trying to retrieve your order history. Please try again later.</p>";
} else {
    $stmt->bind_param("i", $user_id);
    if ($stmt->execute()) {
        $result = $stmt->get_result();
        if ($result && $result->num_rows > 0) {
            while ($row = $result->fetch_assoc()) {
                $orders[] = $row;
            }
            $result->free();

            echo "<table class='data-table'>";
            echo "<thead><tr><th>Order ID</th><th>Order Date</th><th>Total Amount</th><th>Status</th><th>Action</th></tr></thead>";
            echo "<tbody>";
            foreach ($orders as $order) {
                echo "<tr>";
                echo "<td data-label='Order ID'>" . htmlspecialchars($order['order_id']) . "</td>";
                $date = new DateTime($order['order_date']);
                echo "<td data-label='Order Date'>" . htmlspecialchars($date->format('F j, Y, g:i a')) . "</td>";
                echo "<td data-label='Total Amount'>$" . htmlspecialchars(number_format($order['total_price'], 2)) . "</td>";
                echo "<td data-label='Status'>" . htmlspecialchars(ucfirst($order['status'])) . "</td>";
                echo "<td class='actions'><a href='order_details.php?order_id=" . htmlspecialchars($order['order_id']) . "'>View Details</a></td>";
                echo "</tr>";
            }
            echo "</tbody></table>";
        } else {
            echo "<p class='no-orders-message'>You have no past orders.</p>";
        }
    } else {
        error_log("Execute failed: (" . $stmt->errno . ") " . $stmt->error);
        echo "<p>An error occurred while trying to retrieve your order history. Please try again later.</p>";
    }
    $stmt->close();
}

echo "<a class='back-link' href='index.php'>← Back to Home</a>";
echo "</div>";

include 'includes/footer.php';
$conn->close();
?>