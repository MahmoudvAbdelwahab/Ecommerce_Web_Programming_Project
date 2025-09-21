<?php
session_start();
require 'functions.php';
$slug = $_GET['slug'] ?? '';
$product = find_product_by_slug($slug);
if (!$product) {
    http_response_code(404);
    echo 'Product not found';
    exit;
}
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $qty = max(1, (int)($_POST['qty'] ?? 1));
    $_SESSION['cart'][$product['id']] = ($_SESSION['cart'][$product['id']] ?? 0) + $qty;
    header('Location: cart.php');
    exit;
}
?>
<!doctype html>
<html>
<head><meta charset="utf-8"><title><?php echo escape($product['name']); ?></title>
<link rel="stylesheet" href="assets/style.css"></head>
<body>
<header><a href="index.php">Home</a> | <a href="cart.php">Cart</a></header>
<main>
  <h1><?php echo escape($product['name']); ?></h1>
  <p><?php echo escape($product['description']); ?></p>
  <p><strong><?php echo currency($product['price']); ?></strong></p>
  <form method="post">
    <label>Quantity: <input type="number" name="qty" value="1" min="1"></label>
    <button type="submit">Add to cart</button>
  </form>
</main>
</body>
</html>
