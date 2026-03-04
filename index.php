<?php 
session_start();
require_once 'includes/db.php'; 
require_once 'includes/cart_functions.php';


if (isset($_SESSION['user_id']) && !isset($_SESSION['cart_loaded'])) {
    loadCartFromDatabase($conn);
    $_SESSION['cart_loaded'] = true;
}

include 'includes/header.php'; 
?>

<section class="hero-section">
    <div class="hero-content">
    <h1>Find Your Perfect Smartphone</h1>
<p>Shop the latest smartphones from top brands—all in one place. Discover unbeatable deals, advanced features, and the ideal phone that fits your lifestyle with PhonePortal.</p>

    </div>
</section>

<?php
if ($_SERVER['REQUEST_METHOD'] === 'GET') {
    if (isset($_GET['keyword'])) {
        $keyword = trim($_GET['keyword']);
        setcookie("last_keyword", $keyword, time() + (86400 * 30), "/");
    }
    if (isset($_GET['brand'])) {
        $brand = trim($_GET['brand']);
        setcookie("last_brand", $brand, time() + (86400 * 30), "/");
    }
    if (isset($_GET['min_price'])) {
        $min_price = trim($_GET['min_price']);
        setcookie("last_min_price", $min_price, time() + (86400 * 30), "/");
    }
    if (isset($_GET['max_price'])) {
        $max_price = trim($_GET['max_price']);
        setcookie("last_max_price", $max_price, time() + (86400 * 30), "/");
    }
}

$keyword = isset($_GET['keyword']) ? trim($_GET['keyword']) : (isset($_COOKIE['last_keyword']) ? $_COOKIE['last_keyword'] : "");
$brand = isset($_GET['brand']) ? trim($_GET['brand']) : (isset($_COOKIE['last_brand']) ? $_COOKIE['last_brand'] : "");
$min_price = isset($_GET['min_price']) ? trim($_GET['min_price']) : (isset($_COOKIE['last_min_price']) ? $_COOKIE['last_min_price'] : "");
$max_price = isset($_GET['max_price']) ? trim($_GET['max_price']) : (isset($_COOKIE['last_max_price']) ? $_COOKIE['last_max_price'] : "");

$conditions = array();

if ($keyword !== "") {
    $escapedKeyword = $conn->real_escape_string($keyword);
    $conditions[] = "(brand LIKE '%$escapedKeyword%' OR model LIKE '%$escapedKeyword%' OR description LIKE '%$escapedKeyword%')";
}

if ($brand !== "") {
    $escapedBrand = $conn->real_escape_string($brand);
    $conditions[] = "brand = '$escapedBrand'";
}

if ($min_price !== "" && is_numeric($min_price)) {
    $conditions[] = "price >= " . floatval($min_price);
}

if ($max_price !== "" && is_numeric($max_price)) {
    $conditions[] = "price <= " . floatval($max_price);
}

$query = "SELECT id, brand, model, description, price, image_url FROM smartphones";
if (count($conditions) > 0) {
    $query .= " WHERE " . implode(" AND ", $conditions);
}
$query .= " ORDER BY id DESC";

$result = $conn->query($query);

// Check if a search was performed
$isSearchPerformed = ($keyword !== "" || $brand !== "" || $min_price !== "" || $max_price !== "");
?>

<div class="container" id="search-results">
    <h1>Smartphones in Our Store</h1>
    
    <div class="search-form-container">
        <div class="search-form-title">
            <i class="fas fa-search"></i> Find Your Perfect Smartphone
        </div>
        <form method="get" action="index.php#search-results" class="search-form">
            <input type="text" name="keyword" placeholder="Search by brand, model or features..." value="<?php echo htmlspecialchars($keyword); ?>">
            <select name="brand">
                <option value="">All Brands</option>
                <option value="Apple" <?php if ($brand == 'Apple') echo 'selected'; ?>>Apple</option>
                <option value="Samsung" <?php if ($brand == 'Samsung') echo 'selected'; ?>>Samsung</option>
                <option value="Google" <?php if ($brand == 'Google') echo 'selected'; ?>>Google</option>
                <option value="Xiaomi" <?php if ($brand == 'Xiaomi') echo 'selected'; ?>>Xiaomi</option>
                <option value="Huawei" <?php if ($brand == 'Huawei') echo 'selected'; ?>>Huawei</option>
                <option value="OnePlus" <?php if ($brand == 'OnePlus') echo 'selected'; ?>>OnePlus</option>
            </select>
            <input type="number" name="min_price" placeholder="Min Price" value="<?php echo htmlspecialchars($min_price); ?>" min="0" step="0.01">
            <input type="number" name="max_price" placeholder="Max Price" value="<?php echo htmlspecialchars($max_price); ?>" min="0" step="0.01">
            <input type="submit" value="Search Phones">
        </form>
    </div>
    
    <?php if ($result && $result->num_rows > 0): ?>
        <div class="products-grid">
        <?php while ($row = $result->fetch_assoc()): ?>
            <div class="item">
                <?php
                $image = !empty($row['image_url']) ? $row['image_url'] : 'assets/images/products/placeholder.jpg';
                ?>
                <img src="<?php echo $image; ?>" alt="Smartphone Image">
                <div class="item-details">
                    <h2><?php echo $row['brand'] . " " . $row['model']; ?></h2>
                    <p><?php echo $row['description']; ?></p>
                    <p class="price"><i class="fas fa-tag"></i> $<?php echo number_format($row['price'], 2); ?></p>
                </div>
                <div class="view-details">
                    <a href="product.php?id=<?php echo $row['id']; ?>"><i class="fas fa-info-circle"></i> View Details</a>
                </div>
            </div>
        <?php endwhile; ?>
        </div>
    <?php else: ?>
        <p>No smartphones found.</p>
    <?php endif; ?>
</div>

<?php

if ($isSearchPerformed):
?>
<script>
    window.onload = function() {
        document.getElementById('search-results').scrollIntoView();
    }
</script>
<?php endif; ?>

<?php include 'includes/footer.php'; $conn->close(); ?>