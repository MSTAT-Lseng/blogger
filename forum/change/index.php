<?php
@(require '../../config.php');
$page_title = "修改文章 - " . site_name_cn;
$root_path = "../../";
@(require '../../main/php/base.php');
@(require '../../main/php/user.php');
@(require '../../main/php/forum.php');
@(require '../../main/php/collect.php');
@(require '../../main/php/string_util.php');
@(require '../../main/html/failed_module.php');
@(require '../../main/html/prompt_module.php');
// 是否传递参数
if (isset($_GET['tid'])) {
    $pre_tid = $_GET['tid'];
    // 用户是否登录
    if ($base_user->islogin()) {
        $pre_uid = $base_user->get_loginuid();
        $pre_level = $base_user->format_userinfo('level', $base_user->user_info_array($pre_uid)['level']);
        // 是否存在TID
        if ($base_forum->tidExists($pre_tid)) {
            $pre_thread_uid = $base_forum->getThreadContent($pre_tid)['uid'];
            /* 是否可以更改
             * 条件1：文章是用户自己发表的
             * 条件2：管理员或站长
             * 以上两个条件其中一项满足就可更改
             */
            if ($pre_thread_uid == $pre_uid || (int) $pre_level > 11) {
                // 是否是确认操作
                if (isset($_POST['content'])) {
                    // 修改操作
                    if ($base_forum->changeThread($pre_tid, $_POST['content'], $_POST['art_image'])) {
                        header('location:' . forum_url . '?tid=' . $pre_tid);
                    } else {
                        $html .= (new failedModule())->create('提示', '非常抱歉，更新内容时出现网络问题，请稍后重试...');
                        $base->requireHtmlFrame($html, true, true);
                    }
                } else {
                    @(require '../../main/html/plugin/editor_extra_frame.php');
                    @(require '../../main/html/forum/change_thread.php');
                    $base->requireHtmlFrame($html, true, true);
                }
            } else {
                $html .= (new failedModule())->create('提示', '非常抱歉，您没有权限更改本文章...');
                $base->requireHtmlFrame($html, true, true);
            }
        } else {
            header('location:' . site_url);
        }
    } else {
        header('location:' . site_url . 'user/login');
    }
} else {
    header('location:' . site_url);
}
