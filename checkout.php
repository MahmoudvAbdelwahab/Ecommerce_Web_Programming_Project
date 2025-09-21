<?php
session_start();
require 'functions.php';
$cart = $_SESSION['cart'] ?? [];
$items = []; $total = 0;
foreach ($cart as $id => $q) {
    $p = find_product_by_id($id);
    if ($p) {
        $p['qty'] = $q;
        $p['subtotal'] = $p['price'] * $q;
        $items[] = $p;
        $total += $p['subtotal'];
    }
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Demo checkout: store order to a file (no payment integration)
    $order = ['items'=>$items, 'total'=>$total, 'name'=>$_POST['name'] ?? '', 'email'=>$_POST['email'] ?? '', 'created'=>time()];
    @mkdir(__DIR__ . '/orders', 0755, true);
    file_put_contents(__DIR__ . '/orders/' . time() . '.json', json_encode($order));
    $_SESSION['cart'] = [];
    $message = 'Thank you! Your order has been placed (demo).';
}
?>
<!doctype html><html><head><meta charset="utf-8"><title>Checkout</title><link rel="stylesheet" href="assets/style.css"></head><body>
<header><a href="index.php">Home</a></header>
<main>
  <h1>Checkout</h1>
  <?php if (empty($items) && empty($message)): ?>
    <p>Your cart is empty.</p>
  <?php elseif (!empty($message)): ?>
    <p><?php echo escape($message); ?></p>
    <p><a href="index.php">Continue shopping</a></p>
  <?php else: ?>
    <h2>Order summary</h2>
    <ul>
    <?php foreach ($items as $it): ?>
      <li><?php echo escape($it['name']); ?> x <?php echo $it['qty']; ?> = <?php echo currency($it['subtotal']); ?></li>
    <?php endforeach; ?>
    </ul>
    <p><strong>Total: <?php echo currency($total); ?></strong></p>
    <form method="post">
      <label>Name: <input name="name" required></label><br>
      <label>Email: <input name="email" type="email" required></label><br>
      <button type="submit">Place order (demo)</button>
    </form>
  <?php endif; ?>
</main>
</body></html>
