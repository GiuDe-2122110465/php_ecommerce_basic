<?php
    function getCartItemCount()
    {
        if(isset($_SESSION['cart']) && !empty($_SESSION['cart']))
        {
            $totalItem=0;
            foreach($_SESSION['cart'] as $Item)
            {
                $totalItem+=$Item['quantity'];
            }
            return $totalItem;
        }else
        {
            return 0;
        }
    }
    function getCartTotal()
    {
        $total=0;
        if(isset($_SESSION['cart'])&& !empty($_SESSION['cart']))
        {
            foreach ($_SESSION['cart'] as $item)
            {
                $total +=$item['price']*$item['quantity'];
            }
        }
        return $total;
    }