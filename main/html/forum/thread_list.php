<?php
$html .= <<<HTML
<div class="forum_banner">
<div class="forum_banner_body">
<h2>Blogger 社区板块</h2>
<span>技术交流、兴趣探讨、水贴闲聊。</span>
</div>
</div>
<div class="forum_list_body">
<div class="forum_banner_second">
<div class="forum_banner_second_body">
<h3>帖子信息流<span>（<a href="./">刷新页面</a>）</span></h3>
</div>
</div>
<div class="forum_list_frame">
<div class="forum_list_content">
<!-- Forum Thread List -->
<div class="x_left">

HTML;
if (isset($_GET['p'])) {
    $query_page = (int) $_GET['p'];
} else {
    $query_page = 0;
}
if ($query_page < 1) {
    $query_page = 1;
}
if ($query_page == 1) {
    $query_item_start = 0;
    $query_item_end = 25;
} else {
    $query_item_start = ($query_page - 1) * 25;
    $query_item_end = $query_item_start + 25;
}
$list_num = 0;
$last_page = $query_page - 1;
$next_page = $query_page + 1;
$all_page = ceil($base_forum->getNewThreadId() / 25);
$list_obj = $base_sql->queryData($base_sql->table_forum, "ORDER BY `{$base_sql->table_forum}`.`id` DESC LIMIT " . addslashes($query_item_start) . ", " . addslashes($query_item_end));
if ($list_obj->num_rows > 0) {
    $html .= "<ul>\n";
    while ($a = $list_obj->fetch_assoc()) {
        if ($list_num < 25) {
            $user_obj = $base_user->user_info_array($a['uid']);
            $user_avatar = $base_user->format_userinfo('avatar', $user_obj['avatar']);
            $tid_obj = $a['id'];
            $title_obj = htmlentities($a['title'], ENT_QUOTES, 'utf-8');
            $user_uid = $user_obj['uid'];
            $user_name = $base_user->format_userinfo('name', $user_obj['name']);
            $thread_date = $a['ctime'];
            $html .= <<<HTML
<li>
<div class="x_avatar"><img src="{$user_avatar}" title="用户头像"></div>
<div class="x_info">
<a href="?tid={$tid_obj}" class="x_title">{$title_obj}</a>
<span><a href="../user/?{$user_uid}">{$user_name}</a> | {$thread_date}</span>
</div>
</li>

HTML;
            $list_num = $list_num + 1;
        }
    }
    $html .= "</ul>";
} else {
    $html .= "<span class=\"forum_list_empty\">该页暂时还没有帖子</span>";
}
$html .= <<<HTML

<div class="forum_list_page_controller">
<a href="./?p={$last_page}">‹‹</a>
<form action="./" method="get">
<input type="text" name="p" value="{$query_page}" placeholder="页码">
</form>
<a href="./?p={$next_page}">››</a>
<span>（全 {$all_page} 页）</span>
</div>
</div>
<div class="x_right">
<b>欢迎来到 Blogger 社区站！</b>

HTML;
if ($base_user->islogin()) {
    $login_uid = $base_user->get_loginuid();
    $html .= <<<HTML
<br><a href="./create" class="button_grey_small" style="margin-top: 5px">发布新帖子</a>
<br><a href="../user/collect/thread/?{$login_uid}" class="button_grey_small" style="margin-top: 5px">浏览帖子收藏</a>
HTML;
} else {
    $html .= <<<HTML
<span class="forum_list_login"><a href="../user/login" class="button_grey_small">登录</a> 或 <a href="../user/register" class="button_grey_small">注册账号</a> 使用更多功能</span>
HTML;
}
$html .= <<<HTML

</div>
<div class="clear"></div>
<!-- Forum Thread List -->
</div>
</div>
</div>
HTML
;
