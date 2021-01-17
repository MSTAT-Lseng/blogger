<?php
@(require '../../config.php');
$page_title = '发送邮件';
$root_path = '../../';
@(require '../../main/php/base.php');
@(require '../../main/php/user.php');
@(require '../../main/php/string_util.php');
@(require '../../main/html/failed_module.php');
if ($base_user->islogin()) {
    if (isset($_POST['uid'], $_POST['title'], $_POST['content'])) {
        if ($str_util->checkLength($_POST['uid'], 1, 100) && $str_util->checkLength($_POST['title'], 1, 100) && $str_util->checkLength($_POST['content'], 1, 1500)) {
            if ($base_user->uid_exixts($_POST['uid'])) {
                if ($base_user->postNewEmail($base_user->get_loginuid(), $_POST['uid'], $_POST['title'], $_POST['content'])) {
                    @(require '../../main/html/send_mail_success.php');
                    $base->requireHtmlFrame($html, true, true);
                } else {
                    $html .= (new failedModule())->create('提示', '呜呜呜... 送信员开小差了，重新提交一下吧~');
                    $base->requireHtmlFrame($html, true, true);
                }
            } else {
                $html .= (new failedModule())->create('提示', '呜呜呜... 我们没有在数据库中找到该用户');
                $base->requireHtmlFrame($html, true, true);
            }
        } else {
            $html .= (new failedModule())->create('提示', '呜呜呜... 字符串过长或没有填写，无法完成提交');
            $base->requireHtmlFrame($html, true, true);
        }
    } else {
        if (strlen($_SERVER['QUERY_STRING']) > 0) {
            if ($base_user->uid_exixts($_SERVER['QUERY_STRING'])) {
                $uid_pre = $_SERVER['QUERY_STRING'];
                @(require '../../main/html/send_mail.php');
                $base->requireHtmlFrame($html, true, true);
            } else {
                $html .= (new failedModule())->create('提示', '呜呜呜... 我们没有在数据库中找到该用户');
                $base->requireHtmlFrame($html, true, true);
            }
        } else {
            $uid_pre = '';
            @(require '../../main/html/send_mail.php');
            $base->requireHtmlFrame($html, true, true);
        }
    }
} else {
    $html .= (new failedModule())->create('提示', '呜呜呜... 您还没有登录账号');
    $base->requireHtmlFrame($html, true, true);
}
