<?php
@(require '../../config.php');
$page_title = site_name_cn . " API文档";
$root_path = "../../";
@(require '../../main/php/base.php');
@(require '../../main/php/user.php');
@(require '../../main/php/forum.php');
@(require '../../main/php/string_util.php');
@(require '../../main/html/failed_module.php');
@(require '../../main/plugin/jBBCode/jBBCode/Parser.php');
@(require '../../main/php/bbcode.php');
if (isset($_GET['type'])) {
    if ($_GET['type'] == "latestTid") {
        @(require '../../main/php/api/get_forum_list.php');
        $json_array = array('latestTid' => get_latest_tid($base_forum));
        $json = json_encode($json_array);
        header('Content-Type:application/json; charset=utf-8');
        echo $json;
    } else {
        if ($_GET['type'] == "threadList") {
            // code...
        } else {
        }
    }
} else {
    @(require '../../main/html/api/get_forum_list.php');
    $base->requireHtmlFrame($html, true, true);
}
