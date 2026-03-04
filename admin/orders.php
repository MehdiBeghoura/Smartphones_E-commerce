<?php
session_start();

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../login.php");
    exit();
}

require_once '../includes/db.php';
include '../includes/header.php';

$message = "";


if (isset($_GET['cancel']) && isset($_GET['order_id'])) {
    $order_id = intval($_GET['order_id']);
    
    $sql = "UPDATE orders SET status = 'cancelled' WHERE id = $order_id";
    if ($conn->query($sql)) {
        $message = "Order #$order_id has been cancelled.";
    } else {
        $message = "Error cancelling order: " . $conn->error;
    }
}


$sql = "SELECT o.id, o.user_id, o.total_price, o.status, o.created_at, u.username 
        FROM orders o
        LEFT JOIN users u ON o.user_id = u.id
        ORDER BY o.created_at DESC";
$result = $conn->query($sql);
?>

<div class="container">
    <h1>Manage Orders</h1>
    <?php if ($message != ""): ?>
        <div class="alert alert-success"><?php echo htmlspecialchars($message); ?></div>
    <?php endif; ?>

    <div class="table-responsive">
        <?php if ($result && $result->num_rows > 0): ?>
            <table class="admin-table">
                <thead>
                    <tr>
                        <th>Order ID</th>
                        <th>Customer</th>
                        <th>Total Price</th>
                        <th>Status</th>
                        <th>Date</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while ($row = $result->fetch_assoc()): 
                        
                        $date = new DateTime($row['created_at']);
                        $formattedDate = $date->format('M j, Y, g:i a');
                        
                        
                        $statusClass = '';
                        switch($row['status']) {
                            case 'pending':
                                $statusClass = 'status-pending';
                                break;
                            case 'completed':
                                $statusClass = 'status-completed';
                                break;
                            case 'cancelled':
                                $statusClass = 'status-cancelled';
                                break;
                        }
                    ?>
                        <tr>
                            <td>#<?php echo htmlspecialchars($row['id']); ?></td>
                            <td><?php echo htmlspecialchars($row['username']); ?></td>
                            <td>$<?php echo number_format($row['total_price'], 2); ?></td>
                            <td><span class="status-badge <?php echo $statusClass; ?>"><?php echo htmlspecialchars(ucfirst($row['status'])); ?></span></td>
                            <td><?php echo $formattedDate; ?></td>
                            <td class="actions">
                                <a href="order_details.php?order_id=<?php echo $row['id']; ?>" class="view-btn"><i class="fas fa-eye"></i> View</a>
                                
                                <?php if ($row['status'] === 'pending'): ?>
                                    <a href="manage_order_action.php?action=confirm&order_id=<?php echo $row['id']; ?>" 
                                       onclick="return confirm('Confirm this order?');"
                                       class="edit-btn"><i class="fas fa-check"></i> Confirm</a>
                                       
                                    <a href="manage_order_action.php?action=cancel&order_id=<?php echo $row['id']; ?>" 
                                       onclick="return confirm('Cancel this order?');"
                                       class="delete-btn"><i class="fas fa-times"></i> Cancel</a>
                                <?php endif; ?>
                            </td>
                        </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        <?php else: ?>
            <div class="alert alert-info">No orders found.</div>
        <?php endif; ?>
    </div>
</div>

<?php
include '../includes/footer.php';
$conn->close();
?>
