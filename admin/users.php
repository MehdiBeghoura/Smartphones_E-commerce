<?php
session_start();

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../login.php");
    exit();
}

require_once '../includes/db.php'; 
include '../includes/header.php';  

$message = "";
$message_type = "success"; 


if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['change_role'])) {
    $user_id_to_update = isset($_POST['user_id']) ? intval($_POST['user_id']) : 0;
    $new_role = isset($_POST['new_role']) ? $_POST['new_role'] : '';

    if ($user_id_to_update > 0 && ($new_role === 'admin' || $new_role === 'customer')) {
        if ($user_id_to_update == $_SESSION['user_id'] && $new_role === 'customer') {
            $admin_count_sql = "SELECT COUNT(*) as admin_count FROM users WHERE role = 'admin'";
            $admin_count_result = $conn->query($admin_count_sql);
            $admin_count_row = $admin_count_result->fetch_assoc();
            if ($admin_count_row['admin_count'] <= 1) {
                $message = "Cannot change your own role to 'customer' as you are the only admin.";
                $message_type = "error";
            }
        }

        if (empty($message)) { 
            if ($user_id_to_update == $_SESSION['user_id'] && $new_role === 'customer' && $admin_count_row['admin_count'] <=1) {
            } else {
                $stmt = $conn->prepare("UPDATE users SET role = ? WHERE id = ?");
                if ($stmt) {
                    $stmt->bind_param("si", $new_role, $user_id_to_update);
                    if ($stmt->execute()) {
                        $message = "User role updated successfully.";
                        if ($user_id_to_update == $_SESSION['user_id'] && $new_role === 'customer') {
                            // Optionally, destroy session and redirect to login
                            // session_destroy();
                            // header("Location: ../login.php?message=role_changed");
                            // exit();
                            // For now, just update the session role if they are still logged in.
                            $_SESSION['role'] = 'customer';
                             $message .= " Your role has been changed to customer. You may need to log out and log back in to see all changes.";
                        }
                    } else {
                        $message = "Error updating user role: " . $stmt->error;
                        $message_type = "error";
                    }
                    $stmt->close();
                } else {
                    $message = "Error preparing statement: " . $conn->error;
                    $message_type = "error";
                }
            }
        }
    } else {
        $message = "Invalid user ID or role specified.";
        $message_type = "error";
    }
}


$sql = "SELECT id, username, email, role, created_at FROM users ORDER BY created_at DESC";
$result = $conn->query($sql);
?>

<div class="container">
    <h1>Users</h1>
    
    <?php if ($message != ""): ?>
        <div class="alert <?php echo ($message_type === 'error') ? 'alert-danger' : 'alert-success'; ?>"><?php echo htmlspecialchars($message); ?></div>
    <?php endif; ?>

    <?php if ($result && $result->num_rows > 0): ?>
        <table class="data-table">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Username</th>
                    <th>Email</th>
                    <th>Current Role</th>
                    <th>Registered At</th>
                    <th>Change Role</th>
                    <th>Orders</th>
                </tr>
            </thead>
            <tbody>
            <?php while ($row = $result->fetch_assoc()): ?>
                <tr>
                    <td data-label="ID"><?php echo htmlspecialchars($row['id']); ?></td>
                    <td data-label="Username"><?php echo htmlspecialchars($row['username']); ?></td>
                    <td data-label="Email"><?php echo htmlspecialchars($row['email']); ?></td>
                    <td data-label="Current Role"><?php echo htmlspecialchars(ucfirst($row['role'])); ?></td>
                    <td data-label="Registered At"><?php echo htmlspecialchars($row['created_at']); ?></td>
                    <td data-label="Change Role">
                        <form method="POST" action="users.php" style="display: inline-flex; align-items: center; gap: 5px;">
                            <input type="hidden" name="user_id" value="<?php echo $row['id']; ?>">
                            <select name="new_role" class="form-control" style="padding: 0.375rem 0.75rem; font-size: 0.9rem; height: auto; min-width: 100px;">
                                <option value="customer" <?php echo ($row['role'] === 'customer') ? 'selected' : ''; ?>>Customer</option>
                                <option value="admin" <?php echo ($row['role'] === 'admin') ? 'selected' : ''; ?>>Admin</option>
                            </select>
                            <button type="submit" name="change_role" class="button button-primary" style="padding: 0.375rem 0.75rem; font-size: 0.9rem; margin-top:0;">Update</button>
                        </form>
                    </td>
                    <td data-label="Orders" class="actions">
                        <a href="user_orders.php?user_id=<?php echo $row['id']; ?>">View Orders</a>
                    </td>
                </tr>
            <?php endwhile; ?>
            </tbody>
        </table>
    <?php else: ?>
        <p>No users found.</p>
    <?php endif; ?>
</div>

<?php
include '../includes/footer.php';
$conn->close();
?>
