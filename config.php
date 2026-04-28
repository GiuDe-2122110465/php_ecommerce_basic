<?php
    // Cấu hình cơ sở dữ liệu
define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_NAME', 'giude_2122110465');


// Cấu hình website


define('BASE_URL', 'http://localhost/giude_web_LTW/');
define('ADMIN_EMAIL', 'admin@example.com');
define('SITE_NAME', 'Online shop');
define('PATH_TO_IMAGES', BASE_URL.'uploads/images/');
define('PATH_TO_ASSETS', BASE_URL.'site/assets/');
//admin
define('PATH_TO_ADMIN_ASSETS', BASE_URL.'Admin/assets/');
define('PATH_TO_AUTH', 'site/pages/auth/');

define('PATH_TO_CART', __DIR__ . '/site/pages/cart/');




// Cấu hình thư mục


define('INCLUDES_DIR', __DIR__ . '/site/includes/'); // __DIR__ = thư mục hiện tại của file config
define('LIB_DIR', __DIR__ . '/lib/');
define('LAYOUTS_DIR', __DIR__ . '/site/layouts/');
//admin
define('ADMIN_INCLUDES_DIR', __DIR__ . '/Admin/includes/'); // __DIR__ = thư mục hiện tại của file config
define('ADMIN_LAYOUTS_DIR', __DIR__ . '/Admin/layouts/');
define('UPLOAD_DIR', __DIR__ . '/uploads');



// Các cài đặt khác
   define('LIMIT', 4);


//----------------------------------------------------------------------



//    // Cấu hình cơ sở dữ liệu
// define('DB_HOST', 'localhost');
// define('DB_USER', 'root');
// define('DB_PASS', '');
// define('DB_NAME', 'giude_2122110465');


// // Cấu hình website


// define('BASE_URL', 'http://localhost/giude_web_LTW/');
// define('ADMIN_EMAIL', 'admin@example.com');
// define('SITE_NAME', 'Online shop');
// define('PATH_TO_IMAGES', BASE_URL.'uploads/images/');
// define('PATH_TO_ASSETS', BASE_URL.'site/assets/');


// // Cấu hình thư mục


// define('INCLUDES_DIR', __DIR__ . '/site/includes/'); // __DIR__ = thư mục hiện tại của file config
// define('LIB_DIR', __DIR__ . '/lib/');
// define('LAYOUTS_DIR', __DIR__ . '/site/layouts/');



// // Các cài đặt khác
//    define('LIMIT', 10);
