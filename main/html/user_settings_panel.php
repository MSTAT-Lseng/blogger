<?php
$user_info_arrays = $base_user->user_info_array($base_user->get_loginuid());
$user_info_avatar = $base_user->format_userinfo('avatar', $user_info_arrays['avatar']);
$user_info_name = $base_user->format_userinfo('name', $user_info_arrays['name']);
$user_info_sign = $base_user->format_userinfo('sign', $user_info_arrays['sign']);
if ($user_info_arrays['sex'] == '1') {
    $user_info_sex_man = ' checked';
    $user_info_sex_woman = '';
    $user_info_sex_unknown = '';
} else {
    if ($user_info_arrays['sex'] == '2') {
        $user_info_sex_man = '';
        $user_info_sex_woman = ' checked';
        $user_info_sex_unknown = '';
    } else {
        $user_info_sex_man = '';
        $user_info_sex_woman = '';
        $user_info_sex_unknown = ' checked';
    }
}
$user_info_qq = $base_user->format_userinfo('qq', $user_info_arrays['qq']);
$user_info_mail = $base_user->format_userinfo('mail', $user_info_arrays['mail']);
$html .= <<<HTML
<div class="user_settings_panel_frame">
<h2>个人信息</h2>
<hr>
<form method="post" action="./" enctype="multipart/form-data">
<table>
<tr>
<td valign="top" class="left">头像</td>
<td>
<img class="img75" src="{$user_info_avatar}">
<img class="img48" src="{$user_info_avatar}">
<img class="img32" src="{$user_info_avatar}">
<div style="margin-top: 15px">
<input type="file" name="avatar">
<input type="submit" class="button_grey_small" value="提交" style="margin-top: 10px">
</div>
</td>
</tr>
</table>
</form>
<hr style="margin: 15px 0">
<form method="post" action="./">
<table>
<tr>
<td class="left" valign="top"><span>昵称</span></td>
<td><input type="text" name="name" value="{$user_info_name}" maxlength="15"></td>
</tr>
<tr>
<td class="left" valign="top"><span>签名</span></td>
<td><input type="text" name="sign" value="{$user_info_sign}" maxlength="80"></td>
</tr>
<tr>
<td class="left" valign="top"><span>性别</span></td>
<td>
<input type="radio" name="sex" value="1"{$user_info_sex_man}>男
<input type="radio" name="sex" value="2"{$user_info_sex_woman}>女
<input type="radio" name="sex" value="0"{$user_info_sex_unknown}>保密
</td>
</tr>
<tr>
<td class="left" valign="top"><span style="margin-top: 7.5px">QQ</span></td>
<td><input type="text" name="qq" value="{$user_info_qq}" maxlength="80"></td>
</tr>
<tr>
<td class="left" valign="top"></td>
<td><input type="submit" class="button_grey_small" value="更新信息" style="margin-top: 10px"></td>
</tr>
</table>
</form>
<hr class="bighr">
<table class="table">
<td class="left">邮箱</td>
<td>{$user_info_mail}</td>
</table>
<hr class="bighr">
<form method="post" action="./">
<table>
<tr>
<td class="left" valign="top">密码</td>
<td>
<input type="password" name="password_old" maxlength="80" placeholder="请输入现在的密码">
<input type="text" name="password_new" maxlength="80" placeholder="请输入新的密码">
<input type="submit" class="button_grey_small" value="更新信息" style="margin-top: 10px">
</td>
</tr>
</table>
</form>
</div>
HTML
;
