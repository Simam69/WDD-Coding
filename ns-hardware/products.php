<?php
session_start();
require_once 'db.php';

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
  header('Location: login.php');
  exit;
}

// Handle delete
if (isset($_GET['delete'])) {
  $id = intval($_GET['delete']);
  mysqli_query($conn, "DELETE FROM products WHERE id = $id");
  header('Location: products.php');
  exit;
}

// Handle stock update / edit
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update_id'])) {
  $id     = intval($_POST['update_id']);
  $name   = mysqli_real_escape_string($conn, trim($_POST['name'] ?? ''));
  $price  = floatval($_POST['price'] ?? 0);
  $stock  = intval($_POST['stock'] ?? 0);
  $color  = mysqli_real_escape_string($conn, trim($_POST['color'] ?? ''));
  
  $sql = "UPDATE products SET name = '$name', price = $price, stock = $stock, color = '$color' WHERE id = $id";
  mysqli_query($conn, $sql);
  header('Location: products.php');
  exit;
}

$result = mysqli_query($conn, "
  SELECT p.*, s.name AS supplier_name, c.name AS category_name 
  FROM products p 
  LEFT JOIN suppliers s ON p.supplier_id = s.id 
  LEFT JOIN categories c ON p.category_id = c.id 
  ORDER BY c.name, p.name
");
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Manage Products - Hardware Shop</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>
  <div class="container" style="margin-top: 2rem;">
    <h1>🔧 Hardware Products Management</h1>
    <div style="margin-bottom: 2rem;">
      <a href="dashboard.php">← Back to Dashboard</a>
      <a href="add_product.php" style="background-color: #27ae60;">➕ Add New Product</a>
    </div>

    <div style="background: white; border-radius: 15px; overflow: hidden; box-shadow: 0 5px 15px rgba(0,0,0,0.1);">
      <table>
        <tr>
          <th>Product Name</th>
          <th>Category</th>
          <th>Brand</th>
          <th>Color</th>
          <th>Price</th>
          <th>Stock</th>
          <th>Supplier</th>
          <th>Actions</th>
        </tr>
        <?php if ($result && mysqli_num_rows($result) > 0): ?>
          <?php while ($row = mysqli_fetch_assoc($result)): ?>
            <tr>
              <form method="post" style="display: contents;">
                <td>
                  <input type="text" name="name" value="<?php echo htmlspecialchars($row['name']); ?>" style="width: 100%; border: 1px solid #ddd; padding: 0.5rem;">
                </td>
                <td>
                  <span style="background-color: #74b9ff; color: white; padding: 0.3rem 0.6rem; border-radius: 15px; font-size: 0.8rem;">
                    <?php echo htmlspecialchars($row['category_name'] ?? 'Uncategorized'); ?>
                  </span>
                </td>
                <td><?php echo htmlspecialchars($row['brand'] ?? 'N/A'); ?></td>
                <td>
                  <input type="text" name="color" value="<?php echo htmlspecialchars($row['color'] ?? ''); ?>" style="width: 80px; border: 1px solid #ddd; padding: 0.3rem;">
                </td>
                <td>
                  LKR <input type="number" step="0.01" name="price" value="<?php echo $row['price']; ?>" style="width: 80px; border: 1px solid #ddd; padding: 0.3rem;">
                </td>
                <td>
                  <input type="number" name="stock" value="<?php echo (int)$row['stock']; ?>" style="width: 60px; border: 1px solid #ddd; padding: 0.3rem;">
                  <?php if ($row['stock'] < 10): ?>
                    <span style="color: #e74c3c; font-size: 0.8rem;">⚠️ Low</span>
                  <?php endif; ?>
                </td>
                <td><?php echo htmlspecialchars($row['supplier_name'] ?? 'N/A'); ?></td>
                <td>
                  <input type="hidden" name="update_id" value="<?php echo $row['id']; ?>">
                  <button type="submit" style="background-color: #27ae60; padding: 0.4rem 0.8rem; font-size: 0.8rem;">💾 Save</button>
                  <a href="edit_product.php?id=<?php echo $row['id']; ?>" 
                     style="background-color: #74b9ff; padding: 0.4rem 0.8rem; font-size: 0.8rem; margin-left: 0.3rem;">✏️ Edit</a>
                  <a href="products.php?delete=<?php echo $row['id']; ?>" 
                     onclick="return confirm('Delete this product?');" 
                     style="background-color: #e74c3c; padding: 0.4rem 0.8rem; font-size: 0.8rem; margin-left: 0.3rem;">🗑️ Delete</a>
                </td>
              </form>
            </tr>
          <?php endwhile; ?>
        <?php else: ?>
          <tr>
            <td colspan="8" style="text-align: center; padding: 2rem; color: #7f8c8d;">
              No products found. <a href="add_product.php">Add your first hardware product!</a>
            </td>
          </tr>
        <?php endif; ?>
      </table>
    </div>

    <div style="background: white; padding: 2rem; border-radius: 15px; box-shadow: 0 5px 15px rgba(0,0,0,0.1); margin-top: 2rem;">
      <h3 style="color: #2c3e50; margin-bottom: 1rem;">💡 Product Management Tips</h3>
      <ul style="color: #7f8c8d; line-height: 1.8;">
        <li>Use "💾 Save" for quick inline edits of basic fields</li>
        <li>Use "✏️ Edit" for comprehensive product editing with all fields</li>
        <li>Keep stock levels above 10 to avoid low stock warnings</li>
        <li>Update product colors and materials to help customers find the right fit</li>
        <li>Regular price updates help maintain competitive pricing</li>
        <li>Consider seasonal trends when managing hardware inventory</li>
      </ul>
    </div>
  </div>
</body>
</html>


