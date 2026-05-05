<?php
$host = '127.0.0.1';
$db   = 'pc_store_db';
$user = 'root';
$pass = '';
$charset = 'utf8mb4';

$dsn = "mysql:host=$host;dbname=$db;charset=$charset";
$options = [
    PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    PDO::ATTR_EMULATE_PREPARES   => false,
];

try {
     $pdo = new PDO($dsn, $user, $pass, $options);
     
     // 1. Tạo bảng coupons
     $pdo->exec("CREATE TABLE IF NOT EXISTS coupons (
        id INT AUTO_INCREMENT PRIMARY KEY,
        code VARCHAR(50) UNIQUE NOT NULL,
        type ENUM('fixed', 'percent') NOT NULL DEFAULT 'fixed',
        value DECIMAL(10,2) NOT NULL,
        min_order_value DECIMAL(10,2) DEFAULT 0,
        expiry_date DATE,
        status TINYINT DEFAULT 1,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
     )");
     echo "Table coupons created or already exists.\n";

     // 2. Cập nhật bảng orders
     $pdo->exec("ALTER TABLE orders ADD COLUMN IF NOT EXISTS shipping_fee DECIMAL(10,2) DEFAULT 0 AFTER total_price");
     $pdo->exec("ALTER TABLE orders ADD COLUMN IF NOT EXISTS coupon_code VARCHAR(50) AFTER shipping_fee");
     $pdo->exec("ALTER TABLE orders ADD COLUMN IF NOT EXISTS discount_amount DECIMAL(10,2) DEFAULT 0 AFTER coupon_code");
     echo "Table orders updated with shipping and coupon fields.\n";

     // 3. Thêm một vài mã mẫu
     $pdo->exec("INSERT IGNORE INTO coupons (code, type, value, expiry_date) VALUES 
        ('GIAM50K', 'fixed', 50000, '2026-12-31'),
        ('PCSTORE10', 'percent', 10, '2026-12-31')");
     echo "Sample coupons added.\n";

} catch (\PDOException $e) {
     throw new \PDOException($e->getMessage(), (int)$e->getCode());
}
