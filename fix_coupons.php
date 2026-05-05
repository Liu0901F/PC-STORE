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
     
     // Sửa tên cột để đồng bộ với toàn hệ thống
     try {
         $pdo->exec("ALTER TABLE coupons CHANGE min_order_amount min_order_value DECIMAL(10,2) DEFAULT 0");
         echo "Đã đổi min_order_amount thành min_order_value.\n";
     } catch (\Exception $e) {
         echo "Cột đã được đổi tên hoặc không tồn tại.\n";
     }

} catch (\PDOException $e) {
     throw new \PDOException($e->getMessage(), (int)$e->getCode());
}
