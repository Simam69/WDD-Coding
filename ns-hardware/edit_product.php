<?php
session_start();
require_once 'db.php';

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
  header('Location: login.php');
  exit;
}

$message = '';
$product = null;

// Get product ID from URL
$product_id = intval($_GET['id'] ?? 0);

if ($product_id <= 0) {
  header('Location: products.php');
  exit;
}

// Fetch suppliers and categories for dropdowns
$suppliers = [];
$res = mysqli_query($conn, "SELECT id, name FROM suppliers ORDER BY name");
if ($res) {
  while ($row = mysqli_fetch_assoc($res)) {
    $suppliers[] = $row;
  }
}

$categories = [];
$res = mysqli_query($conn, "SELECT id, name FROM categories ORDER BY name");
if ($res) {
  while ($row = mysqli_fetch_assoc($res)) {
    $categories[] = $row;
  }
}

// Fetch product details
$sql = "SELECT p.*, c.name AS category_name, s.name AS supplier_name 
        FROM products p 
        LEFT JOIN categories c ON p.category_id = c.id
        LEFT JOIN suppliers s ON p.supplier_id = s.id 
        WHERE p.id = $product_id";
$res = mysqli_query($conn, $sql);
if ($res && mysqli_num_rows($res) === 1) {
  $product = mysqli_fetch_assoc($res);
} else {
  header('Location: products.php');
  exit;
}

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $name        = mysqli_real_escape_string($conn, trim($_POST['name'] ?? ''));
  $description = mysqli_real_escape_string($conn, trim($_POST['description'] ?? ''));
  $price       = floatval($_POST['price'] ?? 0);
  $stock       = intval($_POST['stock'] ?? 0);
  $supplier_id = intval($_POST['supplier_id'] ?? 0) ?: 'NULL';
  $category_id = intval($_POST['category_id'] ?? 0) ?: 'NULL';
  $color       = mysqli_real_escape_string($conn, trim($_POST['color'] ?? ''));
  $material    = mysqli_real_escape_string($conn, trim($_POST['material'] ?? ''));
  $brand       = mysqli_real_escape_string($conn, trim($_POST['brand'] ?? ''));
  $image_url   = mysqli_real_escape_string($conn, trim($_POST['image_url'] ?? ''));

  if ($name === '' || $price <= 0) {
    $message = 'Product name and valid price are required.';
  } else {
    $sql = "UPDATE products SET 
            name = '$name', 
            description = '$description', 
            price = $price, 
            stock = $stock, 
            supplier_id = $supplier_id, 
            category_id = $category_id, 
            color = '$color', 
            material = '$material', 
            brand = '$brand', 
            image_url = '$image_url'
            WHERE id = $product_id";
    
    if (mysqli_query($conn, $sql)) {
      $message = 'Product updated successfully!';
      // Refresh product data
      $res = mysqli_query($conn, "SELECT p.*, c.name AS category_name, s.name AS supplier_name 
                                  FROM products p 
                                  LEFT JOIN categories c ON p.category_id = c.id
                                  LEFT JOIN suppliers s ON p.supplier_id = s.id 
                                  WHERE p.id = $product_id");
      if ($res && mysqli_num_rows($res) === 1) {
        $product = mysqli_fetch_assoc($res);
      }
    } else {
      $message = 'Error updating product: ' . mysqli_error($conn);
    }
  }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Edit Product - Hardware Shop</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>
  <div class="container" style="margin-top: 2rem; max-width: 800px;">
    <h1>✏️ Edit Product</h1>
    <div style="margin-bottom: 2rem;">
      <a href="products.php">← Back to Products</a>
      <a href="dashboard.php">🏠 Dashboard</a>
    </div>

    <?php if ($message): ?>
      <div style="background-color: <?php echo strpos($message, 'successfully') !== false ? '#d5f4e6' : '#fadbd8'; ?>; 
                  color: <?php echo strpos($message, 'successfully') !== false ? '#27ae60' : '#e74c3c'; ?>; 
                  padding: 1rem; border-radius: 8px; margin-bottom: 2rem; text-align: center;">
        <?php echo htmlspecialchars($message); ?>
      </div>
    <?php endif; ?>

    <form method="post" style="background: white; padding: 2rem; border-radius: 15px; box-shadow: 0 5px 15px rgba(0,0,0,0.1);">
      <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 2rem;">
        <div>
          <h3 style="color: #2c3e50; margin-bottom: 1rem;">Basic Information</h3>
          
          <div style="margin-bottom: 1rem;">
            <label style="display: block; margin-bottom: 0.5rem; color: #2c3e50; font-weight: bold;">Product Name *</label>
            <input type="text" name="name" required style="width: 100%;" value="<?php echo htmlspecialchars($product['name']); ?>">
          </div>

          <div style="margin-bottom: 1rem;">
            <label style="display: block; margin-bottom: 0.5rem; color: #2c3e50; font-weight: bold;">Category</label>
            <select name="category_id" style="width: 100%;">
              <option value="">-- Select Category --</option>
              <?php foreach ($categories as $cat): ?>
                <option value="<?php echo $cat['id']; ?>" <?php echo ($product['category_id'] == $cat['id']) ? 'selected' : ''; ?>>
                  <?php echo htmlspecialchars($cat['name']); ?>
                </option>
              <?php endforeach; ?>
            </select>
          </div>

          <div style="margin-bottom: 1rem;">
            <label style="display: block; margin-bottom: 0.5rem; color: #2c3e50; font-weight: bold;">Brand</label>
            <input type="text" name="brand" style="width: 100%;" value="<?php echo htmlspecialchars($product['brand'] ?? ''); ?>">
          </div>

          <div style="margin-bottom: 1rem;">
            <label style="display: block; margin-bottom: 0.5rem; color: #2c3e50; font-weight: bold;">Description</label>
            <textarea name="description" rows="4" style="width: 100%;"><?php echo htmlspecialchars($product['description'] ?? ''); ?></textarea>
          </div>
        </div>

        <div>
          <h3 style="color: #2c3e50; margin-bottom: 1rem;">Product Details</h3>
          
          <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1rem; margin-bottom: 1rem;">
            <div>
              <label style="display: block; margin-bottom: 0.5rem; color: #2c3e50; font-weight: bold;">Color</label>
              <input type="text" name="color" style="width: 100%;" value="<?php echo htmlspecialchars($product['color'] ?? ''); ?>">
            </div>
            <div>
              <label style="display: block; margin-bottom: 0.5rem; color: #2c3e50; font-weight: bold;">Material</label>
              <input type="text" name="material" style="width: 100%;" value="<?php echo htmlspecialchars($product['material'] ?? ''); ?>">
            </div>
          </div>

          <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1rem; margin-bottom: 1rem;">
            <div>
              <label style="display: block; margin-bottom: 0.5rem; color: #2c3e50; font-weight: bold;">Price (LKR) *</label>
              <input type="number" step="0.01" name="price" required style="width: 100%;" value="<?php echo $product['price']; ?>">
            </div>
            <div>
              <label style="display: block; margin-bottom: 0.5rem; color: #2c3e50; font-weight: bold;">Stock Quantity *</label>
              <input type="number" name="stock" required style="width: 100%;" value="<?php echo $product['stock']; ?>">
            </div>
          </div>

          <div style="margin-bottom: 1rem;">
            <label style="display: block; margin-bottom: 0.5rem; color: #2c3e50; font-weight: bold;">Supplier</label>
            <select name="supplier_id" style="width: 100%;">
              <option value="">-- Select Supplier --</option>
              <?php foreach ($suppliers as $s): ?>
                <option value="<?php echo $s['id']; ?>" <?php echo ($product['supplier_id'] == $s['id']) ? 'selected' : ''; ?>>
                  <?php echo htmlspecialchars($s['name']); ?>
                </option>
              <?php endforeach; ?>
            </select>
          </div>

          <div style="margin-bottom: 1rem;">
            <label style="display: block; margin-bottom: 0.5rem; color: #2c3e50; font-weight: bold;">Image URL</label>
            <input type="url" name="image_url" style="width: 100%;" value="<?php echo htmlspecialchars($product['image_url'] ?? ''); ?>">
            <small style="color: #7f8c8d;">Optional: Link to product image</small>
          </div>
        </div>
      </div>

      <div style="text-align: center; margin-top: 2rem; padding-top: 2rem; border-top: 1px solid #ecf0f1;">
        <button type="submit" style="background-color: #74b9ff; padding: 1rem 2rem; font-size: 1.1rem; border-radius: 25px; margin-right: 1rem;">
          💾 Update Product
        </button>
        <a href="products.php" style="background-color: #95a5a6; padding: 1rem 2rem; font-size: 1.1rem; border-radius: 25px;">
          ❌ Cancel
        </a>
      </div>
    </form>

    <div style="background: white; padding: 2rem; border-radius: 15px; box-shadow: 0 5px 15px rgba(0,0,0,0.1); margin-top: 2rem;">
      <h3 style="color: #2c3e50; margin-bottom: 1rem;">📊 Current Product Info</h3>
      <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1rem; font-size: 0.9rem; color: #7f8c8d;">
        <div><strong>ID:</strong> <?php echo $product['id']; ?></div>
        <div><strong>Category:</strong> <?php echo htmlspecialchars($product['category_name'] ?? 'None'); ?></div>
        <div><strong>Supplier:</strong> <?php echo htmlspecialchars($product['supplier_name'] ?? 'None'); ?></div>
        <div><strong>Current Stock:</strong> <?php echo $product['stock']; ?> units</div>
      </div>
    </div>
  </div>
</body>
</html>