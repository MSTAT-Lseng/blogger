<?php
@(require '../../config.php');
$page_title = "删除帖子";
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
            /* 是否可以删除
             * 条件1：帖子是用户自己发表的
             * 条件2：管理员或站长
             * 以上两个条件其中一项满足就可删除
             */
            if ($pre_thread_uid == $pre_uid || (int) $pre_level > 11) {
                // 是否是确认操作
                if (isset($_POST['delete_argument'])) {
                    if ($base_forum->delete_thread($pre_tid)) {
                        $html .= (new PromptModule())->create('帖子删除成功', '已经从数据库中删除包含回复的所有帖子数据。');
                        $base->requireHtmlFrame($html, true, true);
                    } else {
                        $html .= (new failedModule())->create('提示', '删除时出现网络问题，请稍后重试~');
                        $base->requireHtmlFrame($html, true, true);
                    }
                } else {
                    $html .= (new PromptModule())->create('提示', '您确认要删除帖子吗？<br><br><form method="post" action="./?tid=' . $pre_tid . '"><input type="hidden" name="delete_argument" value="true"><input type="submit" class="button_grey_small" value="确认删除"></form>');
                    $base->requireHtmlFrame($html, true, true);
                }
            } else {
                $html .= (new failedModule())->create('提示', '非常抱歉，您没有权限删除本帖子...');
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
