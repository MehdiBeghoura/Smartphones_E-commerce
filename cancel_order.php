<?php
session_start();
require_once 'includes/db.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

if (!isset($_POST['order_id']) || !is_numeric($_POST['order_id'])) {
    $_SESSION['message'] = ['type' => 'danger', 'text' => 'Invalid request.'];
    header("Location: profile.php");
    exit();
}

$order_id = (int)$_POST['order_id'];
$user_id = $_SESSION['user_id'];

$conn->begin_transaction();

try {
    $stmt = $conn->prepare("SELECT user_id, status FROM orders WHERE id = ?");
    if (!$stmt) {
        throw new Exception("Failed to prepare statement: " . $conn->error);
    }
    $stmt->bind_param("i", $order_id);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows === 0) {
        $_SESSION['message'] = ['type' => 'danger', 'text' => 'Order not found.'];
        header("Location: profile.php");
        $stmt->close();
        $conn->rollback();
        exit();
    }

    $order = $result->fetch_assoc();
    $stmt->close();

    if ($order['user_id'] != $user_id) {
        $_SESSION['message'] = ['type' => 'danger', 'text' => 'You do not have permission to cancel this order.'];
        header("Location: profile.php");
        $conn->rollback();
        exit();
    }

    if ($order['status'] !== 'pending') {
        $_SESSION['message'] = ['type' => 'warning', 'text' => 'This order cannot be cancelled as it is no longer pending.'];
        header("Location: order_details.php?order_id=" . $order_id);
        $conn->rollback();
        exit();
    }

    $update_stmt = $conn->prepare("UPDATE orders SET status = 'cancelled' WHERE id = ?");
    if (!$update_stmt) {
        throw new Exception("Failed to prepare update statement: " . $conn->error);
    }
    $update_stmt->bind_param("i", $order_id);
    
    if ($update_stmt->execute()) {
        $conn->commit();
        $_SESSION['message'] = ['type' => 'success', 'text' => 'Order #' . $order_id . ' has been successfully cancelled.'];
    } else {
        throw new Exception("Failed to cancel order: " . $update_stmt->error);
    }
    $update_stmt->close();

} catch (Exception $e) {
    $conn->rollback();
    error_log("Cancellation error: " . $e->getMessage());
    $_SESSION['message'] = ['type' => 'danger', 'text' => 'An error occurred while cancelling the order. Please try again.'];
}

header("Location: order_details.php?order_id=" . $order_id);
exit();
?>