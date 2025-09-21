<?php
// Initialize SQLite DB and seed sample products.
$cfg = require __DIR__ . '/config.php';
$dbpath = $cfg['db_path'];
@mkdir(dirname($dbpath), 0755, true);

if (file_exists($dbpath)) {
    echo "Database already exists at: $dbpath\n";
    exit;
}

$db = new PDO('sqlite:' . $dbpath);
$db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

$db->exec("CREATE TABLE products (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    name TEXT NOT NULL,
    slug TEXT NOT NULL UNIQUE,
    description TEXT,
    price REAL NOT NULL,
    stock INTEGER NOT NULL DEFAULT 0,
    image TEXT DEFAULT ''
);");

$products = [
    ['T-Shirt Classic', 't-shirt-classic', 'Comfortable cotton t-shirt, unisex.', 19.99, 120, ''],
    ['Wireless Mouse', 'wireless-mouse', 'Ergonomic wireless mouse with USB receiver.', 29.50, 45, ''],
    ['Mechanical Keyboard', 'mechanical-keyboard', 'Compact mechanical keyboard, blue switches.', 79.00, 15, ''],
    ['USB-C Charger', 'usb-c-charger', 'Fast 65W USB-C charger.', 34.90, 60, ''],
];

$stmt = $db->prepare('INSERT INTO products (name,slug,description,price,stock,image) VALUES (?,?,?,?,?,?)');
foreach ($products as $p) {
    $stmt->execute($p);
}

echo "Database created and seeded at: $dbpath\n";
echo "Open /index.php to view the store.\n";
