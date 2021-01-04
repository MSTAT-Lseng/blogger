<?php
$pre_vbaike_avatar = $pre_vbaike_obj['avatar'];
$pre_vbaike_prop = $pre_vbaike_obj['prop'];
$pre_vbaike_name = $pre_vbaike_obj['name'];
$pre_vbaike_content = $pre_vbaike_obj['content'];
$pre_vbaike_link = $pre_vbaike_obj['link'];
$pre_vbaike_type = $base_vbaike->formatVbaikeType($pre_vbaike_obj['type']);
$html .= <<<HTML
<div class="vbaike_create_frame">
<div class="x_left">
<img src="{$pre_vbaike_avatar}" id="fv_avatar_obj" onclick="fv_create_insertAvatar('fv_avatar_obj');">
<div class="x_block_prop">
<ul>
HTML;
$pre_vbaike_prop = explode("[propName]", $pre_vbaike_prop);
$pre_vbaike_prop_first = true;
foreach ($pre_vbaike_prop as $value) {
    $pre_prop_num = mt_rand(100, 1000) + mt_rand(1, 1000);
    $value = preg_replace("/\\[\\/propName\\]\\[propValue\\]/", "\" maxlength=\"15\">：<input class=\"x_second\" placeholder=\"属性值\" value=\"", $value, 1);
    $value = preg_replace("/\\[\\/propValue\\]/", "", $value, 1);
    if ($pre_vbaike_prop_first) {
        $pre_vbaike_prop_first = false;
    } else {
        $html .= "\n<li id=\"fv_create_prop_cache_" . $pre_prop_num . "\"><input class=\"x_first\" placeholder=\"名称\" value=\"" . $value . "\" maxlength=\"80\"><a href=\"javascript:fv_create_delProp('" . $pre_prop_num . "');\" title=\"删除属性\"><img src=\"../../main/img/forum_delete.png\" class=\"x_del\"></a></li>";
    }
}
$html .= <<<HTML
</ul>
<div class="x_add_prop">
<img src="../../main/img/add_prop.png" class="x_del"> <a href="javascript:fv_create_addProp('x_block_prop');">添加属性</a>
</div>
</div>
</div>
<div class="x_right">
<input type="text" id="fv_create_title" placeholder="请输入条目名称" value="{$pre_vbaike_name}" maxlength="80" readonly>
<div class="x_scanner_type">
<p>条目分类：<span class="vbaike_scanner_type_unselect" style="vertical-align: bottom"><small class="x_nodisplay">1</small>{$pre_vbaike_type}</span></p>
</div>
<textarea maxlength="1000" placeholder="请输入详细信息（最多1000字）" id="fv_create_content">{$pre_vbaike_content}</textarea>
<h3 style="text-align: left">外部链接引用</h3>
<div class="vbaike_create_link" style="text-align: left">
HTML;
if ($pre_vbaike_link == "empty") {
    $html .= <<<HTML
<div class="vbaike_create_link_empty">
暂无外部链接引用。<br>
添加外部链接引用可让浏览者获取该微百科的更多相关信息。
</div>
HTML;
} else {
    $pre_vbaike_link = explode("[uvali=", $pre_vbaike_link);
    $pre_vbaike_link_first = true;
    $pre_link_num = 100000;
    foreach ($pre_vbaike_link as $value) {
        $value = htmlentities(urldecode($value), ENT_QUOTES, 'utf-8');
        $value = preg_replace("/\\[\\/uvali\\]/", "</a>", $value);
        $value = preg_replace("/\\]/", "\" target=\"_blank\" />", $value, 1);
        $value = "\n<a href=\"" . $value;
        if ($pre_vbaike_link_first) {
            $pre_vbaike_link_first = false;
        } else {
            $html .= "\n<li id=\"fv_create_link_cache_" . $pre_link_num . "\">" . $value . "<img src=\"../../main/img/forum_delete.png\" style=\"cursor: pointer; padding-left: 5px; vertical-align: middle\" onclick=\"fv_create_delLink('" . $pre_link_num . "', 'vbaike_create_link');\"></li>";
            $pre_link_num++;
        }
    }
}
$html .= <<<HTML

</div>
<div class="x_add_link" style="text-align: left">
<img src="../../main/img/add_prop.png">
<a href="javascript:fv_create_insertLink('vbaike_create_link');">添加外部链接引用</a>
</div>
<form action="./?bid={$pre_bid}" method="post" onsubmit="fv_create_buildSubmit('fv_create_title', 'fv_avatar_obj', 'x_scanner_type', 'fv_create_content', 'x_block_prop', 'vbaike_create_link');" style="text-align: right">
<input type="hidden" name="title" value="" id="fv_create_post_title">
<input type="hidden" name="avatar" value="" id="fv_create_post_avatar">
<input type="hidden" name="prop" value="" id="fv_create_post_prop">
<input type="hidden" name="type" value="" id="fv_create_post_type">
<input type="hidden" name="content" value="" id="fv_create_post_content">
<input type="hidden" name="link" value="" id="fv_create_post_link">
<input type="submit">
</form>
</div>
<div class="clear"></div>
</div>
HTML
;
