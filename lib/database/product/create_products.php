<?php
require_once __DIR__ . '/../../../config.php'; 
require_once LIB_DIR . '/database/db.php';

$db = new Database();
$conn = $db->getConnection();

$sql = "
    CREATE TABLE IF NOT EXISTS giude_products (
    product_id INT AUTO_INCREMENT PRIMARY KEY,
    product_name VARCHAR(100),
    alias VARCHAR(100),
    cat_id INT,
    brand_id INT,
    detail TEXT,
    price FLOAT(10,2),
    image VARCHAR(100),
    trash TINYINT(1),
    status TINYINT(1),
    created_at TIMESTAMP,
    updated_at TIMESTAMP NULL 
    )
";
//test
$sql ="
INSERT INTO giude_products (product_name, alias, cat_id, brand_id, detail, price, image, trash, status, created_at)
VALUES
('Áo Sơ Mi Cao Cấp', 'ao-so-mi-cao-cap', 1, 1, 'Áo sơ mi nam Slim Fit', 450000, '/test_pics/test01.jpg', 0, 1, NOW()),
('Tai Nghe Bluetooth X9', 'tai-nghe-bluetooth-x9', 3, 3, 'Tai nghe chống ồn X9', 1250000, 'product2.jpg', 0, 1, NOW()),
('Túi Xách Da Nữ', 'tui-xach-da-nu', 2, 2, 'Túi xách nữ cao cấp', 890000, 'product3.jpg', 0, 1, NOW());
";
//test
if ($conn->query($sql) === TRUE) {
    echo "Tạo bảng thành công!</br>";
} else {
    echo "Lỗi khi tạo bảng: </br>" . $conn->error;
}
