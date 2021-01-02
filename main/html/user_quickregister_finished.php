<?php
$siteurl = site_url;
$html .= <<<HTML
<div class="user_quickregister_finished_frame">
<img src="{$siteurl}main/img/register_success.png" alt="注册成功图标">
<h2>快速注册成功</h2>
<hr>
<div class="x_password_frame">
<span>默认密码是 </span>
<span class="x_password">{$post_password}</span>
<p>默认密码不安全，建议您登录后修改密码信息。
<br>
邮箱信息一旦注册不可更改，成为账号的唯一凭据。
</p>
<br>
<a href="{$siteurl}user/login">
<div class="x_login_btn">
立即登录
</div>
</a>
</div>
</div>
HTML
;
