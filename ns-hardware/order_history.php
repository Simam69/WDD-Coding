<?php
session_start();
require_once 'db.php';

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'customer') {
  header('Location: login.php');
  exit;
}

$userId = intval($_SESSION['user_id']);

// Find customer id for this user
$custRes = mysqli_query($conn, "SELECT id FROM customers WHERE user_id = $userId LIMIT 1");
$cust = $custRes ? mysqli_fetch_assoc($custRes) : null;
if (!$cust) {
  $orders = false;
} else {
  $customerId = (int)$cust['id'];
  $ordersSql = "SELECT * FROM orders WHERE customer_id = $customerId ORDER BY order_date DESC";
  $orders = mysqli_query($conn, $ordersSql);
}

// Fetch order items and products
$itemsByOrder = [];
if ($cust) {
  $itemsSql = "SELECT oi.order_id, p.name AS product_name, oi.quantity, oi.price
               FROM order_items oi
               JOIN products p ON oi.product_id = p.id
               JOIN orders o ON oi.order_id = o.id
               WHERE o.customer_id = $customerId
               ORDER BY oi.order_id";
  $itemsRes = mysqli_query($conn, $itemsSql);
  if ($itemsRes) {
    while ($row = mysqli_fetch_assoc($itemsRes)) {
      $itemsByOrder[$row['order_id']][] = $row;
    }
  }
}
?>
<!DOCTYPE html>
<html>
<head>
  <title>My Orders - NS Hardware</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>
  <div class="container">
    <h1>My Order History</h1>
    <p>
      <a href="index.php">Home</a>
      <a href="cart.php">My Cart</a>
      <a href="logout.php">Logout</a>
    </p>

    <?php if (!$cust): ?>
      <p>No customer profile found.</p>
    <?php elseif (!$orders || mysqli_num_rows($orders) === 0): ?>
      <p>You have not placed any orders yet.</p>
    <?php else: ?>
      <?php while ($o = mysqli_fetch_assoc($orders)): ?>
        <div style="margin-bottom:25px; padding:10px; border:1px solid #ccc; background:#fafafa;">
          <h3>Order #<?php echo $o['id']; ?></h3>
          <p>
            Date: <?php echo htmlspecialchars($o['order_date']); ?><br>
            Total: LKR <?php echo number_format($o['total_amount'], 2); ?>
          </p>
          <table>
            <tr>
              <th>Product</th>
              <th>Quantity</th>
              <th>Price</th>
              <th>Line Total</th>
            </tr>
            <?php if (!empty($itemsByOrder[$o['id']])): ?>
              <?php foreach ($itemsByOrder[$o['id']] as $item): ?>
                <tr>
                  <td><?php echo htmlspecialchars($item['product_name']); ?></td>
                  <td><?php echo (int)$item['quantity']; ?></td>
                  <td>LKR <?php echo number_format($item['price'], 2); ?></td>
                  <td>LKR <?php echo number_format($item['price'] * $item['quantity'], 2); ?></td>
                </tr>
              <?php endforeach; ?>
            <?php else: ?>
              <tr><td colspan="4">No items.</td></tr>
            <?php endif; ?>
          </table>
        </div>
      <?php endwhile; ?>
    <?php endif; ?>
  </div>
</body>
</html>


