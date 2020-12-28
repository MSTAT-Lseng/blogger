<?php
$pre_tid_obj = $base_forum->getThreadContent($pre_tid);
$pre_title = $pre_tid_obj['title'];
$pre_content = $pre_tid_obj['content'];
$pre_art_image = $pre_tid_obj['image'];
$html .= <<<HTML
<div class="thread_create">
<h2>修改文章</h2>
<span>不支持修改文章标题，请勿发表违法内容。</span>
<form method="post" action="./?tid={$pre_tid}">
<table>
<tr>
<td class="x_left">标题</td>
<td class="x_right"><input type="text" name="title" maxlength="80" value="{$pre_title}" readonly disabled></td>
</tr>
<tr>
<td class="x_left">头图</td>
<td class="x_right"><input type="text" name="art_image" maxlength="80" value="{$pre_art_image}" placeholder="请填入图片链接，留空则不设置头图，链接最多80个字符。"></td>
</tr>
<tr>
<td class="x_left" valign="top">内容</td>
<td class="x_right">

HTML;
$html .= (new editorExtraFrame('content_object'))->create();
$html .= <<<HTML
<textarea name="content" id="content_object">{$pre_content}</textarea>
<div class="x_submit">
<a href="../bbcode" target="_blank">BBCode 指南</a>
<input type="submit" value="提交">
</div>
</td>
</tr>
</table>
</form>
</div>
HTML
;
