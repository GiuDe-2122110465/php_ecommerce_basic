<?php
require_once __DIR__ . '/../../../config.php'; 
require_once LIB_DIR . '/database/db.php';

$db = new Database();
$conn = $db->getConnection();

$sql = "
    CREATE TABLE IF NOT EXISTS giude_categories (
    cat_id INT AUTO_INCREMENT PRIMARY KEY,
    cat_name VARCHAR(255),
    alias VARCHAR(255),
    parent_id INT,
    trash TINYINT,
    status TINYINT,
    created_at TIMESTAMP,
    updated_at TIMESTAMP NULL 
    )
";
// $sql = "DROP TABLE IF EXISTS categories";
//test
$sql ="
    INSERT INTO giude_categories (cat_name, alias, parent_id, trash, status, created_at)
VALUES
('Thời Trang Nam', 'thoi-trang-nam', 0, 0, 1, NOW()),
('Thời Trang Nữ', 'thoi-trang-nu', 0, 0, 1, NOW()),
('Điện Thoại & Laptop', 'dien-thoai-laptop', 0, 0, 1, NOW()),
('Đồ Gia Dụng', 'do-gia-dung', 0, 0, 1, NOW());

";
//test


if ($conn->query($sql) === TRUE) {
    echo "Tạo bảng thành công!</br>";
} else {
    echo "Lỗi khi tạo bảng: </br>" . $conn->error;
}
