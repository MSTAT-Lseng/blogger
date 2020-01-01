<?php
$user_thread_obj = $base_sql->queryWhereData($base_sql->table_vbaike, "`uid`='" . $user_uid . "'", "ORDER BY `" . $base_sql->table_vbaike . "`.`id` DESC");
$html .= <<<HTML

<div class="user_main_thread">
<div class="user_main_thread_left">
<h2>微百科条目</h2>
<div class="topic_type_browse">

HTML;
if ($user_thread_obj->num_rows > 0) {
    $pre_load_dark = "#f7f7f7";
    while ($a = $user_thread_obj->fetch_assoc()) {
        $pre_load_id = $a['id'];
        $pre_load_title = htmlentities($a['name'], ENT_QUOTES, 'utf-8');
        $pre_load_sign = htmlentities($str_util->cut_str($a['content'], 80, true), ENT_QUOTES, 'utf-8');
        $pre_load_date = $a['ctime'];
        $pre_load_avatar = $base_vbaike->formatVbaikeAvatar($a['avatar']);
        $html .= <<<HTML
<ul class="x_ul" style="background: {$pre_load_dark}">
<li style="border-bottom: 0">
<div class="x_left">
<img src="{$pre_load_avatar}">
</div>
<div class="x_right">
<h3><a href="../../vbaike/?bid={$pre_load_id}">{$pre_load_title}</a></h3>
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
    $html .= "<div class=\"user_main_thread_empty\">该用户还没有创建过微百科条目</div>\n<style type=\"text/css\">";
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
<a href="{$user_options_vbaike}">{$user_options_vbaike}</a>
</div>
</div>
<div class="clear"></div>
</div>
<script type="text/javascript">document.title = "{$plain_user_name}的微百科";</script>
HTML
;
