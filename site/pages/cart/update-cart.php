<?php
    if($_SERVER['REQUEST_METHOD'] =='POST' && isset($_POST['product_id']) && isset($_POST['quantity']) )
        {
            $product_id =$_POST['product_id'];
            $newQuantity=intval($_POST['quantity']);

            if($newQuantity>=1 && $newQuantity <= 20)
            {
                if(isset($_SESSION['cart'][$product_id]['quantity']))
                {
                    $_SESSION['cart'][$product_id]['quantity']=$newQuantity;

                    $_SESSION['message']='số lượng sản phẩm đã được cập nhật';
                    $_SESSION['message_type']="success";
                }else
                {
                    $_SESSION['message']='số lượng sản phẩm phải từ 1 đến 20';
                    $_SESSION['message_type']="error";
                }
                header('location: '.BASE_URL.'cart');
                exit;
            }
        } 