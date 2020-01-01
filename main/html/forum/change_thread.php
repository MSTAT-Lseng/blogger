<?php
@(require '/../plugin/editor_extra_frame.php');
$pre_tid_obj = $base_forum->getThreadContent($pre_tid);
$pre_title = $pre_tid_obj['title'];
$pre_content = $pre_tid_obj['content'];
$html .= <<<HTML
<div class="thread_create">
<h2>修改帖子</h2>
<span>不支持修改帖子标题，请勿发表违法内容。</span>
<form method="post" action="./?tid={$pre_tid}">
<table>
<tr>
<td class="x_left">标题</td>
<td class="x_right"><input type="text" name="title" maxlength="80" value="{$pre_title}" readonly disabled></td>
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
