<?php
require_once __DIR__ . '/../../../config.php';
require_once LIB_DIR.'/database/pages/model_pages.php';

$pageModel=new PageModel();

//lấy alias 
$id= isset($_GET['id']) ? $_GET['id'] : null;
if(!$id)
{
    die("không tìm thấy trang");
}


    $page =$pageModel->getById($id);

    if(!$page)
    {
        die('Trang này không có');
    }
// echo '<pre>';
// print_r($products);
// echo '</pre>';

// Thiết lập tiêu đề và nội dung cho trang này
$title = "Danh sách sản phẩm";
ob_start(); // Bắt đầu ghi nội dung vào output buffer
?>

<h1 class="text-3xl font-bold text-gray-800 mb-4">
    <?php echo $page['title'] ?>
</h1>


<div><?php echo htmlspecialchars($page['content']) ?></div>




<?php
$content = ob_get_clean(); // Lấy nội dung từ output buffer
// Gọi layout chính và chèn nội dung vào
include_once(LAYOUTS_DIR . "/layout2.php");
?>
