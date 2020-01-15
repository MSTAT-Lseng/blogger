<?php
@(require '../../config.php');
$page_title = site_name_cn . " API文档";
$root_path = "../../";
@(require '../../main/php/base.php');
@(require '../../main/php/user.php');
if (isset($_GET['require'])) {
    if ($_GET['require'] == 'latest') {
        @(require '../../main/php/api/get_main_focus.php');
        header('Content-Type:application/json; charset=utf-8');
        echo $json_str;
    } else {
        require '../../main/html/api/get_main_focus.php';
        $base->requireHtmlFrame($html, true, true);
    }
} else {
    require '../../main/html/api/get_main_focus.php';
    $base->requireHtmlFrame($html, true, true);
}
