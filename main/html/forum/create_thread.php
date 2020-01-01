<?php
@(require '/../plugin/editor_extra_frame.php');
$html .= <<<HTML
<div class="thread_create">
<h2>创建新帖子</h2>
<span>请勿发表不正当言论、暴力、涉黄、违法内容。</span>
<form method="post" action="./">
<table>
<tr>
<td class="x_left">标题</td>
<td class="x_right"><input type="text" name="title" maxlength="80"></td>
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
