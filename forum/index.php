<?php
@(require '../config.php');
$root_path = "../";
@(require '../main/php/base.php');
@(require '../main/php/user.php');
@(require '../main/php/forum.php');
@(require '../main/php/string_util.php');
@(require '../main/html/failed_module.php');
@(require '../main/plugin/jBBCode/jBBCode/Parser.php');
@(require '../main/php/bbcode.php');
@(require '../main/php/versionmgr.php');
$version_is_updated = $versionmgr->checkIsUpdated();
// 判断是否进行了版本更新，如果更新则提示清除缓存。
if ($version_is_updated) {
    $html .= <<<HTML
<script type="text/javascript">\$(function(){f_display_updateTips()});</script>
HTML;
}
// 是否是浏览文章请求
if (isset($_GET['tid'])) {
    $pre_tid = $_GET['tid'];
    // 文章TID是否存在
    if ($base_forum->tidExists($pre_tid)) {
        $pre_thread = $base_forum->getThreadContent($pre_tid);
        // 文章信息实例化
        $pre_uid = $pre_thread['uid'];
        $pre_title = $pre_thread['title'];
        $pre_content = $pre_thread['content'];
        $pre_rank = $pre_thread['rank'];
        $pre_ctime = $pre_thread['ctime'];
        $pre_locked = $pre_thread['locked'];
        $pre_art_image = $pre_thread['image'];
        // 发帖人信息实例化
        $pre_thread_user = $base_user->user_info_array($pre_uid);
        // 文章是否被锁定
        if ($base_forum->threadIsLocked($pre_locked)) {
            $html .= (new failedModule())->create('提示', '呜呜呜... 文章被锁定无法查看');
            $base->requireHtmlFrame($html, true, true);
        } else {
            @(require '../main/html/plugin/editor_extra_frame.php');
            @(require '../main/html/plugin/share_view.php');
            @(require '../main/html/forum/view_thread.php');
            $base->requireHtmlFrame_V2($html, true, true);
        }
    } else {
        $html .= (new failedModule())->create('提示', '呜呜呜... 我们没有在数据库中找到该文章');
        $base->requireHtmlFrame($html, true, true);
    }
} else {
    @(require '../main/html/forum/thread_list.php');
    $base->requireHtmlFrame_V2($html, true, true);
}
