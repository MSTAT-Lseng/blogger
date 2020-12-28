<?php
$html .= <<<HTML
<div class="user_email_frame">
<h1><small><a href="../">收件箱</a> /</small> 发件箱</h1>
<div class="user_email_item_frame">

HTML;
$is_dark_item = "#fff";
while ($a = $mail_object->fetch_assoc()) {
    $html .= <<<HTML
<div class="user_email_item" style="background: {$is_dark_item}">
<table>
<tr>
<td class="x_left" valign="top">
HTML;
    $html .= '<img src="' . $base_user->format_userinfo('avatar', $base_user->user_info_array($a['uid'])['avatar']) . '">';
    $html .= '
<div>
<p class="x_title"><a href="read?' . $a['id'] . '">' . htmlentities($a['title']) . '</a></p>
<p class="x_msg">' . $str_util->cut_str(htmlentities($a['content']), 50, true) . '</p>
</div>
</td>
';
    $html .= '<td class="x_right" valign="top">
To：<a href="../?' . $a['uid'] . '">' . $base_user->format_userinfo('name', $base_user->user_info_array($a['uid'])['name']) . '</a>
<span>' . $str_util->cut_str($a['ctime'], 10) . '</span>
</td>
</tr>
</table>
</div>
';
    if ($is_dark_item == "#fff") {
        $is_dark_item = "#f8f8f8";
    } else {
        $is_dark_item = "#fff";
    }
}
$html .= "<div class=\"user_email_item_end\"></div></div>";
$html .= <<<HTML
<div style="padding-top: 15px"></div>
<p class="x_hint_clear">提示：邮件如果在对方的邮箱中被删除，那么发件箱中的邮件也将会一并消失。</p>
HTML;
$html .= "\n</div>";
