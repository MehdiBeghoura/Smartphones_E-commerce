<?php
session_start();

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../login.php");
    exit();
}

require_once '../includes/db.php';
include '../includes/header.php';

if (!isset($_GET['user_id']) || !is_numeric($_GET['user_id'])) {
    echo "<div class='container'>";
    echo "<div class='alert alert-danger'>Invalid user ID.</div>";
    echo "<a class='button button-primary' href='users.php'>Back to Users</a>";
    echo "</div>";
    include '../includes/footer.php';
    exit();
}

$user_id = (int)$_GET['user_id'];

$user_stmt = $conn->prepare("SELECT username, email FROM users WHERE id = ?");
$user_stmt->bind_param("i", $user_id);
$user_stmt->execute();
$user_result = $user_stmt->get_result();

if ($user_result->num_rows === 0) {
    echo "<div class='container'>";
    echo "<div class='alert alert-danger'>User not found.</div>";
    echo "<a class='button button-primary' href='users.php'>Back to Users</a>";
    echo "</div>";
    include '../includes/footer.php';
    $user_stmt->close();
    $conn->close();
    exit();
}

$user = $user_result->fetch_assoc();
$user_stmt->close();
?>

<div class="container">
    <h1>Orders for User: <?php echo htmlspecialchars($user['username']); ?></h1>
    <p><strong>Email:</strong> <?php echo htmlspecialchars($user['email']); ?></p>

    <?php
    $order_stmt = $conn->prepare("
        SELECT o.id, o.created_at as order_date, o.status, o.total_price,
               COUNT(od.id) as item_count
        FROM orders o
        LEFT JOIN order_details od ON o.id = od.order_id
        WHERE o.user_id = ?
        GROUP BY o.id
        ORDER BY o.created_at DESC
    ");
    
    $order_stmt->bind_param("i", $user_id);
    $order_stmt->execute();
    $orders_result = $order_stmt->get_result();
    
    if ($orders_result->num_rows > 0) {
        echo "<table class='data-table'>";
        echo "<thead><tr><th>Order ID</th><th>Date</th><th>Status</th><th>Items</th><th>Total</th><th>Actions</th></tr></thead>";
        echo "<tbody>";
        
        while ($order = $orders_result->fetch_assoc()) {
            $date = new DateTime($order['order_date']);
            
            echo "<tr>";
            echo "<td data-label='Order ID'>#" . htmlspecialchars($order['id']) . "</td>";
            echo "<td data-label='Date'>" . htmlspecialchars($date->format('F j, Y, g:i a')) . "</td>";
            
            $statusClass = "";
            if ($order['status'] == 'completed') $statusClass = "status-completed";
            else if ($order['status'] == 'cancelled') $statusClass = "status-cancelled";
            else $statusClass = "status-pending";
            
            echo "<td data-label='Status'><span class='status-badge " . $statusClass . "'>" . 
                htmlspecialchars(ucfirst($order['status'])) . "</span></td>";
            
            echo "<td data-label='Items'>" . htmlspecialchars($order['item_count']) . "</td>";
            echo "<td data-label='Total'>$" . htmlspecialchars(number_format($order['total_price'], 2)) . "</td>";
            echo "<td data-label='Actions' class='actions'>";
            echo "<a href='order_details.php?order_id=" . $order['id'] . "'>View Details</a>";
            echo "</td>";
            echo "</tr>";
        }
        
        echo "</tbody>";
        echo "</table>";
    } else {
        echo "<div class='no-orders-message'>";
        echo "<p>This user has not placed any orders yet.</p>";
        echo "</div>";
    }
    
    $order_stmt->close();
    ?>

    <div class="margin-top-medium">
        <a class="button button-primary" href="users.php">Back to Users</a>
    </div>
</div>

<?php
include '../includes/footer.php';
$conn->close();
?> 