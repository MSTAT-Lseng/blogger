<?php
$pre_preview_vbaike_obj = $base_sql->queryWhereData($base_sql->table_vbaike, "`uid`='" . addslashes($uid_pre) . "'", "ORDER BY `{$base_sql->table_vbaike}`.`id` DESC LIMIT 0, 6");
if ($pre_preview_vbaike_obj->num_rows > 0) {
    $html .= "<div class=\"user_main_preview_topic user_main_preview_vbaike\">";
    while ($a = $pre_preview_vbaike_obj->fetch_assoc()) {
        $pre_preview_vbaike_name = htmlentities($a['name'], ENT_QUOTES, 'utf-8');
        $pre_preview_vbaike_avatar = $base_vbaike->formatVbaikeAvatar($a['avatar']);
        $pre_preview_vbaike_id = $a['id'];
        $html .= <<<HTML
<div class="x_item">
<a href="../vbaike/?bid={$pre_preview_vbaike_id}">
<img src="{$pre_preview_vbaike_avatar}">
<h3>{$pre_preview_vbaike_name}</h3>
</a>
</div>
HTML;
    }
    $html .= "</div>\n<div style=\"text-align: right; margin-top: 5px; padding-top: 5px; border-top: 1px dashed #ccc\"><a href=\"{$user_options_vbaike}\">查看全部 ››</a></div>";
} else {
    $html .= "<span class=\"forum_user_preview_empty\">该用户还没有创建过微百科条目</span>";
}
