<?php
$new_thread_obj = $base_sql->queryData($base_sql->table_forum, "ORDER BY `" . $base_sql->table_forum . "`.`id` DESC LIMIT 0, 5");
$new_thread_dark = "#fff";
$forumurl = forum_url;
$siteurl = site_url;
if ($new_thread_obj->num_rows > 0) {
    $html .= "\n<ul class=\"forum_newlist\">\n";
    while ($a = $new_thread_obj->fetch_assoc()) {
        $local_pre_tid = $a['id'];
        $local_pre_uid = $a['uid'];
        $local_pre_user = $base_user->user_info_array($local_pre_uid);
        $local_pre_name = $base_user->format_userinfo('name', $local_pre_user['name']);
        $local_pre_avatar = $base_user->format_userinfo('avatar', $local_pre_user['avatar']);
        $local_pre_title = $base_forum->getThreadContent($local_pre_tid)['title'];
        $html .= <<<HTML
<li style="background: {$new_thread_dark}">
<div class="x_avatar">
<img src="{$local_pre_avatar}" title="用户头像">
</div>
<div class="x_info">
<a href="{$siteurl}user/?{$local_pre_uid}" class="x_title">{$local_pre_name}</a>
<a href="{$forumurl}?tid={$local_pre_tid}" class="x_content">{$local_pre_title}</a>
</div>
</li>

HTML;
        if ($new_thread_dark == "#fff") {
            $new_thread_dark = "#f7f7f7";
        } else {
            $new_thread_dark = "#fff";
        }
    }
    $html .= "</ul>\n<div class=\"mainfocus_hr\"></div>\n";
} else {
    $html .= "<span class=\"mainfocus_grey\">全站还没有发布的帖子，<a href=\"{$forumurl}create\">点击发帖</a>。</span>\n";
}
