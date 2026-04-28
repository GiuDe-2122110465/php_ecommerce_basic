<?php
require_once __DIR__ . '/../../../config.php'; 
require_once LIB_DIR . '/database/db.php';

$db = new Database();
$conn = $db->getConnection();

$sql = "
    CREATE TABLE IF NOT EXISTS giude_users (
    user_id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(100),
    fullname VARCHAR(100),
    avatar VARCHAR(250),
    pass VARCHAR(255),
    trash TINYINT(1),
    status TINYINT(1),
    email VARCHAR(100),
    user_type ENUM('user','admin') DEFAULT 'user',
    admin_level TINYINT(2) DEFAULT NULL,
    created_at TIMESTAMP,
    updated_at TIMESTAMP NULL 
    )
";

// $sql = "DROP TABLE IF EXISTS categories";


if ($conn->query($sql) === TRUE) {
    echo "Tạo bảng thành công!</br>";
} else {
    echo "Lỗi khi tạo bảng: </br>" . $conn->error;
}
