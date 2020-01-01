<?php
$html .= <<<HTML
<div class="user_send_mail">
<h2>发送邮件</h2>
<form method="post" action="./">
<table>
<tr>
<td class="left">用户</td>
<td class="right"><input type="text" name="uid" value="{$uid_pre}"></td>
</tr>
<tr>
<td class="left">标题</td>
<td class="right"><input type="text" name="title" maxlength="100"></td>
</tr>
<tr>
<td class="left" valign="top">内容</td>
<td class="right">
<textarea name="content" maxlength="1500"></textarea>
<span>
每封信最多能够写入1500字，且为纯文本形式。<br>
用户处填写收信用户的UID。
</span>
<input type="submit" value="送信">
</td>
</tr>
</table>
</form>
</div>
HTML
;
