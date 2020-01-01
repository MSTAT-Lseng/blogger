<?php
$collect_topic_url = site_url . "user/collect/topic/?" . $user_uid;
$topic_collect_obj = collect_read_type($base_sql, $user_uid, "topic", "ORDER BY `" . $base_sql->table_collect . "`.`id` DESC");
$html .= <<<HTML

<div class="user_main_thread">
<div class="user_main_thread_left">
<h2>话题订阅收藏</h2>
HTML;
if ($topic_collect_obj->num_rows > 0) {
    $html .= "<div class=\"topic_type_browse\" style=\"padding: 0\">\n";
    $pre_bgcolor = "#f7f7f7";
    while ($a = $topic_collect_obj->fetch_assoc()) {
        $pre_load_id = $a['info'];
        $pre_load_obj = $base_topic->getTopicInfo($pre_load_id);
        $pre_load_title = $pre_load_obj['name'];
        $pre_load_sign = $pre_load_obj['sign'];
        $pre_load_date = $pre_load_obj['date'];
        $pre_load_avatar = $pre_load_obj['avatar'];
        $pre_date = $a['ctime'];
        // 是否可以执行删除操作
        if ($base_user->islogin()) {
            if ($base_user->get_loginuid() == $user_uid) {
                $delete_request = "/ <a href=\"../../../topic/uncollect/?hid=" . $pre_load_id . "\" style=\"color: #f44336\">删除</a>";
            } else {
                $delete_request = "";
            }
        }
        $html .= <<<HTML
<ul class="x_ul" style="background: {$pre_bgcolor}">
<li style="border-bottom: 0">
<div class="x_left">
<img src="{$pre_load_avatar}">
</div>
<div class="x_right">
<h3><a href="../../../topic/?hid={$pre_load_id}">{$pre_load_title}</a></h3>
<span class="x_date">{$pre_load_date}</span>
<span class="x_sign" style="color: #656565">{$pre_load_sign}</span>
<span style="padding-top: 10px; display: inline-block">收藏时间：{$pre_date}（HID：{$pre_load_id}）{$delete_request}</span>
</div>
</li>
</ul>

HTML;
        if ($pre_bgcolor == "#f7f7f7") {
            $pre_bgcolor = "#fff";
        } else {
            $pre_bgcolor = "#f7f7f7";
        }
    }
    $html .= "</div>\n";
} else {
    $html .= "<div class=\"user_main_thread_empty\" style=\"margin-top: 10px\">还没有收藏过话题订阅</div>";
}
$html .= <<<HTML

</div>
<div class="user_main_thread_right">
<div class="menu_inner user_main_preview_right_link">
<span>页面固定链接：<br></span>
<a href="{$collect_topic_url}">{$collect_topic_url}</a>
</div>
</div>
<div class="clear"></div>
</div>
<script type="text/javascript">document.title = "{$plain_user_name}的收藏";</script>

HTML
;
