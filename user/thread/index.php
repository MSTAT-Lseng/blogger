<?php
@(require '../../config.php');
$page_title = '社区帖子 - ' . site_name_cn;
$root_path = '../../';
@(require '../../main/php/base.php');
@(require '../../main/php/user.php');
@(require '../../main/php/forum.php');
@(require '../../main/php/string_util.php');
@(require '../../main/html/failed_module.php');
if (strlen($_SERVER['QUERY_STRING']) > 0) {
    if ($base_user->uid_exixts($_SERVER['QUERY_STRING'])) {
        $uid_pre = $_SERVER['QUERY_STRING'];
        $user_options_select_thread = '';
        $doc_type = 'thread';
        @(require '../../main/html/user_main.php');
        $base->requireHtmlFrame($html, true, true);
    } else {
        $html .= (new failedModule())->create('提示', '呜呜呜... 我们没有在数据库中找到该用户');
        $base->requireHtmlFrame($html, true, true);
    }
} else {
    $html .= (new failedModule())->create('提示', '呜呜呜... 我们没有在数据库中找到该用户');
    $base->requireHtmlFrame($html, true, true);
}
