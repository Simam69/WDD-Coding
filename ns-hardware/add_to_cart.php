<?php
session_start();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
  header('Location: index.php');
  exit;
}

$productId = intval($_POST['product_id'] ?? 0);
$quantity  = intval($_POST['quantity'] ?? 1);

if ($productId <= 0 || $quantity <= 0) {
  header('Location: index.php');
  exit;
}

if (!isset($_SESSION['cart'])) {
  $_SESSION['cart'] = [];
}

if (!isset($_SESSION['cart'][$productId])) {
  $_SESSION['cart'][$productId] = 0;
}

$_SESSION['cart'][$productId] += $quantity;

header('Location: cart.php');
exit;


