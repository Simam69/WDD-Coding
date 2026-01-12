<?php
session_start();
require_once 'db.php';

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'customer') {
  header('Location: login.php');
  exit;
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
  header('Location: cart.php');
  exit;
}

if (empty($_SESSION['cart'])) {
  header('Location: cart.php');
  exit;
}

$userId = intval($_SESSION['user_id']);

// Find customer for this user
$custRes = mysqli_query($conn, "SELECT id FROM customers WHERE user_id = $userId LIMIT 1");
$cust = $custRes ? mysqli_fetch_assoc($custRes) : null;
if (!$cust) {
  header('Location: cart.php');
  exit;
}

$customerId = (int)$cust['id'];
$cart = $_SESSION['cart'];

// Load products
$ids = array_keys($cart);
$ids = array_map('intval', $ids);
$idList = implode(',', $ids);
$prodSql = "SELECT * FROM products WHERE id IN ($idList)";
$res = mysqli_query($conn, $prodSql);

if (!$res || mysqli_num_rows($res) === 0) {
  header('Location: cart.php');
  exit;
}

// Calculate total and validate stock
$products = [];
$total = 0;
while ($row = mysqli_fetch_assoc($res)) {
  $pid = $row['id'];
  $qty = $cart[$pid];
  if ($qty > $row['stock']) {
    die('Not enough stock for product: ' . htmlspecialchars($row['name']));
  }
  $lineTotal = $row['price'] * $qty;
  $total += $lineTotal;
  $row['cart_qty'] = $qty;
  $products[] = $row;
}

// Create order
mysqli_begin_transaction($conn);

try {
  $sql = "INSERT INTO orders (customer_id, total_amount) VALUES ($customerId, $total)";
  mysqli_query($conn, $sql);
  $orderId = mysqli_insert_id($conn);

  foreach ($products as $p) {
    $pid = $p['id'];
    $qty = $p['cart_qty'];
    $price = $p['price'];
    mysqli_query(
      $conn,
      "INSERT INTO order_items (order_id, product_id, quantity, price)
       VALUES ($orderId, $pid, $qty, $price)"
    );
    mysqli_query(
      $conn,
      "UPDATE products SET stock = stock - $qty WHERE id = $pid"
    );
  }

  mysqli_commit($conn);
  $_SESSION['cart'] = [];
} catch (Exception $e) {
  mysqli_rollback($conn);
  die('Error creating order.');
}
?>
<!DOCTYPE html>
<html>
<head>
  <title>Order Placed - NS Hardware</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>
  <div class="container">
    <h1>Thank you for your order!</h1>
    <p>Your order #<?php echo $orderId; ?> has been placed successfully.</p>
    <p>
      <a href="order_history.php">View My Orders</a>
      <a href="index.php">Back to Home</a>
    </p>
  </div>
</body>
</html>


