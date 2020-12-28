<?php
$html .= <<<HTML
<div class="control_frame">
<h2>微百科条目控制台</h2>
<hr>
<h3>单独话题微百科条目</h3>
<form action="./?type=complaint_vbaike" method="post" class="control_user_input_controller">
<input type="hidden" name="lock_vbaike">
<input type="text" name="bid" placeholder="请输入BID">
<input type="submit" value="锁定/解锁微百科条目" class="button_grey_small" style="margin-top: 5px">
</form>
<span style="color: #555">如果您想删除微百科条目，可直接在详情页中操作。<br>
微百科条目如果未锁定，将锁定微百科条目，反之亦然。</span>
<h3>举报列表</h3>

HTML;
$pre_task_list_obj = $base_sql->queryWhereData($base_sql->table_complaint, "`type`='vbaike'", "ORDER BY `" . $base_sql->table_complaint . "`.`id` DESC");
if ($pre_task_list_obj->num_rows > 0) {
    $html .= "<ul class=\"control_thread_list_ui\">\n<li style=\"background: #f7f7f7;\">\n<div class=\"x_left\">微百科条目</div>\n<div class=\"x_right\">操作</div>\n<div class=\"clear\"></div>\n</li>\n";
    while ($a = $pre_task_list_obj->fetch_assoc()) {
        $pre_bid = $a['info'];
        $pre_title = $base_vbaike->getVbaikeInfo($pre_bid)['name'];
        $html .= <<<HTML
<li>
<div class="x_left">
<a href="../vbaike/?bid={$pre_bid}" style="vertical-align: text-top">{$pre_title}</a>
</div>
<div class="x_right">
<a href="./?type=complaint_vbaike&hide={$pre_bid}" style="color: #388e3c">隐藏</a>
<a href="../vbaike/delete?bid={$pre_bid}" class="button_grey_small" style="margin-left: 3.5px; color: #d32f2f!important">删除</a>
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
