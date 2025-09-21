<?php
include 'config.php';
$id = intval($_GET['id']);
if (!isset($_SESSION['cart'])) $_SESSION['cart'] = [];
if (!isset($_SESSION['cart'][$id])) $_SESSION['cart'][$id] = 1;
else $_SESSION['cart'][$id]++;
header('Location: cart.php');
?>
