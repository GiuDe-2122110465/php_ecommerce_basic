<?php
function removeVietnameseAccent($str) {
    $accents = array(
    // a
    'à','á','ả','ã','ạ','â','ấ','ẩ','ẫ','ậ','ă','ắ','ằ','ẳ','ẵ','ặ',
    // e
    'è','é','ẻ','ẽ','ẹ','ê','ế','ể','ễ','ệ',
    // i
    'ì','í','ỉ','ĩ','ị',
    // o
    'ò','ó','ỏ','õ','ọ','ô','ồ','ố','ổ','ỗ','ộ','ơ','ờ','ớ','ở','ỡ','ợ',
    // u
    'ù','ú','ủ','ũ','ụ','ư','ừ','ứ','ử','ữ','ự',
    // y
    'ỳ','ý','ỷ','ỹ','ỵ',
    // d
    'đ',

    // A
    'À','Á','Ả','Ã','Ạ','Â','Ấ','Ẩ','Ẫ','Ậ','Ă','Ắ','Ằ','Ẳ','Ẵ','Ặ',
    // E
    'È','É','Ẻ','Ẽ','Ẹ','Ê','Ế','Ể','Ễ','Ệ',
    // I
    'Ì','Í','Ỉ','Ĩ','Ị',
    // O
    'Ò','Ó','Ỏ','Õ','Ọ','Ô','Ồ','Ố','Ổ','Ỗ','Ộ','Ơ','Ờ','Ớ','Ở','Ỡ','Ợ',
    // U
    'Ù','Ú','Ủ','Ũ','Ụ','Ư','Ừ','Ứ','Ử','Ữ','Ự',
    // Y
    'Ỳ','Ý','Ỷ','Ỹ','Ỵ',
    // D
    'Đ'
);

$noAccents = array(
    // a
    'a','a','a','a','a','a','a','a','a','a','a','a','a','a','a','a',
    // e
    'e','e','e','e','e','e','e','e','e','e',
    // i
    'i','i','i','i','i',
    // o
    'o','o','o','o','o','o','o','o','o','o','o','o','o','o','o','o','o',
    // u
    'u','u','u','u','u','u','u','u','u','u','u',
    // y
    'y','y','y','y','y',
    // d
    'd',

    // A
    'A','A','A','A','A','A','A','A','A','A','A','A','A','A','A','A',
    // E
    'E','E','E','E','E','E','E','E','E','E',
    // I
    'I','I','I','I','I',
    // O
    'O','O','O','O','O','O','O','O','O','O','O','O','O','O','O','O','O',
    // U
    'U','U','U','U','U','U','U','U','U','U','U',
    // Y
    'Y','Y','Y','Y','Y',
    // D
    'D'
);



    return str_replace($accents, $noAccents, $str);
}


// Function to create alias from product_name
function createAlias($product_name) {
    $clean_name = removeVietnameseAccent($product_name); // Remove Vietnamese accents
    $clean_name = strtolower($clean_name); // Convert to lowercase
    $alias = str_replace(' ', '-', $clean_name); // Replace spaces with hyphens and append index
    return $alias;
}