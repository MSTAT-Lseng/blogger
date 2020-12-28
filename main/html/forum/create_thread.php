<?php
$html .= <<<HTML
<div class="thread_create">
<h2>创建新文章</h2>
<span>请勿发表不正当言论、暴力、涉黄、违法内容。</span>
<form method="post" action="./">
<table>
<tr>
<td class="x_left">标题</td>
<td class="x_right"><input type="text" name="title" maxlength="80"></td>
</tr>
<tr>
<td class="x_left">头图</td>
<td class="x_right"><input type="text" name="art_image" maxlength="80" placeholder="请填入图片链接，留空则不设置头图，链接最多80个字符。"></td>
</tr>
<tr>
<td class="x_left" valign="top">内容</td>
<td class="x_right">

HTML;
$html .= (new editorExtraFrame('content_object'))->create();
$html .= <<<HTML
<textarea name="content" id="content_object"></textarea>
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
