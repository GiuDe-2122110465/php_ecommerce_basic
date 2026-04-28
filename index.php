<?php
    session_start();
    require_once("./config.php");
    require_once("./Route.php");
//--------------------------------------------------------------------
//--------------------------------------------------------------------
//--------------------------------------------------------------------
$route = trim(parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH), '/');

$baseFolder = 'giude_web_LTW'; // đúng tên folder của bạn

$route = preg_replace('/^'.$baseFolder.'\//', '', $route);
$route = ($route == '' || $route == $baseFolder) ? '/' : $route;

// 🔥 Debug để kiểm tra route thực nhận

if (!array_key_exists($route, $routes)) {
    echo " File not found";
    exit;
}
require_once __DIR__ . '/' . $routes[$route];

//--------------------------------------------------------------------
//     if (isset($_SERVER['REDIRECT_URL']))
//     $route = trim($_SERVER['REDIRECT_URL'], '/');
// else
//     $route = trim(parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH), '/');

// if ($route === '') $route = '/';

// if (!array_key_exists($route, $routes)) echo "File not found";
// else require_once __DIR__ . '/' . $routes[$route];
//--------------------------------------------------------------------
// Lấy route từ URL, ưu tiên REDIRECT_URL nếu có, fallback sang REQUEST_URI
// if (isset($_SERVER['REDIRECT_URL'])) {
//     $route = trim(parse_url($_SERVER['REDIRECT_URL'], PHP_URL_PATH), '/');
// } else {
//     // Nếu REDIRECT_URL không có, dùng REQUEST_URI
//     $route = isset($_SERVER['REQUEST_URI']) ? trim(parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH), '/') : '/';
// }

// // Nếu route không tồn tại trong mảng, báo lỗi
// if (!array_key_exists($route, $routes)) {
//     echo "File not found";
// } else {
//     require_once __DIR__ . '/' . $routes[$route];
// }
//--------------------------------------------------------------------
// Nếu route không tồn tại, báo lỗi
    // $route = isset($_SERVER['REQUEST_URI']) ? trim(parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH), '/') : '/';
    // if (!array_key_exists($route, $routes)) {
    //     echo "File not found";
    // } else {
    //     require_once __DIR__ . '/' . $routes[$route];
    // }
//--------------------------------------------------------------------
// if (isset($_SERVER['REDIRECT_URL'])) $route = trim($_SERVER['REDIRECT_URL'], '/');
// else $route = '/';
// if (!array_key_exists($route, $routes)) echo "File not found";
// else require_once($routes["$route"]);
//--------------------------------------------------------------------
//--------------------------------------------------------------------
// if (isset($_SERVER['REDIRECT_URL'])) {
//     $route = trim($_SERVER['REDIRECT_URL'], '/');
// } else {
//     $route = trim(parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH), '/'); 
// }

// // Nếu rỗng → trang chủ "/"
// $route = ($route === '') ? '/' : $route;

// // Kiểm tra và điều hướng
// if (!array_key_exists($route, $routes)) {
//     echo "File not found";
// } else {
//     require_once __DIR__ . '/' . $routes[$route];
// }
