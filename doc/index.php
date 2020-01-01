<?php
@(require '../config.php');
$page_title = "使用说明书 - " . site_name_cn;
$root_path = "../";
@(require '../main/php/base.php');
@(require '../main/php/user.php');
@(require '../main/php/forum.php');
@(require '../main/php/string_util.php');
@(require '../main/html/failed_module.php');
@(require '../main/plugin/jBBCode/jBBCode/Parser.php');
@(require '../main/php/bbcode.php');
if (isset($_GET['type'])) {
    switch ($_GET['type']) {
        case 'user':
            @(require '../main/html/doc/user.php');
            $base->requireHtmlFrame($html, true, true);
            break;
        case 'forum':
            @(require '../main/html/doc/forum.php');
            $base->requireHtmlFrame($html, true, true);
            break;
        case 'topic':
            @(require '../main/html/doc/topic.php');
            $base->requireHtmlFrame($html, true, true);
            break;
        case 'vbaike':
            @(require '../main/html/doc/vbaike.php');
            $base->requireHtmlFrame($html, true, true);
            break;
        default:
            @(require '../main/html/doc/home.php');
            $base->requireHtmlFrame($html, true, true);
            break;
    }
} else {
    @(require '../main/html/doc/home.php');
    $base->requireHtmlFrame($html, true, true);
}
