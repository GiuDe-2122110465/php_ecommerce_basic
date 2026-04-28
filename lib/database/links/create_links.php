<?php
require_once __DIR__ . '/../../../config.php'; 
require_once LIB_DIR . '/database/db.php';

$db = new Database();
$conn = $db->getConnection();

$sql = "
    CREATE TABLE IF NOT EXISTS giude_links (
    link_id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(255),
    position VARCHAR(100),
    image VARCHAR(250),
    link VARCHAR(255),
    display_order TINYINT,
    trash TINYINT(1),
    created_at TIMESTAMP,
    updated_at TIMESTAMP NULL 
    )
";

// $sql = "DROP TABLE IF EXISTS categories";
//test
$sql ="
    INSERT INTO giude_links (title, position, image, link, display_order, trash, created_at)
VALUES
('Banner Trang Chủ', 'top', 'banner1.jpg', '#', 1, 0, NOW()),
('Banner Sale', 'sidebar', 'banner2.jpg', '#', 2, 0, NOW());

";
//test

if ($conn->query($sql) === TRUE) {
    echo "Tạo bảng thành công!</br>";
} else {
    echo "Lỗi khi tạo bảng: </br>" . $conn->error;
}
