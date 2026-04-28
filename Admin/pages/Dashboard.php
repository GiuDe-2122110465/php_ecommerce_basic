<?php
require_once __DIR__.'/../../config.php';
$title="Dashboard";
ob_start();
?>
Dashboard
<?php
    $content=ob_get_clean();
    require ADMIN_LAYOUTS_DIR.'/layout1.php';
?>