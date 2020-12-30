<?php
$user_thread_obj = $base_sql->queryWhereData($base_sql->table_forum, "`uid`='" . $user_uid . "'", "ORDER BY `" . $base_sql->table_forum . "`.`id` DESC");
$html .= <<<HTML

<div class="user_main_thread">
<div class="user_main_thread_left">
<h2>博客文章</h2>

HTML;
if ($user_thread_obj->num_rows > 0) {
    $html .= "<ul>\n";
    $pre_bgcolor = "#f7f7f7";
    while ($a = $user_thread_obj->fetch_assoc()) {
        $pre_tid = $a['id'];
        $pre_date = $a['ctime'];
        $pre_title = htmlentities($a['title'], ENT_QUOTES, 'utf-8');
        $pre_title = str_replace(" ", "&nbsp;", $pre_title);
        $html .= <<<HTML
<li style="background: {$pre_bgcolor}">
<h3><a href="../../forum/?tid={$pre_tid}">{$pre_title}</a></h3>
<span>{$pre_date}（TID：{$pre_tid}）</span>
</li>

HTML;
        if ($pre_bgcolor == "#f7f7f7") {
            $pre_bgcolor = "#fff";
        } else {
            $pre_bgcolor = "#f7f7f7";
        }
    }
    $html .= "</ul>\n";
} else {
    $html .= "<div class=\"user_main_thread_empty\">该用户还没有发布过文章</div>\n";
}
$html .= <<<HTML

</div>
<div class="user_main_thread_right">
<div class="menu_inner user_main_preview_right_link">
<span>页面固定链接：<br></span>
<a href="{$user_options_thread}">{$user_options_thread}</a>
</div>
</div>
<div class="clear"></div>
</div>
<script type="text/javascript">document.title = "{$plain_user_name}的文章";</script>
HTML
;
