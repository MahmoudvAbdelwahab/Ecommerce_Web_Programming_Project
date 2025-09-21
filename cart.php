<?php
session_start();
require 'functions.php';
$cart = $_SESSION['cart'] ?? [];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // update quantities or remove
    foreach ($_POST['qty'] as $id => $q) {
        $id = (int)$id; $q = (int)$q;
        if ($q <= 0) { unset($_SESSION['cart'][$id]); }
        else { $_SESSION['cart'][$id] = $q; }
    }
    header('Location: cart.php');
    exit;
}
$items = [];
$total = 0;
foreach ($cart as $id => $q) {
    $p = find_product_by_id($id);
    if ($p) {
        $p['qty'] = $q;
        $p['subtotal'] = $p['price'] * $q;
        $items[] = $p;
        $total += $p['subtotal'];
    }
}
?>
<!doctype html>
<html><head><meta charset="utf-8"><title>Cart</title><link rel="stylesheet" href="assets/style.css"></head><body>
<header><a href="index.php">Home</a></header>
<main>
  <h1>Your Cart</h1>
  <?php if (empty($items)): ?>
    <p>Your cart is empty.</p>
  <?php else: ?>
    <form method="post">
    <table>
      <tr><th>Product</th><th>Price</th><th>Qty</th><th>Subtotal</th></tr>
      <?php foreach ($items as $it): ?>
        <tr>
          <td><?php echo escape($it['name']); ?></td>
          <td><?php echo currency($it['price']); ?></td>
          <td><input type="number" name="qty[<?php echo $it['id']; ?>]" value="<?php echo $it['qty']; ?>" min="0"></td>
          <td><?php echo currency($it['subtotal']); ?></td>
        </tr>
      <?php endforeach; ?>
    </table>
    <p><strong>Total: <?php echo currency($total); ?></strong></p>
    <p><button type="submit">Update cart</button> <a href="checkout.php">Proceed to checkout</a></p>
    </form>
  <?php endif; ?>
</main>
</body></html>
