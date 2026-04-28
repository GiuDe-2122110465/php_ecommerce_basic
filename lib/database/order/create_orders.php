<?php
    require_once __DIR__.'/../../../config.php';
    require_once LIB_DIR.'/database/db.php';
    $db = new Database();
    $conn = $db->getConnection();
    $sql ="
            CREATE TABLE IF NOT EXISTS giude_orders (
            order_id INT AUTO_INCREMENT PRIMARY KEY,
            user_id INT ,
            customer_name VARCHAR(100),
            address TEXT ,
            phone VARCHAR(30),
            email VARCHAR(100),
            total FLOAT(10,2),
            note VARCHAR(255),
            status TINYINT(2),
            trash TINYINT(1),
            created_at TIMESTAMP,
            updated_at TIMESTAMP NULL 
    )";
    //test
$sql ="
    INSERT INTO giude_orders (user_id, customer_name, address, phone, email, total, note, status, trash, created_at)
VALUES
(1, 'Nguyen Van A', '123 Đường ABC, Hà Nội', '0987654321', 'a@example.com', 2150000, 'Giao nhanh', 1, 0, NOW());

";
//test
    // $sql = "DROP TABLE IF EXISTS categories";
    if($conn->query($sql)==TRUE)
    {
        echo "tạo bảng thành công </br>";
    }else {
        echo 'tạo bảng thất bại!'.$conn->error;
    }

    ?>