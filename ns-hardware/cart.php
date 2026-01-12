<?php
session_start();
require_once 'db.php';

$isLoggedIn = isset($_SESSION['user_id']);
$userRole   = $isLoggedIn ? $_SESSION['role'] : null;

if (!isset($_SESSION['cart'])) {
  $_SESSION['cart'] = [];
}

$cart = $_SESSION['cart'];
$items = [];
$total = 0;

if (!empty($cart)) {
  $ids = array_keys($cart);
  $ids = array_map('intval', $ids);
  $idList = implode(',', $ids);
  $sql = "SELECT * FROM products WHERE id IN ($idList)";
  $res = mysqli_query($conn, $sql);
  if ($res) {
    while ($row = mysqli_fetch_assoc($res)) {
      $pid = $row['id'];
      $qty = $cart[$pid];
      $lineTotal = $row['price'] * $qty;
      $total += $lineTotal;
      $row['cart_qty'] = $qty;
      $row['line_total'] = $lineTotal;
      $items[] = $row;
    }
  }
}
?>
<!DOCTYPE html>
<html>
<head>
  <title>My Cart - NS Hardware</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>
  <div class="container">
    <h1>My Cart</h1>
    <p>
      <a href="index.php">Continue Shopping</a>
      <?php if ($isLoggedIn): ?>
        <a href="logout.php">Logout</a>
      <?php else: ?>
        <a href="login.php">Login / Register</a>
      <?php endif; ?>
    </p>

    <?php if (empty($items)): ?>
      <p>Your cart is empty.</p>
    <?php else: ?>
      <table>
        <tr>
          <th>Product</th>
          <th>Price</th>
          <th>Quantity</th>
          <th>Line Total</th>
        </tr>
        <?php foreach ($items as $item): ?>
          <tr>
            <td><?php echo htmlspecialchars($item['name']); ?></td>
            <td>LKR <?php echo number_format($item['price'], 2); ?></td>
            <td><?php echo (int)$item['cart_qty']; ?></td>
            <td>LKR <?php echo number_format($item['line_total'], 2); ?></td>
          </tr>
        <?php endforeach; ?>
        <tr>
          <td colspan="3" style="text-align:right;"><strong>Total:</strong></td>
          <td><strong>LKR <?php echo number_format($total, 2); ?></strong></td>
        </tr>
      </table>

      <?php if ($isLoggedIn && $userRole === 'customer'): ?>
        <form method="post" action="checkout.php">
          <p><button type="submit">Checkout</button></p>
        </form>
      <?php else: ?>
        <p>You must be logged in as a customer to checkout.</p>
      <?php endif; ?>
    <?php endif; ?>
  </div>
</body>
</html>


