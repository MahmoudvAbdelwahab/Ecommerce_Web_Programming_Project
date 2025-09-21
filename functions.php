<?php
// Shared helper functions
function db() {
    static $db = null;
    if ($db) return $db;
    $cfg = require __DIR__ . '/config.php';
    $db = new PDO('sqlite:' . $cfg['db_path']);
    $db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    return $db;
}

function currency($v) {
    $cfg = require __DIR__ . '/config.php';
    return $cfg['currency'] . ' ' . number_format($v, 2);
}

function escape($s) {
    return htmlspecialchars($s, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

function find_product_by_slug($slug) {
    $db = db();
    $stmt = $db->prepare('SELECT * FROM products WHERE slug = ? LIMIT 1');
    $stmt->execute([$slug]);
    return $stmt->fetch(PDO::FETCH_ASSOC);
}

function find_product_by_id($id) {
    $db = db();
    $stmt = $db->prepare('SELECT * FROM products WHERE id = ? LIMIT 1');
    $stmt->execute([$id]);
    return $stmt->fetch(PDO::FETCH_ASSOC);
}

function all_products() {
    $db = db();
    $stmt = $db->query('SELECT * FROM products ORDER BY id DESC');
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}
