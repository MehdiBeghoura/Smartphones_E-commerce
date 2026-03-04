<?php
session_start();
require_once '../includes/db.php';

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    $_SESSION['message'] = ['type' => 'danger', 'text' => 'Access denied.'];
    header("Location: ../login.php");
    exit();
}

if (!isset($_GET['action']) || !isset($_GET['order_id']) || !is_numeric($_GET['order_id'])) {
    $_SESSION['message'] = ['type' => 'danger', 'text' => 'Invalid request parameters.'];
    header("Location: orders.php");
    exit();
}

$action = $_GET['action'];
$order_id = (int)$_GET['order_id'];
$message = '';
$message_type = 'danger';

$conn->begin_transaction();

try {
    $stmt_check = $conn->prepare("SELECT status FROM orders WHERE id = ?");
    if (!$stmt_check) throw new Exception("Failed to prepare check statement: " . $conn->error);
    $stmt_check->bind_param("i", $order_id);
    $stmt_check->execute();
    $result_check = $stmt_check->get_result();
    if ($result_check->num_rows === 0) {
        throw new Exception("Order not found.");
    }
    $current_order = $result_check->fetch_assoc();
    $current_status = $current_order['status'];
    $stmt_check->close();

    if ($action === 'confirm') {
        if ($current_status === 'pending') {
            $stmt = $conn->prepare("UPDATE orders SET status = 'completed' WHERE id = ?");
            if (!$stmt) throw new Exception("Failed to prepare confirm statement: " . $conn->error);
            $stmt->bind_param("i", $order_id);
            if ($stmt->execute()) {
                $message = "Order #$order_id has been confirmed and status updated to completed.";
                $message_type = 'success';
            } else {
                throw new Exception("Error confirming order: " . $stmt->error);
            }
            $stmt->close();
        } else {
            $message = "Order #$order_id is not pending and cannot be confirmed. Current status: " . ucfirst($current_status);
            $message_type = 'warning';
        }
    } elseif ($action === 'cancel') {
        if ($current_status === 'pending' || $current_status === 'completed') {
            $stmt = $conn->prepare("UPDATE orders SET status = 'cancelled' WHERE id = ?");
            if (!$stmt) throw new Exception("Failed to prepare cancel statement: " . $conn->error);
            $stmt->bind_param("i", $order_id);
            if ($stmt->execute()) {
                $message = "Order #$order_id has been cancelled.";
                $message_type = 'success';
            } else {
                throw new Exception("Error cancelling order: " . $stmt->error);
            }
            $stmt->close();
        } else {
            $message = "Order #$order_id is already cancelled or in a state that cannot be cancelled by this action. Current status: " . ucfirst($current_status);
            $message_type = 'warning';
        }
    } else {
        $message = "Invalid action specified.";
        $message_type = 'danger';
    }
    
    $conn->commit();

} catch (Exception $e) {
    $conn->rollback();
    $message = "An error occurred: " . $e->getMessage();
    $message_type = 'danger';
    error_log("Admin order action error for order #$order_id: " . $e->getMessage());
}

$_SESSION['message'] = ['type' => $message_type, 'text' => $message];
header("Location: orders.php");
exit();
?>