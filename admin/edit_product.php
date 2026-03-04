<?php
session_start();
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../login.php");
    exit();
}

require_once '../includes/db.php';
include '../includes/header.php';

$message = "";
$product = null;

if (!isset($_GET['id']) || empty($_GET['id'])) {
    echo "<div class='container'><p>Product ID not provided.</p></div>";
    include '../includes/footer.php';
    exit();
}

$product_id = intval($_GET['id']);

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $brand         = trim($_POST['brand']);
    $model         = trim($_POST['model']);
    $description   = trim($_POST['description']);
    $price         = floatval($_POST['price']);
    $stock         = intval($_POST['stock']);
    $display_specs = trim($_POST['display_specs']);
    $processor     = trim($_POST['processor']);
    $ram           = trim($_POST['ram']);
    $storage       = trim($_POST['storage']);
    $release_date  = trim($_POST['release_date']);
    $image_url     = trim($_POST['image_url']);

    if(isset($_FILES['product_image']) && $_FILES['product_image']['error'] == 0) {
        $allowed = ['jpg', 'jpeg', 'png', 'gif', 'webp'];
        $filename = $_FILES['product_image']['name'];
        $ext = strtolower(pathinfo($filename, PATHINFO_EXTENSION));
        
        
        if(in_array($ext, $allowed)) {
            
            $target_dir = "../assets/images/";
            if(!file_exists($target_dir)) {
                mkdir($target_dir, 0777, true);
            }
            
            
            $new_filename = uniqid() . '.' . $ext;
            $target_file = $target_dir . $new_filename;
            
           
            if(move_uploaded_file($_FILES['product_image']['tmp_name'], $target_file)) {
                $image_url = "assets/images/" . $new_filename;
            } else {
                $message = "Error uploading file.";
            }
        } else {
            $message = "Invalid file type. Only JPG, JPEG, PNG, GIF, and WEBP files are allowed.";
        }
    }

    if ($brand == "" || $model == "" || $price <= 0) {
        $message = "Please fill in the required fields (brand, model, price).";
    } else {
        $stmt = $conn->prepare("UPDATE smartphones SET brand = ?, model = ?, description = ?, price = ?, stock = ?, display_specs = ?, processor = ?, ram = ?, storage = ?, release_date = ?, image_url = ? WHERE id = ?");
        $stmt->bind_param("sssdiisssssi", $brand, $model, $description, $price, $stock, $display_specs, $processor, $ram, $storage, $release_date, $image_url, $product_id);
        if ($stmt->execute()) {
            $message = "Product updated successfully.";
        } else {
            $message = "Error updating product: " . $stmt->error;
        }
        $stmt->close();
    }
}

$stmt = $conn->prepare("SELECT brand, model, description, price, stock, display_specs, processor, ram, storage, release_date, image_url FROM smartphones WHERE id = ?");
$stmt->bind_param("i", $product_id);
$stmt->execute();
$result = $stmt->get_result();
if ($result->num_rows > 0) {
    $product = $result->fetch_assoc();
} else {
    echo "<div class='container'><p>Product not found.</p></div>";
    include '../includes/footer.php';
    exit();
}
$stmt->close();
?>

<div class="container">
    <h1>Edit Product</h1>
    <?php if ($message != ""): ?>
        <p style="color: green;"><?php echo htmlspecialchars($message); ?></p>
    <?php endif; ?>
    
    <form method="post" action="edit_product.php?id=<?php echo $product_id; ?>" class="admin-form" enctype="multipart/form-data">
        <div class="form-group">
            <label for="brand">Brand: *</label>
            <input type="text" id="brand" name="brand" value="<?php echo htmlspecialchars($product['brand']); ?>" required>
        </div>
        
        <div class="form-group">
            <label for="model">Model: *</label>
            <input type="text" id="model" name="model" value="<?php echo htmlspecialchars($product['model']); ?>" required>
        </div>
        
        <div class="form-group">
            <label for="description">Description:</label>
            <textarea id="description" name="description"><?php echo htmlspecialchars($product['description']); ?></textarea>
        </div>
        
        <div class="form-group">
            <label for="price">Price: *</label>
            <input type="number" step="0.01" id="price" name="price" value="<?php echo htmlspecialchars($product['price']); ?>" required>
        </div>
        
        <div class="form-group">
            <label for="stock">Stock:</label>
            <input type="number" id="stock" name="stock" value="<?php echo htmlspecialchars($product['stock']); ?>">
        </div>
        
        <div class="form-group">
            <label for="display_specs">Display Specs:</label>
            <input type="text" id="display_specs" name="display_specs" value="<?php echo htmlspecialchars($product['display_specs']); ?>">
        </div>
        
        <div class="form-group">
            <label for="processor">Processor:</label>
            <input type="text" id="processor" name="processor" value="<?php echo htmlspecialchars($product['processor']); ?>">
        </div>
        
        <div class="form-group">
            <label for="ram">RAM:</label>
            <input type="text" id="ram" name="ram" value="<?php echo htmlspecialchars($product['ram']); ?>">
        </div>
        
        <div class="form-group">
            <label for="storage">Storage:</label>
            <input type="text" id="storage" name="storage" value="<?php echo htmlspecialchars($product['storage']); ?>">
        </div>
        
        <div class="form-group">
            <label for="release_date">Release Date (YYYY-MM-DD):</label>
            <input type="date" id="release_date" name="release_date" value="<?php echo htmlspecialchars($product['release_date']); ?>">
        </div>
        
        <div class="form-group">
            <label for="product_image">Product Image:</label>
            <div style="display: flex; flex-direction: column; gap: 10px;">
                <?php if (!empty($product['image_url'])): ?>
                <div>
                    <p>Current image:</p>
                    <img src="../<?php echo htmlspecialchars($product['image_url']); ?>" alt="Current product image" class="image-preview">
                </div>
                <?php endif; ?>
                <input type="file" id="product_image" name="product_image" accept="image/*">
                <p style="margin-top: 0; font-size: 0.8rem; color: #666;">Upload a new image to replace the current one (optional)</p>
            </div>
            <input type="hidden" name="image_url" value="<?php echo htmlspecialchars($product['image_url']); ?>">
        </div>
        
        <input type="submit" value="Update Product">
    </form>
    
    <br>
    <a class="back-link" href="products.php">← Back to Products Management</a>
</div>

<?php
include '../includes/footer.php';
$conn->close();
?>