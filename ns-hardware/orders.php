<?php
session_start();
require_once 'db.php';

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
  header('Location: login.php');
  exit;
}

$ordersSql = "SELECT o.id, o.order_date, o.total_amount, u.name AS customer_name, u.email
              FROM orders o
              JOIN customers c ON o.customer_id = c.id
              JOIN users u ON c.user_id = u.id
              ORDER BY o.order_date DESC";
$orders = mysqli_query($conn, $ordersSql);

// Fetch items per order into an array
$itemsByOrder = [];
$itemsSql = "SELECT oi.order_id, p.name AS product_name, oi.quantity, oi.price
             FROM order_items oi
             JOIN products p ON oi.product_id = p.id
             ORDER BY oi.order_id";
$itemsRes = mysqli_query($conn, $itemsSql);
if ($itemsRes) {
  while ($row = mysqli_fetch_assoc($itemsRes)) {
    $itemsByOrder[$row['order_id']][] = $row;
  }
}
?>
<!DOCTYPE html>
<html>
<head>
  <title>Orders - NS Hardware</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>
  <div class="container">
    <h1>Customer Orders</h1>
    <p><a href="dashboard.php">Back to Dashboard</a></p>

    <?php if ($orders && mysqli_num_rows($orders) > 0): ?>
      <?php while ($o = mysqli_fetch_assoc($orders)): ?>
        <div style="margin-bottom:25px; padding:10px; border:1px solid #ccc; background:#fafafa;">
          <h3>Order #<?php echo $o['id']; ?></h3>
          <p>
            Customer: <strong><?php echo htmlspecialchars($o['customer_name']); ?></strong>
            (<?php echo htmlspecialchars($o['email']); ?>)<br>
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
    <?php else: ?>
      <p>No orders found.</p>
    <?php endif; ?>
  </div>
</body>
</html>


