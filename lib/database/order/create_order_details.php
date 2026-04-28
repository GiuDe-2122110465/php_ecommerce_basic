<?php
    require_once __DIR__.'/../../../config.php';
    require_once LIB_DIR.'/database/db.php';
    $db = new Database();
    $conn = $db->getConnection();
    $sql ="
            CREATE TABLE IF NOT EXISTS order_details (
            order_detail_id INT AUTO_INCREMENT PRIMARY KEY,
            order_id INT ,
            product_id INT,
            price FLOAT,
            quantity SMALLINT,
            created_at TIMESTAMP,
            updated_at TIMESTAMP NULL 
    )";

    //test
$sql ="
    INSERT INTO order_details (order_id, product_id, price, quantity, created_at)
VALUES
(1, 1, 450000, 2, NOW()),
(1, 2, 1250000, 1, NOW());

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