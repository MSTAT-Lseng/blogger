<?php
$html .= <<<HTML

<div class="user_main_collect">
<div class="user_main_collect_left">
<div class="user_main_collect_left_module">
<h3 class="forum_user_preview_thread" style="border-bottom: 0">话题订阅收藏</h3>

HTML;
$topic_collect_obj = collect_read_type($base_sql, $user_uid, "topic", "ORDER BY `" . $base_sql->table_collect . "`.`id` DESC LIMIT 0, 5");
if ($topic_collect_obj->num_rows > 0) {
    $html .= "<div class=\"user_main_preview_topic user_main_preview_topic_dark\">";
    while ($a = $topic_collect_obj->fetch_assoc()) {
        $pre_preview_topic_obj = $base_topic->getTopicInfo($a['info']);
        $pre_preview_topic_name = $pre_preview_topic_obj['name'];
        $pre_preview_topic_avatar = $pre_preview_topic_obj['avatar'];
        $pre_preview_topic_id = $a['info'];
        $html .= <<<HTML
<div class="x_item">
<a href="../../topic/?hid={$pre_preview_topic_id}">
<img src="{$pre_preview_topic_avatar}">
<h3>{$pre_preview_topic_name}</h3>
</a>
</div>

HTML;
    }
    $html .= "</div>\n<div style=\"margin-top: 5px; text-align:right\"><a href=\"topic/?" . $user_uid . "\">查看全部 ››</a></div>";
} else {
    $html .= "<div class=\"user_main_thread_empty\">还没有收藏过话题订阅</div>";
}
$html .= <<<HTML

<h3 class="forum_user_preview_thread" style="border-bottom: 0">帖子收藏</h3>

HTML;
$thread_collect_obj = collect_read_type($base_sql, $user_uid, "thread", "ORDER BY `" . $base_sql->table_collect . "`.`id` DESC LIMIT 0, 5");
if ($thread_collect_obj->num_rows > 0) {
    $html .= "<ul class=\"forum_user_preview_list\" style=\"border-top: 1px dashed #ccc\">\n";
    $pre_collect_thread_dark = "#f7f7f7";
    while ($a = $thread_collect_obj->fetch_assoc()) {
        $pre_collect_tid = $a['info'];
        $pre_collect_title = $base_forum->getThreadContent($pre_collect_tid)['title'];
        $html .= "<li style=\"background: " . $pre_collect_thread_dark . "\"><a href=\"../../forum/?tid=" . $pre_collect_tid . "\">" . $pre_collect_title . "</a></li>\n";
        if ($pre_collect_thread_dark == "#f7f7f7") {
            $pre_collect_thread_dark = "#fff";
        } else {
            $pre_collect_thread_dark = "#f7f7f7";
        }
    }
    $html .= "</ul>\n";
    $html .= "<div style=\"margin-top: 5px; text-align:right\"><a href=\"thread/?" . $user_uid . "\">查看全部 ››</a></div>";
} else {
    $html .= "<div class=\"user_main_thread_empty\">还没有收藏过帖子</div>";
}
$html .= <<<HTML

<h3 class="forum_user_preview_thread" style="border-bottom: 0">微百科收藏</h3>

HTML;
$vbaike_collect_obj = collect_read_type($base_sql, $user_uid, "vbaike", "ORDER BY `" . $base_sql->table_collect . "`.`id` DESC LIMIT 0, 6");
if ($vbaike_collect_obj->num_rows > 0) {
    $html .= "<div class=\"user_main_preview_topic user_main_preview_vbaike\">";
    while ($a = $vbaike_collect_obj->fetch_assoc()) {
        $pre_preview_vbaike_obj = $base_vbaike->getVbaikeInfo($a['info']);
        $pre_preview_vbaike_name = $pre_preview_vbaike_obj['name'];
        $pre_preview_vbaike_avatar = $pre_preview_vbaike_obj['avatar'];
        $pre_preview_vbaike_id = $a['info'];
        $html .= <<<HTML
<div class="x_item">
<a href="../../vbaike/?bid={$pre_preview_vbaike_id}">
<img src="{$pre_preview_vbaike_avatar}">
<h3>{$pre_preview_vbaike_name}</h3>
</a>
</div>

HTML;
    }
    $html .= "</div>\n<div style=\"margin-top: 5px; text-align:right; border-top: 1px dashed #ccc; padding-top: 5px\"><a href=\"vbaike/?" . $user_uid . "\">查看全部 ››</a></div>";
} else {
    $html .= "<div class=\"user_main_thread_empty\">还没有收藏过微百科条目</div>";
}
$html .= <<<HTML

</div>
</div>
<div class="user_main_collect_right">
<div class="menu_inner user_main_preview_right_link">
<span>页面固定链接：<br></span>
<a href="{$user_options_collect}">{$user_options_collect}</a>
</div>
</div>
<div class="clear"></div>
</div>
<script type="text/javascript">document.title = "{$plain_user_name}的收藏";</script>

HTML
;
