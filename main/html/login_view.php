<?php
$sitename_en = site_name_en;
$login_href = site_url . 'user/login/';
$forget_href = site_url . 'user/forget';
$html .= <<<HTML
<div class="loginview">
<h3>登录 {$sitename_en} 账户</h3>
<form method="post" action="{$login_href}">
<div class="loginview_frame">
<label>邮箱：</label>
<input type="text" name="email">
<div class="loginview_br"></div>
<label>密码：</label>
<input type="password" name="password">
</div>
<div class="loginview_action">
<a href="{$forget_href}">忘记密码</a>
<input type="submit" value="登录">
</div>
</form>
</div>
HTML
;
