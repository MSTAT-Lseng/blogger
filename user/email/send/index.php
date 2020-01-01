<?php
@(require '../../../config.php');
$page_title = '发件箱';
$root_path = '../../../';
@(require '../../../main/php/base.php');
@(require '../../../main/php/user.php');
@(require '../../../main/php/string_util.php');
@(require '../../../main/html/failed_module.php');
// 是否已经登录
if ($base_user->islogin()) {
    $mail_object = $base_sql->queryWhereData($base_sql->table_usermail, "`send_uid`='" . addslashes($base_user->get_loginuid()) . "'", "ORDER BY `" . $base_sql->table_usermail . "`.`id` DESC");
    if ($mail_object->num_rows > 0) {
        @(require '../../../main/html/email_send_controller.php');
        $base->requireHtmlFrame($html, true, true);
    } else {
        @(require '../../../main/html/mail_send_empty.php');
        $base->requireHtmlFrame($html, true, true);
    }
} else {
    header('location: ' . site_url);
}
