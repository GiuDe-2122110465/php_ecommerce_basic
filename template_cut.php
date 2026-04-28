
<?php
require_once __DIR__ . '/../../../config.php';
// Thiết lập tiêu đề và nội dung cho trang này
$title = "Danh sách sản phẩm";
ob_start(); // Bắt đầu ghi nội dung vào output buffer
?>
   

<?php
$content = ob_get_clean(); // Lấy nội dung từ output buffer
// Gọi layout chính và chèn nội dung vào
include_once(LAYOUTS_DIR . "/layout1.php");
?>
