<?php
$sitename_cn = site_name_cn;
$html .= <<<HTML
<div class="user_login_module">
<h1>登录到{$sitename_cn}</h1>
<div class="user_login_frame">
<div class="user_login_left">
<form method="post" action="./">
<label style="margin-top: 0">您的邮箱地址：</label>
<input type="text" name="email">
<label>您设置的密码：</label>
<input type="password" name="password">
<div class="user_login_module_hr"></div>
<input type="checkbox" name="set_cookie_time" value="0">
<span>12小时后需重新登录</span>
<input type="submit" value="登录">
</form>
</div>
<div class="user_login_right">
<div class="user_login_right_frame">
<b>其它操作</b>
<ul>
<li><a href="../register">注册{$sitename_cn} 账户</a></li>
<li><a href="../forget">找回密码</a></li>
</ul>
<span>
登录{$sitename_cn} 账户，开始交流和分享。
</span>
</div>
</div>
<div class="clear"></div>
</div>
</div>
HTML
;
