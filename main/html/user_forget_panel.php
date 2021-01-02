<?php
$html .= <<<HTML
<div class="user_forget_main">
<h2>完成密码重设</h2>
<p>填写信息完成最终密码更改步骤，重新登录账号。</p>
<form method="post" action="./?token={$query_key}">
<label>请重新输入您的完整邮箱：</label>
<input type="text" name="mail_repeat" class="user_forget_panel_input">
<label>请输入您的新密码：</label>
<input type="text" name="new_password" class="user_forget_panel_input">
<input type="submit" value="提交更改" style="display: block; margin-top: 20px; margin-left: 0">
</form>
</div>
HTML
;
