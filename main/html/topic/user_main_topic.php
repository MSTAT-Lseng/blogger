<?php
$user_thread_obj = $base_sql->queryWhereData($base_sql->table_topic, "`uid`='" . $user_uid . "'", "ORDER BY `" . $base_sql->table_topic . "`.`id` DESC");
$html .= <<<HTML

<div class="user_main_thread">
<div class="user_main_thread_left">
<h2>话题订阅</h2>
<div class="topic_type_browse">

HTML;
if ($user_thread_obj->num_rows > 0) {
    $pre_load_dark = "#f7f7f7";
    while ($a = $user_thread_obj->fetch_assoc()) {
        $pre_load_id = $a['id'];
        $pre_load_title = htmlentities($a['name'], ENT_QUOTES, 'utf-8');
        $pre_load_sign = htmlentities($a['sign'], ENT_QUOTES, 'utf-8');
        $pre_load_date = $a['ctime'];
        $pre_load_avatar = $base_topic->formatAvatar($a['avatar']);
        $html .= <<<HTML
<ul class="x_ul" style="background: {$pre_load_dark}">
<li style="border-bottom: 0">
<div class="x_left">
<img src="{$pre_load_avatar}">
</div>
<div class="x_right">
<h3><a href="../../topic/?hid={$pre_load_id}">{$pre_load_title}</a></h3>
<span class="x_date">{$pre_load_date}</span>
<span class="x_sign">{$pre_load_sign}</span>
</div>
</li>
</ul>
HTML;
        if ($pre_load_dark == "#f7f7f7") {
            $pre_load_dark = "#fff";
        } else {
            $pre_load_dark = "#f7f7f7";
        }
    }
} else {
    $html .= "<div class=\"user_main_thread_empty\">该用户还没有创建过话题</div>\n<style type=\"text/css\">";
}
$html .= <<<HTML

<style type="text/css">
.topic_type_browse { padding: 0; padding-top: 15px }
</style>
</div>
</div>
<div class="user_main_thread_right">
<div class="menu_inner user_main_preview_right_link">
<span>页面固定链接：<br></span>
<a href="{$user_options_topic}">{$user_options_topic}</a>
</div>
</div>
<div class="clear"></div>
</div>
<script type="text/javascript">document.title = "{$plain_user_name}的话题订阅";</script>
HTML
;
