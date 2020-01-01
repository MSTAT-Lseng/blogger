<?php
$html .= <<<HTML
<div class="user_email_frame">
<h1>收件箱 <small>/ <a href="send">发件箱</a></small></h1>
<div class="user_email_item_frame">

HTML;
$is_dark_item = "#fff";
while ($a = $mail_object->fetch_assoc()) {
    if ($a['read'] == "0") {
        $read_status = "<span class=\"x_noread\"></span>";
    } else {
        $read_status = "";
    }
    $html .= <<<HTML
<div class="user_email_item" style="background: {$is_dark_item}">
<table>
<tr>
<td class="x_left" valign="top">
HTML;
    $html .= $read_status . '<img src="' . $base_user->format_userinfo('avatar', $base_user->user_info_array($a['send_uid'])['avatar']) . '">';
    $html .= '
<div>
<p class="x_title"><a href="read?' . $a['id'] . '">' . htmlentities($a['title']) . '</a></p>
<p class="x_msg">' . $str_util->cut_str(htmlentities($a['content']), 50, true) . '</p>
</div>
</td>
';
    $html .= '<td class="x_right" valign="top">
From：<a href="../?' . $a['send_uid'] . '">' . $base_user->format_userinfo('name', $base_user->user_info_array($a['send_uid'])['name']) . '</a>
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
<a href="read_all" class="button_grey_small">全部已读</a>
<a href="clean_all" class="button_grey_small">清空邮箱</a>
<p class="x_hint_clear">提示：发件三个月以上的已读邮件可能会被删除，请及时备份重要邮件。</p>
HTML;
$html .= "\n</div>";
