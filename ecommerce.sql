CREATE DATABASE IF NOT EXISTS ecommerce;
USE ecommerce;
CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    email VARCHAR(100) UNIQUE,
    password VARCHAR(255)
);
CREATE TABLE products (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100),
    price DECIMAL(10,2)
);
INSERT INTO products (name, price) VALUES
    ('Product A', 10.00),
    ('Product B', 20.00),
    ('Product C', 15.00);
