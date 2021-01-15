<?php
// 是否是分类请求
if (isset($_GET['type'])) {
    $type_int = (int) $_GET['type'];
    if ($type_int < 0 || $type_int > 8) {
        $html .= (new failedModule())->create('提示', '未找到请求的话题订阅分类...');
        $base->requireHtmlFrame($html, true, true);
    } else {
        @(require '../main/html/topic/type_browse.php');
        $base->requireHtmlFrame($html, true, true);
    }
} else {
    @(require '../main/html/topic/main.php');
    $base->requireHtmlFrame_V2($html, true, true);
}
