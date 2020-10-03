<?php
$siteurl = site_url;
$successurl = $siteurl . 'main/img/success.png';
$html .= <<<HTML
<div class="user_signout">
<div class="user_signout_left">
<img src="{$successurl}">
</div>
<div class="user_signout_right">
<div class="user_signout_right_frame">
<h2>温馨提示</h2>
<p>您当前尚未登录账户，要使用访客形式发布吗？</p>
<form action="./?type=visitors" method="post">
<input type="hidden" name="tid" value="{$pre_tid}">
<input type="hidden" name="reply" value="{$pre_reply_format}">
<input type="hidden" name="rid" value="{$pre_rid}">
<a href="{$siteurl}user/login" class="button_grey_small">登录账户</a>
<input type="submit" class="button_grey_small" value="使用访客形式发布">
</form>
</div>
</div>
<div class="clear"></div>
</div>
HTML
;
