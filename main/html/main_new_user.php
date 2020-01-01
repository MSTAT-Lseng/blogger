<?php
$siteurl = site_url;
$new_user_data = $base_sql->queryData($base_sql->table_user, "ORDER BY `" . $base_sql->table_user . "`.`uid` DESC LIMIT 0, 5");
$new_user_dark = "#fff";
if ($new_user_data->num_rows > 0) {
    $html .= "<ul class=\"mainfocus_new_user\">\n";
    while ($a = $new_user_data->fetch_assoc()) {
        $new_user_array = $base_user->user_info_array($a['uid']);
        $new_user_avatar = $base_user->format_userinfo('avatar', $new_user_array['avatar']);
        $new_user_name = $base_user->format_userinfo('name', $new_user_array['name']);
        $new_user_uid = $new_user_array['uid'];
        $new_user_ctime = mb_substr($new_user_array['ctime'], 11);
        $html .= <<<HTML
<li style="background: {$new_user_dark}">
<a href="{$siteurl}user?{$new_user_uid}">
<div class="x_left"><img src="{$new_user_avatar}"></div>
<div class="x_right">
<h3>{$new_user_name}</h3>
<span>UID：{$new_user_uid} / 注册时间：{$new_user_ctime}</span>
</div>
</a>
</li>
HTML;
        if ($new_user_dark == "#fff") {
            $new_user_dark = "#f7f7f7";
        } else {
            $new_user_dark = "#fff";
        }
    }
    $html .= "\n<div class=\"mainfocus_hr\"></div>\n</ul>";
} else {
    $html .= <<<HTML
<span class="mainfocus_grey">全站还没有注册的用户，<a href="{$siteurl}user/register">立即注册</a>。</span>

HTML;
}
