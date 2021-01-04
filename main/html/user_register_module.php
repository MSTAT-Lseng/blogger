<?php
if (allow_quickregister_permission) {
    // 快速注册相关提示
    $quick_register_hint = <<<HTML


<div class="quick_register_frame">
使用快速注册功能，无需输入复杂的信息，只需要邮箱即可。<a href="javascript:quickregister();">立即使用 ››</a>
</div>
<script type="text/javascript">
function quickregister(){var a=prompt("请输入你最常使用的邮箱");if(a!=null&&a!=""){window.location.href=SITE_URL+"user/register/?mode=quick&email="+a}}
</script>

HTML;
} else {
    // 不允许使用快速注册
    $quick_register_hint = "";
}
$html .= <<<HTML
<div class="user_register_frame">
<div class="user_register_module">{$quick_register_hint}
<h2>欢迎，新朋友！</h2>
<span>注册MX Blogger账号，和小伙伴一起交流，共同成长。</span>
<div></div>
<div id="user_register_left">
<div class="user_register_body">
<form method="post" action="./" id="user_register_module">
<label>用户名：</label>
<input type="text" maxlength="15" name="name" id="name">
<div class="user_register_body_hr"></div>
<label>密<span class="user_register_em"></span>码：</label>
<input type="password" name="pwd" id="pwd" maxlength="80">
<div class="user_register_body_hr"></div>
<label>重<span class="user_register_em"></span>复：</label>
<input type="password" name="pwd_repeat" id="pwd_repeat" maxlength="80">
<div class="user_register_body_hr"></div>
<label>邮<span class="user_register_em"></span>箱：</label>
<input type="text" name="mail" maxlength="80" id="mail">
<div class="user_register_submit">
<label id="user_register_finish_hint">全部填写完毕即可点击</label><input type="submit" value="注册">
</div>
</form>
</div>
</div>
<div id="user_register_right">
<div id="user_register_right_frame">
<b>注意事项：</b>
<div class="user_register_5hr"></div>
<span>
1. 用户名不能超过15个字符，注册后不支持更改。<br>
2. 密码尽量不要过于简单。<br>
3. 登录邮箱请牢记，它是你找回密码的重要凭据。
</span>
<div class="user_register_25hr"></div>
<a href="../login">已经注册？立即登录</a>
<span> 或 </span>
<a href="../forget">忘记密码</a>
</div>
</div>
<div class="clear"></div>
<div class="user_register_info_bottom">
<span>
注册成功后即可登录并使用你的账号了！<br>
互动时请文明发言，理性看待观点。违反法律或过激的言论将会被封禁或删除，严重者会禁言！<br>
我们只会显示您的公开信息在主页上，例如您的昵称，头像，签名等。<br>
祝您在 Blogger 玩得愉快~
</span>
</div>
</div>
</div>
<style type="text/css">
.footer { margin-top: 0!important }
</style>

HTML
;
