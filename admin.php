<?php
session_start();
require 'functions.php';
$cfg = require 'config.php';
$error = '';
if (isset($_POST['login'])) {
    if ($_POST['password'] === $cfg['admin_password']) {
        $_SESSION['admin'] = true;
    } else {
        $error = 'Invalid password';
    }
}
if (isset($_POST['add']) && $_SESSION['admin']) {
    $db = db();
    $stmt = $db->prepare('INSERT INTO products (name,slug,description,price,stock,image) VALUES (?,?,?,?,?,?)');
    $stmt->execute([$_POST['name'], $_POST['slug'], $_POST['description'], (float)$_POST['price'], (int)$_POST['stock'], '']);
    header('Location: admin.php');
    exit;
}
if (isset($_GET['del']) && $_SESSION['admin']) {
    $db = db();
    $stmt = $db->prepare('DELETE FROM products WHERE id = ?');
    $stmt->execute([(int)$_GET['del']]);
    header('Location: admin.php');
    exit;
}
?>
<!doctype html><html><head><meta charset="utf-8"><title>Admin</title><link rel="stylesheet" href="assets/style.css"></head><body>
<header><a href="index.php">Home</a></header>
<main>
  <h1>Admin</h1>
  <?php if (empty($_SESSION['admin'])): ?>
    <form method="post">
      <label>Password: <input name="password" type="password"></label>
      <button name="login">Login</button>
    </form>
    <p style="color:red"><?php echo escape($error); ?></p>
  <?php else: ?>
    <h2>Add product</h2>
    <form method="post">
      <label>Name: <input name="name" required></label><br>
      <label>Slug: <input name="slug" required></label><br>
      <label>Price: <input name="price" required></label><br>
      <label>Stock: <input name="stock" required></label><br>
      <label>Description: <textarea name="description"></textarea></label><br>
      <button name="add">Add</button>
    </form>
    <h2>Products</h2>
    <ul>
    <?php foreach (all_products() as $p): ?>
      <li><?php echo escape($p['name']); ?> - <a href="?del=<?php echo $p['id']; ?>">Delete</a></li>
    <?php endforeach; ?>
    </ul>
  <?php endif; ?>
</main>
</body></html>
