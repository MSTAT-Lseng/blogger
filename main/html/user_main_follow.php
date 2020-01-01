<?php
$html .= "\n<div class=\"user_main_friends_frame\">\n";
$user_follow_query = $base_sql->queryWhereData($base_sql->table_usercollect, "`uid`='" . addslashes($uid_pre) . "'");
if ($user_follow_query->num_rows > 0) {
    $html .= "<ul>\n";
    while ($a = $user_follow_query->fetch_assoc()) {
        $follow_query_obj = $base_user->user_info_array($a['collect_uid']);
        $html .= "<li><a href=\"../?" . $a['collect_uid'] . "\">\r\n<div class=\"fleft\"><img src=\"" . $base_user->format_userinfo('avatar', $follow_query_obj['avatar']) . "\"></div>\r\n<div class=\"fright\">\r\n<span>" . $base_user->format_userinfo('name', $follow_query_obj['name']) . "</span>\r\n<hr>\r\n<small>" . $str_util->cut_str($a['ctime'], 10) . "</small>\r\n</div>\r\n<div class=\"clear\"></div>\r\n</a></li>\n";
    }
    $html .= "</ul>\n<div class=\"clear\"></div>";
} else {
    $html .= '<span class="user_main_friends_empty">' . $user_name . ' 还没有关注任何用户</span>';
}
$html .= <<<HTML
</div>
<script type="text/javascript">document.title = "{$plain_user_name}的用户关注";</script>
HTML
;
