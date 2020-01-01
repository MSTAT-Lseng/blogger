<?php
$collect_thread_url = site_url . "user/collect/thread/?" . $user_uid;
$thread_collect_obj = collect_read_type($base_sql, $user_uid, "thread", "ORDER BY `" . $base_sql->table_collect . "`.`id` DESC");
$html .= <<<HTML

<div class="user_main_thread">
<div class="user_main_thread_left">
<h2>帖子收藏</h2>
HTML;
if ($thread_collect_obj->num_rows > 0) {
    $html .= "<ul>\n";
    $pre_bgcolor = "#f7f7f7";
    while ($a = $thread_collect_obj->fetch_assoc()) {
        $pre_tid = $a['info'];
        $pre_date = $a['ctime'];
        $pre_title = $base_forum->getThreadContent($pre_tid)['title'];
        // 是否可以执行删除操作
        if ($base_user->islogin()) {
            if ($base_user->get_loginuid() == $user_uid) {
                $delete_request = "/ <a href=\"../../../forum/uncollect/?tid=" . $pre_tid . "\" style=\"color: #f44336\">删除</a>";
            } else {
                $delete_request = "";
            }
        }
        $html .= <<<HTML
<li style="background: {$pre_bgcolor}">
<h3><a href="../../../forum/?tid={$pre_tid}">{$pre_title}</a></h3>
<span>收藏时间：{$pre_date}（TID：{$pre_tid}）{$delete_request}</span>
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
    $html .= "<div class=\"user_main_thread_empty\" style=\"margin-top: 10px\">还没有收藏过帖子</div>";
}
$html .= <<<HTML

</div>
<div class="user_main_thread_right">
<div class="menu_inner user_main_preview_right_link">
<span>页面固定链接：<br></span>
<a href="{$collect_thread_url}">{$collect_thread_url}</a>
</div>
</div>
<div class="clear"></div>
</div>
<script type="text/javascript">document.title = "{$plain_user_name}的收藏";</script>

HTML
;
