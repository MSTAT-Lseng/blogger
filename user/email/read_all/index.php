<?php
@(require '../../../config.php');
$page_title = '全部已读';
$root_path = '../../../';
@(require '../../../main/php/base.php');
@(require '../../../main/php/user.php');
@(require '../../../main/php/string_util.php');
@(require '../../../main/html/failed_module.php');
if ($base_user->islogin()) {
    if ($base_user->set_mail_allread($base_user->get_loginuid())) {
        @(require '../../../main/html/prompt_module.php');
        $html .= (new PromptModule())->create('处理成功', '全部邮件已经设为已读状态。');
        $base->requireHtmlFrame($html, true, true);
    } else {
        $html .= (new failedModule())->create('设置失败', '邮箱管理员未能成功将全部邮件设为已读，或您的邮箱没有未读状态的邮件。');
        $base->requireHtmlFrame($html, true, true);
    }
} else {
    header('location:' . site_url);
}
