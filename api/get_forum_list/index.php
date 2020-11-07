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
        if ($_GET['type'] == "streamIndex") {
            // 判断是否传入 tidstart、tidend
            if (isset($_GET['tidstart'], $_GET['tidend'])) {
                // 格式化 tidstart、tidend 为 int 类型
                $tidstart_param = (int) $_GET['tidstart'];
                $tidend_param = (int) $_GET['tidend'];
                // 检查 tidstart、tidend 是否为 0、检查 tidstart 是否小于 tidend、检查两个参数的间隔是否大于25
                if ($tidstart_param != 0 && $tidend_param != 0 && $tidstart_param < $tidend_param && $tidend_param - $tidstart_param < 26) {
                    // 引入配置
                    @(require '../../main/php/api/get_forum_list.php');
                    $stream_json = getStreamObject($tidstart_param, $tidend_param, $base_sql, $json_content_object, $stream_json_object);
                    header('Content-Type:application/json; charset=utf-8');
                    echo $stream_json;
                }
            } else {
            }
        }
    }
} else {
    @(require '../../main/html/api/get_forum_list.php');
    $base->requireHtmlFrame($html, true, true);
}
