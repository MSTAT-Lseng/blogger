<?php
$html .= <<<HTML
<div class="control_frame">
<h2>话题订阅控制台</h2>
<hr>
<h3>单独话题订阅控制</h3>
<form action="./?type=complaint_topic" method="post" class="control_user_input_controller">
<input type="hidden" name="lock_topic">
<input type="text" name="hid" placeholder="请输入HID">
<input type="submit" value="锁定/解锁话题订阅" class="button_grey_small" style="margin-top: 5px">
</form>
<span style="color: #555">如果您想删除话题订阅，可直接在详情页中操作。<br>
话题订阅如果未锁定，将锁定话题订阅，反之亦然。</span>
<h3>举报列表</h3>

HTML;
$pre_task_list_obj = $base_sql->queryWhereData($base_sql->table_complaint, "`type`='topic'", "ORDER BY `" . $base_sql->table_complaint . "`.`id` DESC");
if ($pre_task_list_obj->num_rows > 0) {
    $html .= "<ul class=\"control_thread_list_ui\">\n<li style=\"background: #f7f7f7;\">\n<div class=\"x_left\">话题订阅</div>\n<div class=\"x_right\">操作</div>\n<div class=\"clear\"></div>\n</li>\n";
    while ($a = $pre_task_list_obj->fetch_assoc()) {
        $pre_hid = $a['info'];
        $pre_title = $base_topic->getTopicInfo($pre_hid)['name'];
        $html .= <<<HTML
<li>
<div class="x_left">
<a href="../forum/?tid={$pre_hid}" style="vertical-align: text-top">{$pre_title}</a>
</div>
<div class="x_right">
<a href="./?type=complaint_topic&hide={$pre_hid}" style="color: #388e3c">隐藏</a>
<a href="../topic/delete?hid={$pre_hid}" class="button_grey_small" style="margin-left: 3.5px; color: #d32f2f!important">删除</a>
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
