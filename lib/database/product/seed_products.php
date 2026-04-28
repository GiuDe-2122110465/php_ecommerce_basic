<?php
require_once __DIR__ . '/../../../config.php'; 
require_once LIB_DIR . '/database/db.php';

$db = new Database();
$conn = $db->getConnection();

$sql = "
INSERT INTO giude_products (product_name, alias, cat_id, brand_id, detail, price, image, trash, status, created_at, updated_at, sale_price, summary, view, tag, launch_date) 
VALUES
('Sản phẩm 1', 'san-pham-1', 1, 1, 'Chi tiết sản phẩm 1...', 100000, 'test01.jpg', 0, 1, NOW(), NULL, NULL, 'Tóm tắt sản phẩm 1', 10, 'hot', NOW() - INTERVAL 1 DAY),
('Sản phẩm 2', 'san-pham-2', 1, 2, 'Chi tiết sản phẩm 2...', 150000, 'test02.jpg', 0, 1, NOW(), NULL, NULL, 'Tóm tắt sản phẩm 2', 15, 'new', NOW() - INTERVAL 2 DAY),
('Sản phẩm 3', 'san-pham-3', 2, 2, 'Chi tiết sản phẩm 3...', 180000, 'test03.jpg', 0, 1, NOW(), NULL, NULL, 'Tóm tắt sản phẩm 3', 20, 'khuyen-mai', NOW() - INTERVAL 3 DAY),
('Sản phẩm 4', 'san-pham-4', 2, 1, 'Chi tiết sản phẩm 4...', 200000, 'test04.jpg', 0, 1, NOW(), NULL, NULL, 'Tóm tắt sản phẩm 4', 25, 'ban-chay', NOW() - INTERVAL 4 DAY),
('Sản phẩm 5', 'san-pham-5', 3, 2, 'Chi tiết sản phẩm 5...', 250000, 'test05.jpg', 0, 1, NOW(), NULL, NULL, 'Tóm tắt sản phẩm 5', 30, 'giam-gia', NOW() - INTERVAL 5 DAY),
('Sản phẩm 6', 'san-pham-6', 1, 3, 'Chi tiết sản phẩm 6...', 300000, 'test06.jpg', 0, 1, NOW(), NULL, NULL, 'Tóm tắt sản phẩm 6', 40, 'new', NOW() - INTERVAL 6 DAY),
('Sản phẩm 7', 'san-pham-7', 3, 1, 'Chi tiết sản phẩm 7...', 350000, 'test07.jpg', 0, 1, NOW(), NULL, NULL, 'Tóm tắt sản phẩm 7', 45, 'trend', NOW() - INTERVAL 7 DAY),
('Sản phẩm 8', 'san-pham-8', 3, 2, 'Chi tiết sản phẩm 8...', 400000, 'test08.jpg', 0, 1, NOW(), NULL, NULL, 'Tóm tắt sản phẩm 8', 12, 'hot', NOW() - INTERVAL 8 DAY),
('Sản phẩm 9', 'san-pham-9', 2, 3, 'Chi tiết sản phẩm 9...', 450000, 'test09.jpg', 0, 1, NOW(), NULL, NULL, 'Tóm tắt sản phẩm 9', 28, 'khuyen-mai', NOW() - INTERVAL 9 DAY),
('Sản phẩm 10', 'san-pham-10', 1, 1, 'Chi tiết sản phẩm 10...', 480000, 'test10.jpg', 0, 1, NOW(), NULL, NULL, 'Tóm tắt sản phẩm 10', 33, 'hot', NOW() - INTERVAL 10 DAY),
('Sản phẩm 11', 'san-pham-11', 2, 1, 'Chi tiết sản phẩm 11...', 520000, 'test11.jpg', 0, 1, NOW(), NULL, NULL, 'Tóm tắt sản phẩm 11', 50, 'sale', NOW() - INTERVAL 11 DAY),
('Sản phẩm 12', 'san-pham-12', 2, 2, 'Chi tiết sản phẩm 12...', 550000, 'test12.jpg', 0, 1, NOW(), NULL, NULL, 'Tóm tắt sản phẩm 12', 14, 'new', NOW() - INTERVAL 12 DAY),
('Sản phẩm 13', 'san-pham-13', 3, 1, 'Chi tiết sản phẩm 13...', 600000, 'test13.jpg', 0, 1, NOW(), NULL, NULL, 'Tóm tắt sản phẩm 13', 60, 'ban-chay', NOW() - INTERVAL 13 DAY),
('Sản phẩm 14', 'san-pham-14', 3, 2, 'Chi tiết sản phẩm 14...', 650000, 'test14.jpg', 0, 1, NOW(), NULL, NULL, 'Tóm tắt sản phẩm 14', 90, 'hot', NOW() - INTERVAL 14 DAY),
('Sản phẩm 15', 'san-pham-15', 1, 1, 'Chi tiết sản phẩm 15...', 700000, 'test15.jpg', 0, 1, NOW(), NULL, NULL, 'Tóm tắt sản phẩm 15', 22, 'giam-gia', NOW() - INTERVAL 15 DAY),
('Sản phẩm 16', 'san-pham-16', 1, 3, 'Chi tiết sản phẩm 16...', 750000, 'test16.jpg', 0, 1, NOW(), NULL, NULL, 'Tóm tắt sản phẩm 16', 76, 'trend', NOW() - INTERVAL 16 DAY),
('Sản phẩm 17', 'san-pham-17', 3, 2, 'Chi tiết sản phẩm 17...', 800000, 'test17.jpg', 0, 1, NOW(), NULL, NULL, 'Tóm tắt sản phẩm 17', 41, 'hot', NOW() - INTERVAL 17 DAY),
('Sản phẩm 18', 'san-pham-18', 2, 3, 'Chi tiết sản phẩm 18...', 850000, 'test18.jpg', 0, 1, NOW(), NULL, NULL, 'Tóm tắt sản phẩm 18', 12, 'sale', NOW() - INTERVAL 18 DAY),
('Sản phẩm 19', 'san-pham-19', 2, 1, 'Chi tiết sản phẩm 19...', 900000, 'test19.jpg', 0, 1, NOW(), NULL, NULL, 'Tóm tắt sản phẩm 19', 54, 'new', NOW() - INTERVAL 19 DAY),
('Sản phẩm 20', 'san-pham-20', 3, 2, 'Chi tiết sản phẩm 20...', 920000, 'test20.jpg', 0, 1, NOW(), NULL, NULL, 'Tóm tắt sản phẩm 20', 30, 'hot', NOW() - INTERVAL 20 DAY),
('Sản phẩm 21', 'san-pham-21', 1, 1, 'Chi tiết sản phẩm 21...', 950000, 'test21.jpg', 0, 1, NOW(), NULL, NULL, 'Tóm tắt sản phẩm 21', 65, 'ban-chay', NOW() - INTERVAL 21 DAY),
('Sản phẩm 22', 'san-pham-22', 2, 2, 'Chi tiết sản phẩm 22...', 980000, 'test22.jpg', 0, 1, NOW(), NULL, NULL, 'Tóm tắt sản phẩm 22', 21, 'trend', NOW() - INTERVAL 22 DAY),
('Sản phẩm 23', 'san-pham-23', 3, 1, 'Chi tiết sản phẩm 23...', 1000000, 'test23.jpg', 0, 1, NOW(), NULL, NULL, 'Tóm tắt sản phẩm 23', 34, 'hot', NOW() - INTERVAL 23 DAY),
('Sản phẩm 24', 'san-pham-24', 1, 2, 'Chi tiết sản phẩm 24...', 1050000, 'test24.jpg', 0, 1, NOW(), NULL, NULL, 'Tóm tắt sản phẩm 24', 77, 'new', NOW() - INTERVAL 24 DAY),
('Sản phẩm 25', 'san-pham-25', 2, 3, 'Chi tiết sản phẩm 25...', 1100000, 'test25.jpg', 0, 1, NOW(), NULL, NULL, 'Tóm tắt sản phẩm 25', 18, 'hot', NOW() - INTERVAL 25 DAY),
('Sản phẩm 26', 'san-pham-26', 3, 1, 'Chi tiết sản phẩm 26...', 1200000, 'test26.jpg', 0, 1, NOW(), NULL, NULL, 'Tóm tắt sản phẩm 26', 99, 'khuyen-mai', NOW() - INTERVAL 26 DAY),
('Sản phẩm 27', 'san-pham-27', 1, 2, 'Chi tiết sản phẩm 27...', 1250000, 'test27.jpg', 0, 1, NOW(), NULL, NULL, 'Tóm tắt sản phẩm 27', 12, 'trend', NOW() - INTERVAL 27 DAY),
('Sản phẩm 28', 'san-pham-28', 2, 3, 'Chi tiết sản phẩm 28...', 1300000, 'test28.jpg', 0, 1, NOW(), NULL, NULL, 'Tóm tắt sản phẩm 28', 41, 'hot', NOW() - INTERVAL 28 DAY),
('Sản phẩm 29', 'san-pham-29', 3, 2, 'Chi tiết sản phẩm 29...', 1350000, 'test29.jpg', 0, 1, NOW(), NULL, NULL, 'Tóm tắt sản phẩm 29', 52, 'new', NOW() - INTERVAL 29 DAY),
('Sản phẩm 30', 'san-pham-30', 1, 1, 'Chi tiết sản phẩm 30...', 1400000, 'test30.jpg', 0, 1, NOW(), NULL, NULL, 'Tóm tắt sản phẩm 30', 60, 'hot', NOW() - INTERVAL 30 DAY);
";
if ($conn->query($sql) === TRUE) {
    echo "Seed database thành công!";
} else {
    echo "Lỗi khi seed: " . $conn->error;
}
?>
<?php 
// ('Sản phẩm 3', 'san-pham-3', 2, 2, 'Chi tiết sản phẩm 3...', 180000, 'site/img/test03.jpg', 0, 1, NOW(), NULL, NULL, 'Tóm tắt sản phẩm 3', 20, 'khuyen-mai', NOW() - INTERVAL 3 DAY),
// ('Sản phẩm 4', 'san-pham-4', 2, 1, 'Chi tiết sản phẩm 4...', 200000, 'site/img/test04.jpg', 0, 1, NOW(), NULL, NULL, 'Tóm tắt sản phẩm 4', 25, 'ban-chay', NOW() - INTERVAL 4 DAY),
// ('Sản phẩm 5', 'san-pham-5', 3, 2, 'Chi tiết sản phẩm 5...', 250000, 'site/img/test05.jpg', 0, 1, NOW(), NULL, NULL, 'Tóm tắt sản phẩm 5', 30, 'giam-gia', NOW() - INTERVAL 5 DAY),
// ('Sản phẩm 6', 'san-pham-6', 1, 3, 'Chi tiết sản phẩm 6...', 300000, 'site/img/test06.jpg', 0, 1, NOW(), NULL, NULL, 'Tóm tắt sản phẩm 6', 40, 'new', NOW() - INTERVAL 6 DAY),
// ('Sản phẩm 7', 'san-pham-7', 3, 1, 'Chi tiết sản phẩm 7...', 350000, 'site/img/test07.jpg', 0, 1, NOW(), NULL, NULL, 'Tóm tắt sản phẩm 7', 45, 'trend', NOW() - INTERVAL 7 DAY),
// ('Sản phẩm 8', 'san-pham-8', 3, 2, 'Chi tiết sản phẩm 8...', 400000, 'site/img/test08.jpg', 0, 1, NOW(), NULL, NULL, 'Tóm tắt sản phẩm 8', 12, 'hot', NOW() - INTERVAL 8 DAY),
// ('Sản phẩm 9', 'san-pham-9', 2, 3, 'Chi tiết sản phẩm 9...', 450000, 'site/img/test09.jpg', 0, 1, NOW(), NULL, NULL, 'Tóm tắt sản phẩm 9', 28, 'khuyen-mai', NOW() - INTERVAL 9 DAY),
// ('Sản phẩm 10', 'san-pham-10', 1, 1, 'Chi tiết sản phẩm 10...', 480000, 'site/img/test10.jpg', 0, 1, NOW(), NULL, NULL, 'Tóm tắt sản phẩm 10', 33, 'hot', NOW() - INTERVAL 10 DAY),
// ('Sản phẩm 11', 'san-pham-11', 2, 1, 'Chi tiết sản phẩm 11...', 520000, 'site/img/test11.jpg', 0, 1, NOW(), NULL, NULL, 'Tóm tắt sản phẩm 11', 50, 'sale', NOW() - INTERVAL 11 DAY),
// ('Sản phẩm 12', 'san-pham-12', 2, 2, 'Chi tiết sản phẩm 12...', 550000, 'site/img/test12.jpg', 0, 1, NOW(), NULL, NULL, 'Tóm tắt sản phẩm 12', 14, 'new,sale', NOW() - INTERVAL 12 DAY),
// ('Sản phẩm 13', 'san-pham-13', 3, 1, 'Chi tiết sản phẩm 13...', 600000, 'site/img/test13.jpg', 0, 1, NOW(), NULL, NULL, 'Tóm tắt sản phẩm 13', 60, 'ban-chay', NOW() - INTERVAL 13 DAY),
// ('Sản phẩm 14', 'san-pham-14', 3, 2, 'Chi tiết sản phẩm 14...', 650000, 'site/img/test14.jpg', 0, 1, NOW(), NULL, NULL, 'Tóm tắt sản phẩm 14', 90, 'hot', NOW() - INTERVAL 14 DAY),
// ('Sản phẩm 15', 'san-pham-15', 1, 1, 'Chi tiết sản phẩm 15...', 700000, 'site/img/test15.jpg', 0, 1, NOW(), NULL, NULL, 'Tóm tắt sản phẩm 15', 22, 'giam-gia', NOW() - INTERVAL 15 DAY),
// ('Sản phẩm 16', 'san-pham-16', 1, 3, 'Chi tiết sản phẩm 16...', 750000, 'site/img/test16.jpg', 0, 1, NOW(), NULL, NULL, 'Tóm tắt sản phẩm 16', 76, 'trend', NOW() - INTERVAL 16 DAY),
// ('Sản phẩm 17', 'san-pham-17', 3, 2, 'Chi tiết sản phẩm 17...', 800000, 'site/img/test17.jpg', 0, 1, NOW(), NULL, NULL, 'Tóm tắt sản phẩm 17', 41, 'hot', NOW() - INTERVAL 17 DAY),
// ('Sản phẩm 18', 'san-pham-18', 2, 3, 'Chi tiết sản phẩm 18...', 850000, 'site/img/test18.jpg', 0, 1, NOW(), NULL, NULL, 'Tóm tắt sản phẩm 18', 12, 'sale', NOW() - INTERVAL 18 DAY),
// ('Sản phẩm 19', 'san-pham-19', 2, 1, 'Chi tiết sản phẩm 19...', 900000, 'site/img/test19.jpg', 0, 1, NOW(), NULL, NULL, 'Tóm tắt sản phẩm 19', 54, 'new', NOW() - INTERVAL 19 DAY),
// ('Sản phẩm 20', 'san-pham-20', 3, 2, 'Chi tiết sản phẩm 20...', 920000, 'site/img/test20.jpg', 0, 1, NOW(), NULL, NULL, 'Tóm tắt sản phẩm 20', 30, 'hot', NOW() - INTERVAL 20 DAY),
// ('Sản phẩm 21', 'san-pham-21', 1, 1, 'Chi tiết sản phẩm 21...', 950000, 'site/img/test21.jpg', 0, 1, NOW(), NULL, NULL, 'Tóm tắt sản phẩm 21', 65, 'ban-chay', NOW() - INTERVAL 21 DAY),
// ('Sản phẩm 22', 'san-pham-22', 2, 2, 'Chi tiết sản phẩm 22...', 980000, 'site/img/test22.jpg', 0, 1, NOW(), NULL, NULL, 'Tóm tắt sản phẩm 22', 21, 'trend', NOW() - INTERVAL 22 DAY),
// ('Sản phẩm 23', 'san-pham-23', 3, 1, 'Chi tiết sản phẩm 23...', 1000000, 'site/img/test23.jpg', 0, 1, NOW(), NULL, NULL, 'Tóm tắt sản phẩm 23', 34, 'hot', NOW() - INTERVAL 23 DAY),
// ('Sản phẩm 24', 'san-pham-24', 1, 2, 'Chi tiết sản phẩm 24...', 1050000, 'site/img/test24.jpg', 0, 1, NOW(), NULL, NULL, 'Tóm tắt sản phẩm 24', 77, 'new', NOW() - INTERVAL 24 DAY),
// ('Sản phẩm 25', 'san-pham-25', 2, 3, 'Chi tiết sản phẩm 25...', 1100000, 'site/img/test25.jpg', 0, 1, NOW(), NULL, NULL, 'Tóm tắt sản phẩm 25', 18, 'hot', NOW() - INTERVAL 25 DAY),
// ('Sản phẩm 26', 'san-pham-26', 3, 1, 'Chi tiết sản phẩm 26...', 1200000, 'site/img/test26.jpg', 0, 1, NOW(), NULL, NULL, 'Tóm tắt sản phẩm 26', 99, 'khuyen-mai', NOW() - INTERVAL 26 DAY);
?>