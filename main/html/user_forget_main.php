<?php
$html .= <<<HTML
<div class="user_forget_main">
<h2>重置账户密码</h2>
<p>该功能可以快速帮助你重置账户密码</p>
<form method="post" action="./">
<label>注册时所使用的邮箱：</label>
<input type="text" name="email">
<input type="submit" value="提交">
</form>
<span><b>请注意：</b>您的邮箱是您注册时填写的邮箱，且直到现在邮箱仍然可以正常接收和阅读邮件。否则无法完成自动找回操作。</span>
</div>

HTML
;
