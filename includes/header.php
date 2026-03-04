
<?php
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&family=Raleway:wght@300;400;600;700;800&display=swap">
  <link rel="stylesheet" href="/Smartphones_E-commerce/assets/css/style.css">
  <link rel="stylesheet" href="/Smartphones_E-commerce/assets/css/admin.css">
  <link rel="stylesheet" href="/Smartphones_E-commerce/assets/css/notification.css">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
  
  <title>PhonePortal - Premium Smartphones</title>
</head>
<body>
  <header>
    <div class="container">
      <h1 class="site-logo">PHONEPORTAL</h1>
      <nav>
        <ul>
          <li><a href="/Smartphones_E-commerce/index.php"><i class="fas fa-home"></i> Home</a></li>
          <?php if(isset($_SESSION['user_id'])): ?>
            <li><a href="/Smartphones_E-commerce/cart.php"><i class="fas fa-shopping-cart"></i> Cart</a></li>
            <li><a href="/Smartphones_E-commerce/profile.php"><i class="fas fa-user"></i> My Profile</a></li>
            <?php if($_SESSION['role'] === 'admin'): ?>
              <li><a href="/Smartphones_E-commerce/admin/index.php"><i class="fas fa-cog"></i> Admin</a></li>
            <?php endif; ?>
            <li><a href="/Smartphones_E-commerce/logout.php" class="logout-btn"><i class="fas fa-sign-out-alt"></i> Logout</a></li>
          <?php else: ?>
            <li><a href="/Smartphones_E-commerce/login.php"><i class="fas fa-sign-in-alt"></i> Login</a></li>
            <li><a href="/Smartphones_E-commerce/register.php"><i class="fas fa-user-plus"></i> Register</a></li>
          <?php endif; ?>
        </ul>
      </nav>
    </div>
  </header>
