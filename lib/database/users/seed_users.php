<?php
require_once __DIR__ . '/../../../config.php'; 
require_once LIB_DIR . '/database/db.php';

$db = new Database();
$conn = $db->getConnection();

//test
$sql ="
   INSERT INTO giude_users (username, fullname, avatar, pass, trash, status, email, user_type, admin_level, created_at)
VALUES
('admin', 'Nguyen Van Admin', 'avatar1.jpg', 'admin123', 0, 1, 'admin@example.com', 'admin', 1, NOW()),
('user1', 'Nguyen Van User', 'avatar2.jpg', 'user123', 0, 1, 'user1@example.com', 'user', NULL, NOW());



";
//test
if ($conn->query($sql) === TRUE) {
    echo "Seed database thành công!";
} else {
    echo "Lỗi khi seed: " . $conn->error;
}
?>
