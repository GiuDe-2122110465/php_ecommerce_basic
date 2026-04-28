<?php

    if (session_status() === PHP_SESSION_NONE) {
    session_start();
}


    function addToCart($productId,$productName,$productPrice,$image,$quantity=1)
    {
        if(!isset($_SESSION['cart']))
        {
            $_SESSION['cart']=[];
        }
        if(isset($_SESSION['cart'][$productId]))
        {
            $_SESSION['cart'][$productId]['quantity']+=$quantity;
        }else
        {
            $_SESSION['cart'][$productId]=[

                'name'=>$productName,
                'price'=>$productPrice,
                'quantity'=>$quantity,
                'image'=>$image,
            ];
        }
        $_SESSION['message']="Sản phẩm '$productName' đã được thêm vào giỏ hàng";
        $_SESSION['message_type']='success';
        $referer=$_SERVER['HTTP_REFERER'];
        header("Location: $referer");
        exit;
    }
    if(isset($_GET['id'])&&isset($_GET['product_name'])&&isset($_GET['price']))
    {
        $productId=$_GET['id'];
        $productName=$_GET['product_name'];
        $productPrice=$_GET['price'];
        $image=$_GET['image'];


        addToCart($productId,$productName,$productPrice,$image);
    }