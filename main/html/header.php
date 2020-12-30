<div class="header">
<div class="headerbox">
<a href="<?php echo site_url; ?>" class="headerlogo"><?php echo site_name_cn; ?></a>
<div class="headeritembox">
<ul class="headeritem" id="headeritem-main">
<li class="headeritemselect"><a href="<?php echo site_url; ?>?show_module=yes">预览</a></li>
<li><a href="<?php echo forum_url; ?>">博客</a></li>
<li><a href="<?php echo vbaike_url; ?>">微百科</a></li>
<li><a href="<?php echo topic_url; ?>">话题</a></li>
<li><a href="<?php echo talkgroup_url; ?>">讨论组</a></li>
<li class="headeritem-hr">|</li>
<li><a href="<?php echo about_url; ?>" target="_blank">关于</a></li>
<li><a href="<?php echo feedback_url; ?>" target="_blank">反馈</a></li>
</ul>
</div>
<div class="headeruser_box">
<?php
if ($this->islogined) {
    echo "<a href=\"" . site_url . "user/?" . $this->user_login_uid . "\" class=\"header_userframe\">\n<img src=\"" . $this->user_login_avatar . "\" title=\"点击进入个人主页\">\n</a>";
    @(require 'header_user_popmenu.php');
} else {
    echo '<a href="' . site_url . 'user/login">登录</a>
<a href="' . site_url . 'user/register">注册</a>
';
}
?>
</div>
<div class="headersearch_box">
<div class="headersearch_box_mobile">
<form method="get" action="<?php echo site_url; ?>search/">
<input type="text" name="key" class="headersearch" placeholder="搜索">
<input type="submit" class="header_submitsearch">
</form>
</div>
</div>
<span class="header-toggle">菜单</span>
<div class="clear"></div>
</div>
</div>
