<?php
@(require '../../config.php');
$page_title = "回复帖子";
$root_path = "../../";
@(require '../../main/php/base.php');
@(require '../../main/php/user.php');
@(require '../../main/php/forum.php');
@(require '../../main/php/string_util.php');
@(require '../../main/html/failed_module.php');
@(require '../../main/html/prompt_module.php');
if (isset($_POST['tid'], $_POST['reply'])) {
    $pre_tid = (int) $_POST['tid'];
    $pre_reply = $_POST['reply'];
    if (isset($_POST['rid'])) {
        $pre_rid = (int) $_POST['rid'];
    } else {
        $pre_rid = "0";
    }
    $pre_reply_format = htmlentities($pre_reply, ENT_QUOTES, 'utf-8');
    $submit_failed = "呜呜呜... 传送员开小差了，请稍后重试~";
    $submit_succeed = '<a href="../?tid=' . $pre_tid . '">点击这里</a> 回到帖子。下拉查看回复。' . "\n<br><br>" . '<span>提示：回复不可以被修改或私自删除，请勿发表不良评论信息。</span>';
    if ($base_user->islogin()) {
        if ($str_util->checkLength($pre_reply, 1, 5000)) {
            if ($base_forum->tidExists($pre_tid)) {
                if ($base_user->is_locked($base_user->get_loginuid())) {
                    $html .= (new failedModule())->create('提示', '您的用户等级不允许您发布评论。');
                    $base->requireHtmlFrame($html, true, true);
                } else {
                    if ($base_forum->postNewReply($pre_tid, $base_user->get_loginuid(), $pre_rid, $pre_reply)) {
                        $html .= (new PromptModule())->create('回复成功', $submit_succeed);
                        $base->requireHtmlFrame($html, true, true);
                    } else {
                        $html .= (new failedModule())->create('提示', $submit_failed);
                        $base->requireHtmlFrame($html, true, true);
                    }
                }
            } else {
                header('location:' . site_url);
            }
        } else {
            $html .= (new failedModule())->create('提示', '没有填写回复内容或回复长度过长，提交失败。');
            $base->requireHtmlFrame($html, true, true);
        }
    } else {
        if (isset($_GET['type']) && $_GET['type'] == 'visitors' && allow_visitors_permission) {
            if ($base_forum->postNewReply($pre_tid, visitors_uid, $pre_rid, $pre_reply)) {
                $html .= (new PromptModule())->create('回复成功', $submit_succeed);
                $base->requireHtmlFrame($html, true, true);
            } else {
                $html .= (new failedModule())->create('提示', $submit_failed);
                $base->requireHtmlFrame($html, true, true);
            }
        } else {
            if (allow_visitors_permission) {
                @(require '../../main/html/forum/nologin_reply.php');
                $base->requireHtmlFrame($html, true, true);
            } else {
                header('location:' . site_url . 'user/login');
            }
        }
    }
} else {
    header('location:' . site_url . 'user/login');
}
