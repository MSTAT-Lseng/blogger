<?php
@(require '../../config.php');
$page_title = "发布新帖子";
$root_path = "../../";
@(require '../../main/php/base.php');
@(require '../../main/php/user.php');
@(require '../../main/php/forum.php');
@(require '../../main/php/string_util.php');
@(require '../../main/html/failed_module.php');
if ($base_user->islogin()) {
    // 是否是提交请求
    if (isset($_POST['title'], $_POST['content'])) {
        $pre_title = $_POST['title'];
        $pre_content = $_POST['content'];
        // 长度是否符合规范
        if ($str_util->checkLength($pre_title, 1, 80) && $str_util->checkLength($pre_content, 1, 5500000)) {
            // 检查用户是否在黑名单中
            if ($base_user->is_locked($base_user->get_loginuid())) {
                $html .= (new failedModule())->create('提示', '呜呜呜... 您当前的用户等级不允许您发帖子');
                $base->requireHtmlFrame($html, true, true);
            } else {
                if ($base_forum->postThread($base_user->get_loginuid(), $pre_title, $pre_content)) {
                    $pre_userlevel = (int) $base_user->user_info_array($base_user->get_loginuid())['level'];
                    if ($pre_userlevel < 12 && $pre_userlevel > 0) {
                        $base_forum->updateUserLevel($base_user->get_loginuid());
                    }
                    header('location:' . site_url . "forum/?tid=" . $base_forum->getNewThreadId());
                } else {
                    $html .= (new failedModule())->create('提示', '发布时出现问题，请稍后重试~');
                    $base->requireHtmlFrame($html, true, true);
                }
            }
        } else {
            $html .= (new failedModule())->create('提示', '提交的信息过长或过短，请重新检查字符长度~');
            $base->requireHtmlFrame($html, true, true);
        }
    } else {
        @(require '../../main/html/plugin/editor_extra_frame.php');
        @(require '../../main/html/forum/create_thread.php');
        $base->requireHtmlFrame($html, true, true);
    }
} else {
    header('location:' . site_url);
}
