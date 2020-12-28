<?php
$new_thread_obj = $base_sql->queryData($base_sql->table_forum, "ORDER BY `" . $base_sql->table_forum . "`.`id` DESC LIMIT 0, 9");
$new_thread_dark = "#fff";
$forumurl = forum_url;
$siteurl = site_url;
if ($new_thread_obj->num_rows > 0) {
    $html .= "\n<ul class=\"mdui-list\">\n";
    while ($a = $new_thread_obj->fetch_assoc()) {
        $local_pre_tid = $a['id'];
        $local_pre_uid = $a['uid'];
        $local_pre_image = $a['image'];
        if ($local_pre_image == '') {
            $local_pre_image = 'default';
            $local_pre_image = site_url . 'main/img/article_image_null.png';
        }
        $local_pre_user = $base_user->user_info_array($local_pre_uid);
        $local_pre_name = $base_user->format_userinfo('name', $local_pre_user['name']);
        $local_pre_title = $base_forum->getThreadContent($local_pre_tid)['title'];
        $html .= <<<HTML
<li class="mdui-list-item mdui-ripple">
<div class="mdui-list-item-avatar" style="overflow: hidden"><a href="{$forumurl}?tid={$local_pre_tid}"><img src="{$local_pre_image}" style="width: 60px; border-radius: 0"></a></div>
<div class="mdui-list-item-content">
<div class="mdui-list-item-title"><a href="{$forumurl}?tid={$local_pre_tid}">{$local_pre_title}</a></div>
<div class="mdui-list-item-text mdui-list-item-one-line"><span class="mdui-text-color-theme-text"><a href="{$siteurl}user/?{$local_pre_uid}">{$local_pre_name}</a></span></div>
</div>
</li>
<li class="mdui-divider-inset mdui-m-y-0"></li>
HTML;
        if ($new_thread_dark == "#fff") {
            $new_thread_dark = "#f7f7f7";
        } else {
            $new_thread_dark = "#fff";
        }
    }
    $html .= "</ul>\n<div class=\"mainfocus_hr\"></div>\n";
} else {
    $html .= "<span class=\"mainfocus_grey\">全站还没有发布的文章，<a href=\"{$forumurl}create\">点击发帖</a>。</span>\n";
}
