<?php
@(require '../config.php');
$page_title = site_name_cn . " 社区";
$root_path = "../";
@(require '../main/php/base.php');
@(require '../main/php/user.php');
@(require '../main/php/forum.php');
@(require '../main/php/string_util.php');
@(require '../main/html/failed_module.php');
@(require '../main/plugin/jBBCode/jBBCode/Parser.php');
@(require '../main/php/bbcode.php');
// 是否是浏览帖子请求
if (isset($_GET['tid'])) {
    $pre_tid = $_GET['tid'];
    // 帖子TID是否存在
    if ($base_forum->tidExists($pre_tid)) {
        $pre_thread = $base_forum->getThreadContent($pre_tid);
        // 帖子信息实例化
        $pre_uid = $pre_thread['uid'];
        $pre_title = $pre_thread['title'];
        $pre_content = $pre_thread['content'];
        $pre_rank = $pre_thread['rank'];
        $pre_ctime = $pre_thread['ctime'];
        $pre_locked = $pre_thread['locked'];
        // 发帖人信息实例化
        $pre_thread_user = $base_user->user_info_array($pre_uid);
        // 帖子是否被锁定
        if ($base_forum->threadIsLocked($pre_locked)) {
            $html .= (new failedModule())->create('提示', '呜呜呜... 帖子被锁定无法查看');
            $base->requireHtmlFrame($html, true, true);
        } else {
            @(require '../main/html/plugin/editor_extra_frame.php');
            @(require '../main/html/plugin/share_view.php');
            @(require '../main/html/forum/view_thread.php');
            $base->requireHtmlFrame($html, true, true);
        }
    } else {
        $html .= (new failedModule())->create('提示', '呜呜呜... 我们没有在数据库中找到该帖子');
        $base->requireHtmlFrame($html, true, true);
    }
} else {
    @(require '../main/html/forum/thread_list.php');
    $base->requireHtmlFrame($html, true, true);
}
