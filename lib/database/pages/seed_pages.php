<?php
require_once __DIR__ . '/../../../config.php';
require_once LIB_DIR . '/database/db.php';

$db = new Database();
$conn = $db->getConnection();

$sql = "
INSERT INTO giude_pages (title, content, created_by, status, trash, created_at) VALUES
('Giới thiệu', 'Nội dung giới thiệu về cửa hàng', 1, 1, 0, NOW()),
('Liên hệ', 'Thông tin liên hệ cửa hàng', 1, 1, 0, NOW()),
('Chính sách bảo mật', 'Chính sách bảo mật thông tin khách hàng khi mua sắm tại website.', 1, 1, 0, NOW()),
('Điều khoản sử dụng', 'Quy định khi truy cập và sử dụng dịch vụ trên website.', 1, 1, 0, NOW()),
('Chính sách bảo hành', 'Quy định về thời gian và điều kiện bảo hành sản phẩm.', 1, 1, 0, NOW()),
('Chính sách đổi trả', 'Hướng dẫn đổi trả sản phẩm trong vòng 7 ngày nếu lỗi từ nhà sản xuất.', 1, 1, 0, NOW()),
('Hướng dẫn mua hàng', 'Chi tiết cách đặt hàng, thanh toán và theo dõi đơn hàng.', 1, 1, 0, NOW()),
('Hỗ trợ thanh toán', 'Thông tin các phương thức thanh toán: chuyển khoản, COD, ví điện tử...', 1, 1, 0, NOW()),
('Chính sách vận chuyển', 'Phí ship nội thành, ngoại tỉnh và thời gian giao hàng dự kiến.', 1, 1, 0, NOW()),
('Tuyển dụng', 'Tin tuyển dụng và cơ hội việc làm tại công ty.', 1, 1, 0, NOW()),
('Tin tức', 'Chia sẻ các bài viết, blog, tin tức giảm giá khuyến mãi.', 1, 1, 0, NOW()),
('Hướng dẫn bảo quản sản phẩm', 'Cách sử dụng và bảo quản sản phẩm để đạt độ bền cao nhất.', 1, 1, 0, NOW());
";

if ($conn->query($sql) === TRUE) {
    echo "Seed dữ liệu pages thành công!";
} else {
    echo "Lỗi seed: " . $conn->error;
}
