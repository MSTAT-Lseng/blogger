<?php
@(require '../config.php');
$page_title = "搜索";
$root_path = "../";
@(require '../main/php/base.php');
@(require '../main/php/user.php');
@(require '../main/php/topic.php');
@(require '../main/php/forum.php');
@(require '../main/php/vbaike.php');
@(require '../main/php/string_util.php');
@(require '../main/html/failed_module.php');
@(require '../main/plugin/jBBCode/jBBCode/Parser.php');
@(require '../main/php/bbcode.php');
if (isset($_GET['key'])) {
    if ($_GET['key'] == "") {
        header('location:' . site_url);
    } else {
        $pre_keyword = $_GET['key'];
        $pre_keyword_html = htmlentities($pre_keyword, ENT_QUOTES, 'utf-8');
        if (isset($_GET['type'])) {
            switch ($_GET['type']) {
                case 'forum':
                    $pre_type = "forum";
                    break;
                case 'topic':
                    $pre_type = "topic";
                    break;
                case 'vbaike':
                    $pre_type = "vbaike";
                    break;
                case 'user':
                    $pre_type = "user";
                    break;
                default:
                    $pre_type = "forum";
                    break;
            }
        } else {
            $pre_type = "forum";
        }
        switch ($pre_type) {
            case 'forum':
                @(require '../main/html/search/forum.php');
                $base->requireHtmlFrame($html, true, true);
                break;
            case 'topic':
                @(require '../main/html/search/topic.php');
                $base->requireHtmlFrame($html, true, true);
                break;
            case 'vbaike':
                @(require '../main/html/search/vbaike.php');
                $base->requireHtmlFrame($html, true, true);
                break;
            case 'user':
                @(require '../main/html/search/user.php');
                $base->requireHtmlFrame($html, true, true);
                break;
        }
    }
} else {
    header('location:' . site_url);
}
