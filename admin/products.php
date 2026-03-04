<?php
session_start();

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../login.php");
    exit();
}

require_once '../includes/db.php'; 
include '../includes/header.php';  

$message = "";


if (isset($_GET['message'])) {
    $message = $_GET['message'];
}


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
        
        $stmt = $conn->prepare("INSERT INTO smartphones (brand, model, description, price, stock, display_specs, processor, ram, storage, release_date, image_url) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
        $stmt->bind_param("sssdiisssss", $brand, $model, $description, $price, $stock, $display_specs, $processor, $ram, $storage, $release_date, $image_url);
        if ($stmt->execute()) {
            $message = "Product added successfully.";
        } else {
            $message = "Error adding product: " . $stmt->error;
        }
        $stmt->close();
    }
}
?>

<div class="container">
    <h1>Manage Products</h1>
    
    <?php if ($message != ""): ?>
        <p style="color: green;"><?php echo htmlspecialchars($message); ?></p>
    <?php endif; ?>

    
    <h2>Add New Product</h2>
    <form method="post" action="products.php" class="admin-form" enctype="multipart/form-data">
        <div class="form-group">
            <label for="brand">Brand: *</label>
            <input type="text" id="brand" name="brand" required>
        </div>
        
        <div class="form-group">
            <label for="model">Model: *</label>
            <input type="text" id="model" name="model" required>
        </div>
        
        <div class="form-group">
            <label for="description">Description:</label>
            <textarea id="description" name="description"></textarea>
        </div>
        
        <div class="form-group">
            <label for="price">Price: *</label>
            <input type="number" step="0.01" id="price" name="price" required>
        </div>
        
        <div class="form-group">
            <label for="stock">Stock:</label>
            <input type="number" id="stock" name="stock">
        </div>
        
        <div class="form-group">
            <label for="display_specs">Display Specs:</label>
            <input type="text" id="display_specs" name="display_specs">
        </div>
        
        <div class="form-group">
            <label for="processor">Processor:</label>
            <input type="text" id="processor" name="processor">
        </div>
        
        <div class="form-group">
            <label for="ram">RAM:</label>
            <input type="text" id="ram" name="ram">
        </div>
        
        <div class="form-group">
            <label for="storage">Storage:</label>
            <input type="text" id="storage" name="storage">
        </div>
        
        <div class="form-group">
            <label for="release_date">Release Date (YYYY-MM-DD):</label>
            <input type="date" id="release_date" name="release_date">
        </div>
        
        <div class="form-group">
            <label for="product_image">Product Image:</label>
            <input type="file" id="product_image" name="product_image" accept="image/*">
            <p style="margin-top: 8px; font-size: 0.8rem; color: #666;">Allowed formats: JPG, JPEG, PNG, GIF, WEBP</p>
            <input type="hidden" id="image_url" name="image_url">
        </div>
        
        <input type="submit" value="Add Product">
    </form>

    <hr>

    
    <h2>Existing Products</h2>
    <?php
    $sql = "SELECT id, brand, model, price, stock FROM smartphones ORDER BY id DESC";
    $result = $conn->query($sql);
    if ($result && $result->num_rows > 0):
    ?>
        <table class="admin-table">
            <tr>
                <th>ID</th>
                <th>Brand</th>
                <th>Model</th>
                <th>Price</th>
                <th>Stock</th>
                <th>Actions</th>
            </tr>
            <?php while ($row = $result->fetch_assoc()): ?>
            <tr>
                <td><?php echo htmlspecialchars($row['id']); ?></td>
                <td><?php echo htmlspecialchars($row['brand']); ?></td>
                <td><?php echo htmlspecialchars($row['model']); ?></td>
                <td>$<?php echo number_format($row['price'], 2); ?></td>
                <td><?php echo htmlspecialchars($row['stock']); ?></td>
                <td>
                   
                    <a href="edit_product.php?id=<?php echo $row['id']; ?>">Edit</a> | 
                    <a href="delete_product.php?id=<?php echo $row['id']; ?>" onclick="return confirm('Are you sure?');">Delete</a>
                </td>
            </tr>
            <?php endwhile; ?>
        </table>
    <?php else: ?>
        <p>No products found.</p>
    <?php endif; ?>
</div>

<?php
include '../includes/footer.php';
$conn->close();
?>
