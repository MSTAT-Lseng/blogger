<?php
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
$last_page = $query_page - 1;
$next_page = $query_page + 1;
$all_page = ceil($base_topic->getNewTopicId() / 25);
$list_obj = $base_sql->queryWhereData($base_sql->table_topic, "`type`='" . addslashes($type_int) . "'", "ORDER BY `{$base_sql->table_topic}`.`id` DESC LIMIT " . addslashes($query_item_start) . ", " . addslashes($query_item_end));
$type_name = $base_topic->formatType($type_int);
$html .= <<<HTML
<div class="topic_type_browse">
<h2 class="x_title">话题分类：{$type_name}</h2>
<hr>

HTML;
if ($list_obj->num_rows > 0) {
    $pre_load_dark = "#f7f7f7";
    while ($a = $list_obj->fetch_assoc()) {
        $pre_load_id = $a['id'];
        $pre_load_title = htmlentities($a['name'], ENT_QUOTES, 'utf-8');
        $pre_load_sign = htmlentities($a['sign'], ENT_QUOTES, 'utf-8');
        $pre_load_date = $a['ctime'];
        $pre_load_avatar = $base_topic->formatAvatar($a['avatar']);
        $html .= <<<HTML
<ul class="x_ul" style="background: {$pre_load_dark}">
<li>
<div class="x_left">
<img src="{$pre_load_avatar}">
</div>
<div class="x_right">
<h3><a href="?hid={$pre_load_id}">{$pre_load_title}</a></h3>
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
    $html .= "<p class=\"x_empty\">该页暂时没有条目可供显示</p>";
}
$html .= <<<HTML

<div class="forum_list_page_controller" style="padding-top: 15px">
<a href="./?type={$type_int}&p={$last_page}">‹‹</a>
<form action="./" method="get">
<input type="hidden" name="type" value="{$type_int}">
<input type="text" name="p" value="{$query_page}">
</form>
<a href="./?type={$type_int}&p={$next_page}">››</a>
<span>（全 {$all_page} 页）</span>
</div>
</div>
</div>
HTML
;
