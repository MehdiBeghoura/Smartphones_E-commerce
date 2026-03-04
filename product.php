<?php
session_start();
require_once 'includes/db.php';
require_once 'includes/cart_functions.php';

// If user is logged in, ensure cart is loaded from database
if (isset($_SESSION['user_id']) && !isset($_SESSION['cart_loaded'])) {
    loadCartFromDatabase($conn);
    $_SESSION['cart_loaded'] = true;
}

if (!isset($_GET['id']) || empty($_GET['id'])) {
    die("Product ID not provided.");
}

$productId = intval($_GET['id']);

$servername = "localhost";
$username = "root";
$password = "";
$dbname = "smartphones_db";

$conn = new mysqli($servername, $username, $password, $dbname);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$sql = "SELECT * FROM smartphones WHERE id = $productId";
$result = $conn->query($sql);

if ($result->num_rows == 0) {
    die("No product found with ID: " . $productId);
}

$product = $result->fetch_assoc();

$conn->close();

include 'includes/header.php';
?>
<div class="container">
    <div class="product-detail">
        <div class="product-image-container">
            <div class="product-image">
                <img src="<?php echo $product['image_url'] ? $product['image_url'] : 'assets/images/placeholder.jpg'; ?>" alt="<?php echo $product['brand'] . " " . $product['model']; ?>">
            </div>
        </div>
        
        <div class="product-info">
            <h1 class="product-title"><?php echo $product['brand'] . " " . $product['model']; ?></h1>
            
            <div class="product-price-container">
                <p class="product-price"><i class="fas fa-tags"></i> $<?php echo number_format($product['price'], 2); ?></p>
                <p class="product-stock"><i class="fas fa-cubes"></i> Available: <?php echo $product['stock']; ?> units</p>
            </div>
            
            <div class="product-description">
                <h3><i class="fas fa-info-circle"></i> Description</h3>
                <p><?php echo $product['description']; ?></p>
            </div>
            
            <div class="product-specs">
                <h3><i class="fas fa-microchip"></i> Specifications</h3>
                <div class="specs-grid">
                    <div class="spec-item">
                        <i class="fas fa-mobile-alt"></i>
                        <span class="spec-label">Display</span>
                        <span class="spec-value"><?php echo $product['display_specs']; ?></span>
                    </div>
                    <div class="spec-item">
                        <i class="fas fa-microchip"></i>
                        <span class="spec-label">Processor</span>
                        <span class="spec-value"><?php echo $product['processor']; ?></span>
                    </div>
                    <div class="spec-item">
                        <i class="fas fa-memory"></i>
                        <span class="spec-label">RAM</span>
                        <span class="spec-value"><?php echo $product['ram']; ?></span>
                    </div>
                    <div class="spec-item">
                        <i class="fas fa-hdd"></i>
                        <span class="spec-label">Storage</span>
                        <span class="spec-value"><?php echo $product['storage']; ?></span>
                    </div>
                    <div class="spec-item">
                        <i class="far fa-calendar-alt"></i>
                        <span class="spec-label">Release Date</span>
                        <span class="spec-value"><?php echo $product['release_date']; ?></span>
                    </div>
                </div>
            </div>
            
            <div class="product-actions">
                <form action="add_to_cart.php" method="get" class="add-to-cart-form">
                    <input type="hidden" name="id" value="<?php echo $product['id']; ?>">
                    <div class="quantity-control">
                        <label for="quantity">Quantity:</label>
                        <div class="quantity-input-group">
                            <button type="button" class="quantity-btn minus-btn"><i class="fas fa-minus"></i></button>
                            <input type="number" name="quantity" id="quantity" value="1" min="1">
                            <button type="button" class="quantity-btn plus-btn"><i class="fas fa-plus"></i></button>
                        </div>
                    </div>
                    <button type="submit" class="add-to-cart-btn"><i class="fas fa-shopping-cart"></i> Add to Cart</button>
                </form>
            </div>
        </div>
    </div>
    
    <a class="back-link" href="index.php"><i class="fas fa-arrow-left"></i> Back to Smartphones List</a>
</div>
<?php include 'includes/footer.php'; ?>