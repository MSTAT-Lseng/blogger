<div class="mdui-toolbar">
<a href="javascript:header_toggle_list();" class="mdui-btn mdui-btn-icon"><i class="mdui-icon material-icons">menu</i></a>
<span class="mdui-typo-title header_title"><a href="<?php echo site_url ?>"><?php echo site_name_cn; ?></a></span>
<div class="mdui-toolbar-spacer"></div>
<a href="<?php echo site_url . 'search/' ?>" class="mdui-btn mdui-btn-icon"><i class="mdui-icon material-icons">search</i></a>
<a href="javascript:location.reload();" class="mdui-btn mdui-btn-icon"><i class="mdui-icon material-icons">refresh</i></a>
<a mdui-menu="{target: '#header_user_menu'}" href="javascript:;" class="mdui-btn mdui-btn-icon"><i class="mdui-icon material-icons">more_vert</i></a>
<ul class="mdui-menu" id="header_user_menu">
<?php
if ($this->islogined) {
    echo '<li class="mdui-menu-item">
<a href="' . site_url . 'user/?' . $this->user_login_uid . '"><img src="' . $this->user_login_avatar . '" class="header_user_avatar"> <span class="header_user_hometext">个人主页</span></a>
</li>
<li class="mdui-menu-item"><a href="' . site_url . 'user/email" class="mdui-ripple">收件箱</a></li>
<li class="mdui-menu-item"><a href="' . site_url . 'user/settings">个人设置</a></li>
<li class="mdui-divider"></li>
<li class="mdui-menu-item"><a href="' . site_url . 'user/signout" class="mdui-ripple">登出</a></li>';
} else {
    echo '<li class="mdui-menu-item"><a href="' . site_url . 'user/login" class="mdui-ripple">登录</a></li>
<li class="mdui-menu-item"><a href="' . site_url . 'user/register" class="mdui-ripple">注册</a></li>';
}?>
</ul>
</div>
<div class="mdui-drawer" id="header_drawer">
<ul class="mdui-list">
<li class="mdui-list-item mdui-ripple">
<i class="mdui-list-item-icon mdui-icon material-icons">remove_red_eye</i>
<div class="mdui-list-item-content"><a href="<?php echo site_url ?>?show_module=yes">预览</a></div>
</li>
<li class="mdui-list-item mdui-ripple">
<i class="mdui-list-item-icon mdui-icon material-icons">star</i>
<div class="mdui-list-item-content"><a href="<?php echo forum_url ?>">博客</a></div>
</li>
<li class="mdui-list-item mdui-ripple">
<i class="mdui-list-item-icon mdui-icon material-icons">send</i>
<div class="mdui-list-item-content"><a href="<?php echo vbaike_url ?>">微百科</a></div>
</li>
<li class="mdui-list-item mdui-ripple">
<i class="mdui-list-item-icon mdui-icon material-icons">drafts</i>
<div class="mdui-list-item-content"><a href="<?php echo topic_url ?>">话题订阅</a></div>
</li>
<li class="mdui-subheader">更多</li>
<li class="mdui-list-item mdui-ripple">
<i class="mdui-list-item-icon mdui-icon material-icons">info_outline</i>
<div class="mdui-list-item-content"><a href="<?php echo about_url?>">关于</a></div>
</li>
<li class="mdui-list-item mdui-ripple">
<i class="mdui-list-item-icon mdui-icon material-icons">message</i>
<div class="mdui-list-item-content"><a href="<?php echo feedback_url ?>">反馈</a></div>
</li>
</ul>
</div>
