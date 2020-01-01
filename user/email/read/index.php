<?php
@(require '../../../config.php');
$page_title = '邮件阅读';
$root_path = '../../../';
@(require '../../../main/php/base.php');
@(require '../../../main/php/user.php');
@(require '../../../main/php/string_util.php');
@(require '../../../main/html/failed_module.php');
if ($base_user->islogin()) {
    if (strlen($_SERVER['QUERY_STRING']) > 0) {
        $mail_pre = $_SERVER['QUERY_STRING'];
        $mail_object_query = $base_sql->queryWhereData($base_sql->table_usermail, "`id`='" . addslashes($mail_pre) . "' AND `uid`='" . addslashes($base_user->get_loginuid()) . "'");
        if ($mail_object_query->num_rows > 0) {
            $mail_obj = $mail_object_query->fetch_object();
            $mail_title_pre = $mail_obj->title;
            $mail_content_pre = $mail_obj->content;
            $mail_send_pre = $mail_obj->send_uid;
            $mail_read_pre = $mail_obj->read;
            $mail_time_pre = $mail_obj->ctime;
            // 设为已读状态
            if ($mail_read_pre == "0") {
                $base_user->set_mail_read($mail_pre);
            }
            // 渲染邮件
            @(require '../../../main/html/user_mail_content.php');
            $base->requireHtmlFrame($html, true, true);
        } else {
            $html .= (new failedModule())->create('邮件打开失败', '呜呜呜... 邮件派送员打瞌睡了，稍后重试吧~');
            $base->requireHtmlFrame($html, true, true);
        }
    } else {
        header('location:' . site_url);
    }
} else {
    header('location:' . site_url);
}
