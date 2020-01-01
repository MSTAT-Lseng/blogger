<?php
@(require '../../../config.php');
$page_title = '清空邮箱';
$root_path = '../../../';
@(require '../../../main/php/base.php');
@(require '../../../main/php/user.php');
@(require '../../../main/php/string_util.php');
@(require '../../../main/html/failed_module.php');
if ($base_user->islogin()) {
    if ($base_user->delete_user_allmail($base_user->get_loginuid())) {
        @(require '../../../main/html/prompt_module.php');
        $html .= (new PromptModule())->create('处理成功', '您的邮箱已经被清空。');
        $base->requireHtmlFrame($html, true, true);
    } else {
        $html .= (new failedModule())->create('清空失败', '邮箱管理员未能清空邮箱，或您的邮箱没有邮件。');
        $base->requireHtmlFrame($html, true, true);
    }
} else {
    header('location:' . site_url);
}
