<?php
$custom_banner_title = "萌新的博客小屋";
$custom_banner_subtitle = "聞こえてるかい yeah 君を呼ぶ声，僕らが失った夢・希望はここにある。";
if (!isset($custom_banner_title)) {
    $custom_banner_title = "Blogger 博客板块";
}
if (!isset($custom_banner_subtitle)) {
    $custom_banner_subtitle = "技术交流、兴趣探讨、个人展示。";
}
$html .= <<<HTML
<div class="forum_fast_explorer_bar">
快速跳转：
<a href="../topic/"> <img src="../main/img/explorer_bar_topic.png" alt="icon"> 话题订阅</a>
<a href="../?show_module=yes"><img src="../main/img/explorer_bar_preview.png" alt="icon"> 预览</a>
<a href="../vbaike/"><img src="../main/img/explorer_bar_vbaike.png" alt="icon"> 微百科</a>
</div>
<div class="forum_banner">
<div class="forum_banner_body">
<h2>{$custom_banner_title}</h2>
<span>{$custom_banner_subtitle}</span>
</div>
</div>
<div class="forum_list_body">
<div class="forum_banner_second">
<div class="forum_banner_second_body">
<h3>所有文章<span>（<a href="./">刷新页面</a>）</span></h3>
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
            $thread_date = date('Y-m-d', strtotime($a['ctime']));
            $thread_image_data = $a['image'];
            if ($thread_image_data == '') {
                $thread_image = site_url . 'main/img/article_image_null.png';
            } else {
                $thread_image = htmlentities($thread_image_data, ENT_QUOTES, 'utf-8');
            }
            $thread_item_preview = htmlentities($str_util->cut_str($a['content'], 150, true), ENT_QUOTES, 'utf-8');
            $html .= <<<HTML
<li>
<div class="x_image_v2">
<img src="{$thread_image}" alt="条目头图">
</div>
<div class="x_detail_v2">
<div class="x_title_v2">
<a href="?tid={$tid_obj}"><h2>{$title_obj}</h2></a>
</div>
<div class="x_content_preview_v2">
{$thread_item_preview} <a href="?tid={$tid_obj}">查看全文 ››</a>
</div>
<div class="x_avatar_v2">
<img src="{$user_avatar}" alt="用户头像">
<span><a href="../user/?{$user_uid}">{$user_name}</a> on {$thread_date}</span>
</div>
</div>
</li>

HTML;
            $list_num = $list_num + 1;
        }
    }
    $html .= "</ul>";
} else {
    $html .= "<span class=\"forum_list_empty\">该页暂时还没有文章</span>";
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
<b>欢迎来到 Blogger 博客站！</b>

HTML;
if ($base_user->islogin()) {
    $login_uid = $base_user->get_loginuid();
    $html .= <<<HTML
<br><a href="./create" class="button_grey_small" style="margin-top: 5px">发布新文章</a>
<br><a href="../user/collect/thread/?{$login_uid}" class="button_grey_small" style="margin-top: 5px">浏览文章收藏</a>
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
