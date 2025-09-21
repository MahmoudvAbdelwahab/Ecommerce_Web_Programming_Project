# Ecommerce_Web_Programming_Project (PHP)

Lightweight PHP e-commerce starter project using SQLite (no external DB required).
This is a learning/demo project — NOT production-ready. Use it for local development.

Features:
- Product listing and product detail pages
- Simple shopping cart (session-based)
- Checkout page (demo only, no payment processing)
- Admin area to add products (very simple, protected by a hard-coded password)
- SQLite database `data/shop.db` with product seed script `init_db.php`

Quick start (Linux / macOS):
1. Ensure PHP 8+ is installed (`php -v`) and the sqlite3 extension is enabled.
2. Start a built-in PHP server from the project root:
   ```bash
   php -S 127.0.0.1:8000
   ```
3. Open http://127.0.0.1:8000 in your browser.
4. Run the DB initialization once (in a browser or CLI):
   - Browser: http://127.0.0.1:8000/init_db.php
   - CLI: php init_db.php

Admin area:
- URL: /admin.php
- password: admin123  (change in config.php)

Files of interest:
- index.php        : homepage / product listing
- product.php      : single product page
- cart.php         : view cart & update quantities
- checkout.php     : demo checkout
- admin.php        : add/remove products (simple auth)
- init_db.php      : creates `data/shop.db` and seeds sample products
- data/shop.db     : created after running init_db.php
- assets/style.css : basic styles

Notes & security:
- This project is intentionally minimal for learning. Do NOT use in production as-is.
- No CSRF protection, no input sanitization beyond basic escaping, and a hard-coded admin password.
- For a production system you must add prepared statements, input validation, secure auth, HTTPS, and proper session handling.
