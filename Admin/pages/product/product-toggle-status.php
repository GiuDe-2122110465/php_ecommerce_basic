<?php 

require_once LIB_DIR.'database/product/model_product.php';
$productModel=new ProductModel();
    $id=$_GET['product_id'] ??0;
    $status=$_GET['status'] ??0;

    if($productModel    ->ToggleStatus($id,$status))
    {
        header('location: ' .BASE_URL.'admin/product');
    }
    else
    {
        header('location: ' .BASE_URL.'admin/product');

    }
?>