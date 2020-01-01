<?php
@(require '../../../config.php');
$page_title = '删除邮件';
$root_path = '../../../';
@(require '../../../main/php/base.php');
@(require '../../../main/php/user.php');
@(require '../../../main/php/string_util.php');
@(require '../../../main/html/failed_module.php');
if ($base_user->islogin()) {
    if (strlen($_SERVER['QUERY_STRING']) > 0) {
        $mail_pre = $_SERVER['QUERY_STRING'];
        $mail_obj_pre = $base_sql->queryWhereData($base_sql->table_usermail, "`id`='" . addslashes($mail_pre) . "' AND `uid`='" . addslashes($base_user->get_loginuid()) . "'");
        if ($mail_obj_pre->num_rows > 0) {
            @(require '../../../main/html/prompt_module.php');
            if ($base_user->delete_mail($mail_pre)) {
                $html .= (new PromptModule())->create('删除完毕', '建议您完全退出浏览器，防止他人通过返回页面继续浏览邮件。');
                $base->requireHtmlFrame($html, true, true);
            } else {
                $html .= (new failedModule())->create('删除邮件失败', '呜呜呜... 邮件管理员开小差了，请稍后重试~');
                $base->requireHtmlFrame($html, true, true);
            }
        } else {
            $html .= (new failedModule())->create('删除邮件失败', '呜呜呜... 您没有权限删除此邮件~');
            $base->requireHtmlFrame($html, true, true);
        }
    } else {
        header('location:' . site_url);
    }
} else {
    header('location:' . site_url);
}
