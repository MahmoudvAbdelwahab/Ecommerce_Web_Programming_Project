<?php
session_start();
require 'functions.php';
$products = all_products();
?>
<!doctype html>
<html>
<head>
  <meta charset="utf-8">
  <title><?php echo escape(require 'config.php')['site_name']; ?></title>
  <link rel="stylesheet" href="assets/style.css">
</head>
<body>
  <header><h1><?php echo escape(require 'config.php')['site_name']; ?></h1>
  <nav><a href="index.php">Home</a> | <a href="cart.php">Cart (<?php echo isset($_SESSION['cart'])?array_sum($_SESSION['cart']):0; ?>)</a> | <a href="admin.php">Admin</a></nav>
  </header>
  <main>
    <h2>Products</h2>
    <div class="grid">
    <?php foreach ($products as $p): ?>
      <div class="card">
        <h3><?php echo escape($p['name']); ?></h3>
        <p><?php echo escape($p['description']); ?></p>
        <p><strong><?php echo currency($p['price']); ?></strong></p>
        <p><a href="product.php?slug=<?php echo urlencode($p['slug']); ?>">View</a></p>
      </div>
    <?php endforeach; ?>
    </div>
  </main>
</body>
</html>
