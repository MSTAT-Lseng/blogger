<?php
$html .= <<<HTML
<div class="forum_banner">
<div class="mdui-container page_container">
<h1>萌新的博客小屋</h1>
<span>聞こえてるかい yeah 君を呼ぶ声，僕らが失った夢・希望はここにある。</span>
</div>
</div>
<div class="mdui-container">
<div class="mdui-typo">
<h2>所有文章</h2>
<br>
</div>

<!-- Forum Thread List -->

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
    while ($a = $list_obj->fetch_assoc()) {
        if ($list_num < 25) {
            $user_obj = $base_user->user_info_array($a['uid']);
            $user_avatar = $base_user->format_userinfo('avatar', $user_obj['avatar']);
            $tid_obj = $a['id'];
            $title_obj = htmlentities($a['title'], ENT_QUOTES, 'utf-8');
            $user_uid = $user_obj['uid'];
            $user_sign = $base_user->format_userinfo('sign', $user_obj['sign']);
            $user_name = $base_user->format_userinfo('name', $user_obj['name']);
            $thread_date = date('Y-m-d', strtotime($a['ctime']));
            $thread_image_data = $a['image'];
            if ($thread_image_data == '') {
                $thread_image = site_url . 'main/img/article_image_null.png';
            } else {
                $thread_image = htmlentities($thread_image_data, ENT_QUOTES, 'utf-8');
            }
            $thread_item_preview_data = $str_util->del_bbcode_format($a['content']);
            $thread_item_preview = htmlentities($str_util->cut_str($thread_item_preview_data, 150, true), ENT_QUOTES, 'utf-8');
            $html .= <<<HTML
<div class="mdui-card forum_list_card">
<div class="mdui-card-header">
<a href="../user/?{$user_uid}" style="color: #252525">
<img class="mdui-card-header-avatar" src="{$user_avatar}"/>
<div class="mdui-card-header-title">{$user_name}</div>
<div class="mdui-card-header-subtitle">{$user_sign}</div>
</a>
</div>
<div class="mdui-card-media">
<img src="{$thread_image}"/>
<div class="mdui-card-menu">
</div>
</div>
<div class="mdui-card-primary" style="padding-bottom: 0">
<div class="mdui-card-primary-title"><a href="?tid={$tid_obj}" style="color: #252525">{$title_obj}</a></div>
<div class="mdui-card-primary-subtitle">文章 发表于 {$thread_date}</div>
</div>
<div class="mdui-card-content">{$thread_item_preview}</div>
<div class="mdui-card-actions" style="text-align: right">
<a class="mdui-btn mdui-ripple" href="?tid={$tid_obj}" style="color: #37474f">查看 ››</a>
</div>
</div>

HTML;
            $list_num = $list_num + 1;
        }
    }
} else {
    $html .= "<span>该页暂时还没有文章。</span>";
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

HTML;
if ($base_user->islogin()) {
    $login_uid = $base_user->get_loginuid();
    $html .= <<<HTML
<div class="mdui-typo">
<br><a href="./create" class="button_grey_small" style="margin-top: 5px">发布新文章</a>
<br><a href="../user/collect/thread/?{$login_uid}" class="button_grey_small" style="margin-top: 5px">浏览文章收藏</a>
</div>
HTML;
}
$html .= <<<HTML

<!-- Forum Thread List -->
</div>
HTML
;
