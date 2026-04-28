<?php 

require_once LIB_DIR.'database/product/model_product.php';
$productModel=new ProductModel();
    $id=$_GET['product_id'] ??0;
    if($productModel    ->Remove($id))
    {
        $_SESSION['msg']='xóa vĩnh viễn thành công';
        header('location: ' .BASE_URL.'admin/product/trash');
    }
    else
    {
        $_SESSION['msg']='xóa vĩnh viễn thất bại';
        header('location: ' .BASE_URL.'admin/product/trash');

    }
?>