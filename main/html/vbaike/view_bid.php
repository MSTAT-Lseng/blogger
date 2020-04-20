<?php
$pre_type_format = $base_vbaike->formatVbaikeType($pre_type);
$html .= <<<HTML
<div class="vbaike_browse_frame">
<div class="x_titlebar">
<h2>{$pre_name} <span class="x_type">{$pre_type_format}</span><img src="{$pre_uid_avatar}" title="创建者用户头像">
HTML;
if ($pre_cert_state) {
    $html .= "<span class=\"vbaike_cert_tag\">已认证</span>";
}
$html .= <<<HTML
<span class="x_extra">{$pre_ctime}<span class="x_light"> | 本条目由 <a href="../user/?{$pre_uid}">{$pre_uid_name}</a> 创建</span></span></h2>
</div>
<div class="x_left">
<img src="{$pre_avatar}" title="微百科条目图片">
<div class="x_share">

HTML;
$html .= buildShareView(site_url . 'data/?module=vbaike&id=' . $pre_bid);
$html .= <<<HTML

<div class="x_control">
<img src="../main/img/forum_collect.png" title="收藏">
<a href="collect?bid={$pre_bid}">收藏</a>
<img src="../main/img/forum_reedit.png" title="编辑">
<a href="edit?bid={$pre_bid}">编辑</a>
<img src="../main/img/forum_delete.png" title="删除">
<a href="delete?bid={$pre_bid}">删除</a>
<img src="../main/img/forum_complaint.png" title="举报">
<a href="complaint?bid={$pre_bid}">举报</a>
</div>
</div>
</div>
<div class="x_right">

HTML;
if ($pre_prop != "empty") {
    $html .= "<h3>属性信息</h3>\n<div>";
    $html .= VbaikePropBBCodeParser($pre_prop);
    $html .= "</div>";
}
$html .= <<<HTML

<h3>百科释义</h3>

HTML;
// 空格转换
$pre_content = str_replace(" ", '&nbsp;', $pre_content);
// 换行转换
$pre_content = str_replace(PHP_EOL, '<br>', $pre_content);
$html .= "<div class=\"vbaike_content_frame\">\n" . $pre_content . "\n</div>";
$html .= <<<HTML
HTML;
if ($pre_link != "empty") {
    $html .= "<h3>拓展链接</h3>\n<div class=\"vbaike_content_link_frame\">";
    $html .= VbaikeLinkBBCodeParser($pre_link);
    $html .= "\n</div>";
}
if (!$pre_cert_state) {
    $html .= <<<HTML
<div class="vbaike_no_cert">
<h2>该条目未认证</h2>
<p>目前等级达到 Lv.3 以上的成员 (临时禁言除外) 都可以编辑此条目。<a href="http://wpa.qq.com/msgrd?v=3&uin=YOUR_QQ_NUMBER&site=qq&menu=yes" target="_blank">申请认证</a> 后可缩小至仅由创建者和管理员编辑。</p>
</div>
HTML;
} else {
    $html .= <<<HTML
<div class="vbaike_cert">
<h2><img src="../main/img/ok.gif"> 该条目已认证</h2>
<p>目前仅能由创建者和管理员编辑，并且该条目会受到名称保护，您无法创建同名条目。</p>
</div>
HTML;
}
$html .= <<<HTML

</div>
<div class="clear"></div>
</div>
HTML
;
