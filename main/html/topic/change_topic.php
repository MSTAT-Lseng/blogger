<?php
$pre_obj = $base_topic->getTopicInfo($pre_hid);
$pre_name = $pre_obj['name'];
$pre_avatar = $pre_obj['avatar'];
$pre_sign = $pre_obj['sign'];
$pre_ctime = $pre_obj['ctime'];
$pre_locked = $pre_obj['locked'];
$html .= <<<HTML
<div class="topic_info_frame">
<form action="./?hid={$pre_hid}" method="post">
<div class="x_left">
<img src="{$pre_avatar}" onclick="ft_create_avatarIndex('ft_change_avatar_shower', 'ft_change_avatar');" id="ft_change_avatar_shower" style="cursor: pointer">
<input type="hidden" name="avatar" value="{$pre_avatar}" id="ft_change_avatar" maxlength="80">
</div>
<div class="x_right">
<input type="text" name="title" value="{$pre_name}" class="topic_change_title" maxlength="80" readonly>
<span style="display: block; margin-top: 5px; color: #555">话题名称不支持修改</span>
<textarea name="sign" placeholder="请输入话题简介（不多于80字）" maxlength="80" class="topic_change_sign">{$pre_sign}</textarea>
<div class="topic_editor_controller" style="text-align: right; width: 96%">
<input type="submit" value="更改" class="topic_change_submit">
</div>
</div>
<div class="clear"></div>
</form>
<div class="x_left">&nbsp;</div>
<div class="x_right" style="text-align: left">
<div class="topic_change_panel">
<img src="../../main/img/insert_item.png"> <a href="javascript:ft_change_itemInsert('topic_change_main_cp', '{$pre_name}');">插入条目</a>
<img src="../../main/img/forum_delete.png"> <a href="javascript:ft_change_clearItem('topic_change_main_cp');">清空所有</a>
</div>
<div class="topic_change_main">
<div class="topic_change_main_navbar">
<div class="x_left">文章</div>
<div class="x_right">操作</div>
<div class="clear"></div>
</div>
<div id="topic_change_main_cp">

HTML;
$pre_browse = $base_sql->queryWhereData($base_sql->table_topic_item, "`hid`='" . addslashes($pre_hid) . "'");
if ($pre_browse->num_rows > 0) {
    // 是否是空条目
    $pre_browse_obj = $pre_browse->fetch_object();
    if ($pre_browse_obj->item == "null") {
        $html .= "<div class=\"topic_change_main_empty\">还没有条目记录<br>请从上方添加一条记录到此处</div>";
    } else {
        // 去掉开头标识符 “0xtp,”
        $pre_browse_item = str_replace("0xtp,", "", $pre_browse_obj->item);
        $pre_browse_item = explode(",", $pre_browse_item);
        foreach ($pre_browse_item as $value) {
            $pre_item_obj_title = $base_forum->getThreadContent($value)['title'];
            $pre_item_obj_cache = mt_rand(1, 10) + mt_rand(20, 1000) + mt_rand(1, 5000) + mt_rand(20, 10000);
            $html .= <<<HTML
<li id="ft_cid_cache_{$pre_item_obj_cache}">
<span class="topic_change_tid_p">{$value}</span>
<div class="x_left"><a href="../../forum/?tid={$value}" target="_blank">{$pre_item_obj_title}</a></div>
<div class="x_right">
<a href="javascript:ft_change_upItem(\$('#ft_cid_cache_{$pre_item_obj_cache}'));" class="topic_change_main_upItem" title="向上移动条目"></a>
<a href="javascript:ft_change_downItem(\$('#ft_cid_cache_{$pre_item_obj_cache}'));" class="topic_change_main_downItem" title="向下移动条目"></a>
<a href="javascript:ft_change_deleteItem(\$('#ft_cid_cache_{$pre_item_obj_cache}'), 'topic_change_main_cp');" title="删除条目"><img src="../../main/img/forum_delete.png"></a>
</div>
<div class="clear"></div>
</li>
HTML;
        }
    }
} else {
    $html .= "<div class=\"topic_change_main_empty\">还没有条目记录<br>请从上方添加一条记录到此处</div>";
}
$html .= <<<HTML

</div>
</div>
<form action="./?hid={$pre_hid}" method="post" onsubmit="ft_change_makeArr('ft_change_arr', 'topic_change_tid_p');" style="padding-top: 15px; text-align: right; width: 96%">
<input type="hidden" name="item" value="" id="ft_change_arr">
<input type="submit" class="button_grey_small">
</form>
</div>
<div class="clear"></div>
</div>
HTML
;
