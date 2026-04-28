<?php
require_once __DIR__ . '/../../config.php';
require_once LIB_DIR . '/database/db.php';

// Khởi tạo database
$db = new Database();
$conn = $db->getConnection();

// SQL tạo bảng
// $sql = "
//         CREATE TABLE IF NOT EXISTS products (
//             id INT AUTO_INCREMENT PRIMARY KEY,
//             name VARCHAR(255) NOT NULL,
//             price DECIMAL(10,2) NOT NULL,
//             description TEXT,
//             image VARCHAR(255),
//             created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
//         ) ENGINE=InnoDB;
// ";

// Thực thi truy vấn
$sql = "DROP TABLE IF EXISTS productssss";

$db->close();
?>
