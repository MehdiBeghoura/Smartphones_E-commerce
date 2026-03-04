<?php
session_start();

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../login.php");
    exit();
}

require_once '../includes/db.php'; 
include '../includes/header.php';  


?>

<div class="container admin-dashboard">
    <h1>Admin Dashboard</h1>
    <p>Welcome, <?php echo htmlspecialchars($_SESSION['username']); ?>!</p>
    <nav>
        <ul>
            <li><a href="/Smartphones_E-commerce/admin/products.php" data-text="Add, edit or delete products">
                <i class="fas fa-cube"></i>
                Manage Products
            </a>
            <li><a href="/Smartphones_E-commerce/admin/orders.php" data-text="View and update order statuses">
                <i class="fas fa-shopping-cart"></i>
                Manage Orders
            </a>
            <li><a href="/Smartphones_E-commerce/admin/users.php" data-text="Manage user accounts and permissions">
                <i class="fas fa-users"></i>
                Manage Users
            </a></li>
        </ul>
    </nav>
</div>

<?php
include '../includes/footer.php';
$conn->close();
?>
