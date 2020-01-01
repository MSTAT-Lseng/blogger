<?php
$pre_preview_topic_obj = $base_sql->queryWhereData($base_sql->table_topic, "`uid`='" . addslashes($uid_pre) . "'", "ORDER BY `{$base_sql->table_topic}`.`id` DESC LIMIT 0, 5");
if ($pre_preview_topic_obj->num_rows > 0) {
    $html .= "<div class=\"user_main_preview_topic user_main_preview_topic_dark\">";
    while ($a = $pre_preview_topic_obj->fetch_assoc()) {
        $pre_preview_topic_name = htmlentities($a['name'], ENT_QUOTES, 'utf-8');
        $pre_preview_topic_avatar = $base_topic->formatAvatar($a['avatar']);
        $pre_preview_topic_id = $a['id'];
        $html .= <<<HTML
<div class="x_item">
<a href="../topic/?hid={$pre_preview_topic_id}">
<img src="{$pre_preview_topic_avatar}">
<h3>{$pre_preview_topic_name}</h3>
</a>
</div>
HTML;
    }
    $html .= "</div>\n<div style=\"text-align: right; margin-top: 5px; padding-top: 5px\"><a href=\"{$user_options_topic}\">查看全部 ››</a></div>";
} else {
    $html .= "<span class=\"forum_user_preview_empty\">该用户还没有创建过话题</span>";
}
