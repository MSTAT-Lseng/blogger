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
<h2>您已登出</h2>
<p>您已经成功登出此账号，我们欢迎您再次回来！</p>
<a href="{$siteurl}" class="button_grey_small">点此立即返回博客板块</a>
</div>
</div>
<div class="clear"></div>
</div>
<script type="text/javascript">$(function(){f_usersign_checkcache(window.location.href)});</script>
HTML
;
