<?php
session_start();
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../login.php");
    exit();
}

require_once '../includes/db.php';

if (!isset($_GET['id']) || empty($_GET['id'])) {
    header("Location: products.php");
    exit();
}

$product_id = intval($_GET['id']);

$stmt = $conn->prepare("DELETE FROM smartphones WHERE id = ?");
$stmt->bind_param("i", $product_id);

if ($stmt->execute()) {
    $message = "Product deleted successfully.";
} else {
    $message = "Error deleting product: " . $stmt->error;
}

$stmt->close();
$conn->close();

header("Location: products.php?message=" . urlencode($message));
exit();
?>