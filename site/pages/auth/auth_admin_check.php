<?php

    require_once PATH_TO_AUTH.'auth_check.php';
    if($_SESSION['user']['user_type']!=='admin')
    {
        header('location: '.BASE_URL.'user/no-permission');
        exit;
    }