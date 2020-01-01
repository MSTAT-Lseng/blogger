<?php
$htmlobj_title = htmlentities($mail_title_pre);
$jsobj_title = addslashes($mail_title_pre);
$htmlobj_content = htmlentities($mail_content_pre);
$htmlobj_content = str_replace(' ', '&nbsp;', $htmlobj_content);
$htmlobj_content = str_replace(PHP_EOL, '<br>' . PHP_EOL, $htmlobj_content);
$send_name = $base_user->format_userinfo('name', $base_user->user_info_array($mail_send_pre)['name']);
$to_name = $base_user->format_userinfo('name', $base_user->user_info_array($mail_to_pre)['name']);
$html .= <<<HTML
<script type="text/javascript">document.title = "{$jsobj_title}";</script>
<div class="user_mail_content_ObjectX">
<div class="x_frame">
<h2>{$htmlobj_title}</h2>
<div class="x_mailinfo">
<span>收信：</span><a href="../../../?{$mail_to_pre}">{$to_name}</a><br>
<span>时间：{$mail_time_pre}</span><br>
<span>信件：{$mail_pre}</span>
</div>
<hr>
<div class="x_mailcontent">
<p>
{$htmlobj_content}
</p>
</div>
</div>
</div>
HTML
;
