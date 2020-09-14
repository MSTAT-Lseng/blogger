<?php
require 'common_code.php';
$content = "<h2>抽奖详情</h2>\n<hr>";
$content .= getContent();
$login_url = site_url . "user/login";
$register_url = site_url . "user/register";
// 判断用户是否登录
if ($base_user->islogin()) {
    $login_request = "";
    $login_request_hint = "";
} else {
    $login_request = "readonly";
    $login_request_hint = <<<HTML
<div class="login_request_hint">
<h3>参与抽奖需要登录账户，<a href="{$login_url}" target="_blank">立即登录</a> 或 <a href="{$register_url}" target="_blank">注册</a></h3>
</div>
HTML;
}
$content .= <<<HTML
<h3 class="lottery_part_title">提交抽奖</h3>
<form action="?lname={$lottery_name}" method="post" class="lottery_submit_form">
<input type="text" name="qq_number" placeholder="输入QQ号码" {$login_request}>
</form>
{$login_request_hint}
<style media="screen">
.lottery_submit_form { padding-top: 15px }
.lottery_submit_form input[type=text] { padding: 10px; width: 100%; border: 1px solid #aaa; border-radius: 5px }
</style>
HTML;
$html .= addCommonPlatformFramework($content);
$base->requireHtmlFrame($html, true, true);
