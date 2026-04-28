<?php
    $title = "Danh sách sản phẩm";
ob_start(); // Bắt đầu ghi nội dung vào output buffer
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <?php
        include_once (INCLUDES_DIR."/mod_banner.php");
        include_once (INCLUDES_DIR."/mod_hot_product.php");
        include_once (INCLUDES_DIR."/mod_new_product.php");
        include_once (INCLUDES_DIR."/mod_top_view.php");

    ?>
</body>
</html>
<?php
$content = ob_get_clean(); // Lấy nội dung từ output buffer
// Gọi layout chính và chèn nội dung vào
include_once(LAYOUTS_DIR . "/layout2.php");
?>
