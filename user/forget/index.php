<?php
@(require '../../config.php');
$page_title = '重设密码 - ' . site_name_cn;
$root_path = '../../';
@(require '../../main/php/base.php');
@(require '../../main/php/user.php');
@(require '../../main/php/string_util.php');
@(require '../../main/html/failed_module.php');
// 用户是否已经登录
if ($base_user->islogin()) {
    header('location: ' . site_url);
} else {
    // 是否是重设请求
    if (isset($_GET['token']) && $_GET['token'] != '') {
        $query_key = $_GET['token'];
        // 判断是否存在key
        if ($base_user->forgetkey_exixts_token($query_key)) {
            // 是否是最终提交操作
            if (isset($_POST['mail_repeat'], $_POST['new_password'])) {
                $query_repeat_email = $_POST['mail_repeat'];
                $query_new_pwd = $_POST['new_password'];
                if ($base_user->postForget($query_repeat_email, $query_new_pwd, $query_key)) {
                    header('location:' . site_url . 'user/login');
                } else {
                    $html .= (new failedModule())->create('送信出错', '呜呜呜.. 更新密码时出错了...请稍后重试。');
                    $base->requireHtmlFrame($html, true, true);
                }
            } else {
                @(require '../../main/html/user_forget_panel.php');
                $base->requireHtmlFrame($html, true, true);
            }
        } else {
            $html .= (new failedModule())->create('送信出错', '呜呜呜.. 重置密钥已过期或未找到...');
            $base->requireHtmlFrame($html, true, true);
        }
    } else {
        // 是否是提交请求
        if (isset($_POST['email'])) {
            $query_mail = $_POST['email'];
            // 首先在数据库中查询是否有此邮箱记录
            if ($base_user->isExistsMail($query_mail)) {
                @(require '../../main/php/mail.php');
                // 提交送信请求
                $forget_key = $base_user->post_forget_key($query_mail);
                if ((new baseSmtpMail())->sendMail(site_name_cn, $query_mail, '重置 ' . site_name_en . ' 账户密码', '您好！请您点击链接进行密码重置：<a href="' . site_url . 'data/?module=forget&key=' . $forget_key . '">' . site_url . 'data/?module=forget&key=' . $forget_key . '</a> 。请勿将此链接分享给他人。如果您没有提交此请求可忽略本邮件。') === true) {
                    @(require '../../main/html/user_forget_send.php');
                    $base->requireHtmlFrame($html, true, true);
                } else {
                    $html .= (new failedModule())->create('送信出错', '呜呜呜.. 后台处理邮件时发生异常！请稍后重试...');
                    $base->requireHtmlFrame($html, true, true);
                }
            } else {
                $html .= (new failedModule())->create('送信出错', '呜呜呜.. 数据库中没有该邮箱所属的账户，请检查邮箱是否正确！');
                $base->requireHtmlFrame($html, true, true);
            }
        } else {
            @(require '../../main/html/user_forget_main.php');
            $base->requireHtmlFrame($html, true, true);
        }
    }
}
