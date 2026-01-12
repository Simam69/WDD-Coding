<?php
session_start();
require_once 'db.php';

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
  header('Location: login.php');
  exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Admin Dashboard - Hardware Shop</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>
  <div class="container" style="margin-top: 2rem;">
    <div style="text-align: center; margin-bottom: 2rem;">
      <h1>🔧 Hardware Shop Admin Dashboard</h1>
      <p style="color: #74b9ff; font-size: 1.1rem;">Manage your hardware store</p>
    </div>
    
    <div style="background: white; padding: 2rem; border-radius: 15px; box-shadow: 0 5px 15px rgba(0,0,0,0.1); margin-bottom: 2rem;">
      <p style="font-size: 1.1rem; margin-bottom: 1rem;">Welcome back, <strong><?php echo htmlspecialchars($_SESSION['name']); ?></strong>!</p>
      <div style="display: flex; gap: 1rem; flex-wrap: wrap;">
        <a href="index.php" style="background-color: #74b9ff;">🏠 Store Front</a>
        <a href="logout.php" style="background-color: #e74c3c;">🚪 Logout</a>
      </div>
    </div>

    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: 2rem;">
      <div style="background: linear-gradient(135deg, #74b9ff, #0984e3); color: white; padding: 2rem; border-radius: 15px; text-align: center;">
        <h3 style="color: white; margin-bottom: 1rem;">📦 Product Management</h3>
        <p style="margin-bottom: 1.5rem; opacity: 0.9;">Manage your hardware inventory, add new products, update stock levels</p>
        <a href="products.php" style="background-color: rgba(255,255,255,0.2); color: white;">Manage Products</a>
      </div>

      <div style="background: linear-gradient(135deg, #00b894, #00a085); color: white; padding: 2rem; border-radius: 15px; text-align: center;">
        <h3 style="color: white; margin-bottom: 1rem;">🏭 Supplier Management</h3>
        <p style="margin-bottom: 1.5rem; opacity: 0.9;">Manage hardware suppliers and vendor relationships</p>
        <a href="suppliers.php" style="background-color: rgba(255,255,255,0.2); color: white;">Manage Suppliers</a>
      </div>

      <div style="background: linear-gradient(135deg, #fdcb6e, #e17055); color: white; padding: 2rem; border-radius: 15px; text-align: center;">
        <h3 style="color: white; margin-bottom: 1rem;">👥 Customer Management</h3>
        <p style="margin-bottom: 1.5rem; opacity: 0.9;">View and manage customer accounts and information</p>
        <a href="customers.php" style="background-color: rgba(255,255,255,0.2); color: white;">Manage Customers</a>
      </div>

      <div style="background: linear-gradient(135deg, #a29bfe, #6c5ce7); color: white; padding: 2rem; border-radius: 15px; text-align: center;">
        <h3 style="color: white; margin-bottom: 1rem;">📋 Order Management</h3>
        <p style="margin-bottom: 1.5rem; opacity: 0.9;">Track and manage customer orders and sales</p>
        <a href="orders.php" style="background-color: rgba(255,255,255,0.2); color: white;">View Orders</a>
      </div>
    </div>

    <div style="background: white; padding: 2rem; border-radius: 15px; box-shadow: 0 5px 15px rgba(0,0,0,0.1); margin-top: 2rem;">
      <h3 style="color: #2c3e50; margin-bottom: 1rem;">Quick Stats</h3>
      <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 1rem;">
        <?php
        // Get quick stats
        $product_count = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as count FROM products"))['count'];
        $customer_count = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as count FROM customers"))['count'];
        $order_count = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as count FROM orders"))['count'];
        $low_stock = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as count FROM products WHERE stock < 10"))['count'];
        ?>
        
        <div style="background-color: #f8f9fa; padding: 1rem; border-radius: 8px; text-align: center;">
          <div style="font-size: 2rem; color: #74b9ff; margin-bottom: 0.5rem;"><?php echo $product_count; ?></div>
          <div style="color: #2c3e50;">Total Products</div>
        </div>
        
        <div style="background-color: #f8f9fa; padding: 1rem; border-radius: 8px; text-align: center;">
          <div style="font-size: 2rem; color: #00b894; margin-bottom: 0.5rem;"><?php echo $customer_count; ?></div>
          <div style="color: #2c3e50;">Total Customers</div>
        </div>
        
        <div style="background-color: #f8f9fa; padding: 1rem; border-radius: 8px; text-align: center;">
          <div style="font-size: 2rem; color: #fdcb6e; margin-bottom: 0.5rem;"><?php echo $order_count; ?></div>
          <div style="color: #2c3e50;">Total Orders</div>
        </div>
        
        <div style="background-color: #f8f9fa; padding: 1rem; border-radius: 8px; text-align: center;">
          <div style="font-size: 2rem; color: #e74c3c; margin-bottom: 0.5rem;"><?php echo $low_stock; ?></div>
          <div style="color: #2c3e50;">Low Stock Items</div>
        </div>
      </div>
    </div>
  </div>
</body>
</html>


