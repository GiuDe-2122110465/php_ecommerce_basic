<?php
require_once __DIR__ . '/../../../config.php'; 
require_once LIB_DIR . '/database/db.php';

$db = new Database();
$conn = $db->getConnection();

$sql = "
    CREATE TABLE IF NOT EXISTS giude_contacts (
    contacts_id INT AUTO_INCREMENT PRIMARY KEY,
    email VARCHAR(100),
    title VARCHAR(100),
    content TEXT,
    trash TINYINT(1),
    created_at TIMESTAMP,
    updated_at TIMESTAMP NULL 
    )
";
// $sql = "DROP TABLE IF EXISTS giude_contacts";

//test

//test

if ($conn->query($sql) === TRUE) {
    echo "Tạo bảng thành công!</br>";
} else {
    echo "Lỗi khi tạo bảng: </br>" . $conn->error;
}