<?php
$user_thread_preview_obj = $base_sql->queryWhereData($base_sql->table_forum, "`uid`='" . addslashes($uid_pre) . "'", "ORDER BY `" . $base_sql->table_forum . "`.`id` DESC LIMIT 0, 5");
if ($user_thread_preview_obj->num_rows > 0) {
    $preview_thread_dark = "#f7f7f7";
    $html .= "<ul class=\"forum_user_preview_list\">\n";
    while ($a = $user_thread_preview_obj->fetch_assoc()) {
        $pre_tid = $a['id'];
        $pre_title = $base_forum->getThreadContent($pre_tid)['title'];
        $html .= "<li style=\"background: " . $preview_thread_dark . "\"><a href=\"" . forum_url . "?tid=" . $pre_tid . "\">" . $pre_title . "</a></li>\n";
        if ($preview_thread_dark == "#f7f7f7") {
            $preview_thread_dark = "#fff";
        } else {
            $preview_thread_dark = "#f7f7f7";
        }
    }
    $html .= "</ul>\n<div style=\"text-align: right; margin-top: 5px\"><a href=\"{$user_options_thread}\">查看全部 ››</a></div>\n";
} else {
    $html .= "<span class=\"forum_user_preview_empty\" style=\"padding-top: 7.5px; display:inline-block\">该用户还没有发布过文章</span>";
}
