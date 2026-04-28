<?php 

require_once LIB_DIR.'database/product/model_product.php';
$productModel=new ProductModel();
    $id=$_GET['product_id'] ??0;
    if($productModel    ->MoveToTrash($id))
    {
        $_SESSION['msg']='thêm vào thùng rác thành công';
        header('location: ' .BASE_URL.'admin/product');
    }
    else
    {
        $_SESSION['msg']='thêm vào thùng rác thất bại';
        header('location: ' .BASE_URL.'admin/product');

    }
?>