<?php
require_once __DIR__ . '/../../../config.php';
require_once LIB_DIR . '/database/db.php';

$db = new Database();
$conn = $db->getConnection();

$sql = "
INSERT INTO giude_brands (brand_name, alias, status, trash, created_at) VALUES
('Nike', 'nike', 1, 0, NOW()),
('Adidas', 'adidas', 1, 0, NOW()),
('Puma', 'puma', 1, 0, NOW()),
('Reebok', 'reebok', 1, 0, NOW()),
('Converse', 'converse', 1, 0, NOW()),
('New Balance', 'new-balance', 1, 0, NOW()),
('Under Armour', 'under-armour', 1, 0, NOW()),
('Asics', 'asics', 1, 0, NOW()),
('Fila', 'fila', 1, 0, NOW()),
('Vans', 'vans', 1, 0, NOW());
";

if ($conn->query($sql) === TRUE) {
    echo "Seed dữ liệu brands thành công!";
} else {
    echo "Lỗi seed: " . $conn->error;
}

$conn->close();
?>
