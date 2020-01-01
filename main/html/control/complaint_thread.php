<?php
$html .= <<<HTML
<div class="control_frame">
<h2>帖子控制台</h2>
<hr>
<h3>单独帖子控制</h3>
<form action="./?type=complaint_thread" method="post" class="control_user_input_controller">
<input type="hidden" name="lock_thread">
<input type="text" name="tid" placeholder="请输入TID">
<input type="submit" value="锁定/解锁帖子" class="button_grey_small" style="margin-top: 5px">
</form>
<span style="color: #555">如果您想删除帖子，可直接在帖子详情页中操作。<a href="../doc/?type=forum#extra_controller">查看说明</a>。<br>
帖子如果未锁定，将锁定帖子，反之亦然。</span>
<h3 class="x_margintop">用户帖子控制</h3>
<form action="./?type=complaint_thread" method="post" class="control_user_input_controller">
<input type="hidden" name="user_delete_thread">
<input type="text" name="uid" placeholder="请输入UID">
<input type="submit" value="清空用户全部帖子" class="button_grey_small" style="margin-top: 5px">
</form>
<h3>举报列表</h3>

HTML;
$pre_task_list_obj = $base_sql->queryWhereData($base_sql->table_complaint, "`type`='thread'", "ORDER BY `" . $base_sql->table_complaint . "`.`id` DESC");
if ($pre_task_list_obj->num_rows > 0) {
    $html .= "<ul class=\"control_thread_list_ui\">\n<li style=\"background: #f7f7f7;\">\n<div class=\"x_left\">帖子</div>\n<div class=\"x_right\">操作</div>\n<div class=\"clear\"></div>\n</li>\n";
    while ($a = $pre_task_list_obj->fetch_assoc()) {
        $pre_tid = $a['info'];
        $pre_title = $base_forum->getThreadContent($pre_tid)['title'];
        $html .= <<<HTML
<li>
<div class="x_left">
<a href="../forum/?tid={$pre_tid}" style="vertical-align: text-top">{$pre_title}</a>
</div>
<div class="x_right">
<a href="./?type=complaint_thread&hide={$pre_tid}" style="color: #388e3c">隐藏</a>
<a href="../forum/delete?tid={$pre_tid}" class="button_grey_small" style="margin-left: 3.5px; color: #d32f2f!important">删除</a>
</div>
<div class="clear"></div>
</li>

HTML;
    }
    $html .= "</ul>";
} else {
    $html .= "<span style=\"color: #555\">暂时还没有需要处理的举报条目。</span>";
}
$html .= <<<HTML

</div>
HTML
;
