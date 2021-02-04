<?php
$pre_type_format = $base_topic->formatType($pre_type);
$html .= <<<HTML
<div class="mdui-container" style="margin-top: 25px">
<div class="topic_info_frame">
<div class="x_left">
<img src="{$pre_avatar}">
</div>
<div class="x_right">
<h2>{$pre_name}</h2>
<div>
<img src="{$pre_uid_avatar}" class="x_avatar">
<a class="x_avatar_name" href="../user/?{$pre_uid}">{$pre_uid_name}</a>
<img src="../main/img/arrow_right.png" class="x_arrow">
<span class="x_date">{$pre_ctime}</span>
</div>
<p class="x_sign">
{$pre_sign}
</p>
<a href="?type={$pre_type}" class="topic_type_blue">{$pre_type_format}</a>
<div class="topic_share_view">

HTML;
$html .= buildShareView(site_url . 'data/?module=topic&id=' . $pre_hid);
$html .= <<<HTML

</div>
<div class="topic_editor_controller">
<img src="../main/img/forum_collect.png"><a href="collect?hid={$pre_hid}">收藏</a>
<img src="../main/img/forum_reedit.png"><a href="edit?hid={$pre_hid}">编辑</a>
<img src="../main/img/forum_delete.png"><a href="delete?hid={$pre_hid}">删除</a>
<img src="../main/img/forum_complaint.png"><a href="complaint?hid={$pre_hid}">举报</a>

HTML;
$pre_browse = $base_sql->queryWhereData($base_sql->table_topic_item, "`hid`='" . addslashes($pre_hid) . "'");
if ($pre_browse->num_rows > 0) {
    // 是否是空条目
    $pre_browse_obj = $pre_browse->fetch_object();
    if ($pre_browse_obj->item == "null") {
        $html .= "<div class=\"topic_item_empty\">创建者还没有添加条目<br>您可以先收藏话题订阅，然后等待创建者添加条目</div>";
    } else {
        // 去掉开头标识符 “0xtp,”
        $pre_browse_item = str_replace("0xtp,", "", $pre_browse_obj->item);
        $pre_browse_item = explode(",", $pre_browse_item);
        $pre_item_dark = "#f5f5f5";
        $html .= "<h3>收录文章 <small>（共 " . sizeof($pre_browse_item) . " 条）</small></h3>\n<div class=\"topic_item_panel\">\n<ul>\n";
        foreach ($pre_browse_item as $value) {
            $pre_item_obj_title = $base_forum->getThreadContent($value)['title'];
            $pre_item_obj_cache = mt_rand(1, 10) + mt_rand(20, 1000) + mt_rand(1, 5000) + mt_rand(20, 10000);
            $html .= "<li style=\"background: " . $pre_item_dark . "\"><a target=\"_blank\" href=\"../forum/?tid=" . $value . "\">" . $pre_item_obj_title . "</a></li>\n";
            if ($pre_item_dark == "#f5f5f5") {
                $pre_item_dark = "#fff";
            } else {
                $pre_item_dark = "#f5f5f5";
            }
        }
        $html .= "</ul>\n</div>";
    }
} else {
    $html .= "<div class=\"topic_item_empty\">创建者还没有添加条目<br>您可以先收藏话题订阅，然后等待创建者添加条目</div>";
}
$html .= <<<HTML

</div>
</div>
<div class="clear"></div>
</div>
</div>
HTML
;
