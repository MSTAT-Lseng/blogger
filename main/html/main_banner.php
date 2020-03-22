<?php
$date_w_a = array('日', '一', '二', '三', '四', '五', '六');
$date_y_m = date('Y 年 m 月');
$date_w = $date_w_a[date('w')];
$date_d = date('d');
$sitename = site_name_cn;
$sitename_en = site_name_en;
if ($base_user->islogin()) {
    $banner_username = $base_user->format_userinfo('name', $base_user->user_info_array($base_user->get_loginuid())['name']);
    $banner_userlink = "?" . $base_user->get_loginuid();
} else {
    $banner_username = "请登录";
    $banner_userlink = "login";
}
$html .= <<<HTML
<div class="mainbanner">
<div class="mainbanner_content">
<h2 class="mainbanner_hello">Hello！
HTML;
$html .= '<a href="' . site_url . 'user/' . $banner_userlink . '">' . $banner_username . '</a></h2>';
$html .= <<<HTML

<div class="mainbanner_infocontent">
<div class="mainbanner_left">
<div class="mainbanner_calendar_frame">
<div class="mainbanner_calendar_header">
<div id="mainbanner_calendar_left"></div>
<div id="mainbanner_calendar_right"></div>
<div class="clear"></div>
</div>
<div class="mainbanner_calendar_body">
<span>{$date_y_m}</span>
<span id="mainbanner_calendar_week">星期{$date_w}</span>
<p id="mainbanner_calendar_day">{$date_d}</p>
<p id="mainbanner_welcome_slogan">来到{$sitename} ，发现更多同好</p>
</div>
</div>
<div class="mainbanner_site_simpleinfo">
HTML;
if ($base_user->islogin()) {
    $html .= <<<HTML
<h3 id="mainbanner_welcome_title">开始浏览</h3>
<hr>
<ul id="mainbanner_controller_ul">
<li><a href="topic"><img src="main/img/banner_topic_ico.png"><span>话题订阅</span></a></li>
<li><a href="vbaike"><img src="main/img/banner_vbaike_ico.png"><span>微百科</span></a></li>
<li><a href="user/email"><img src="main/img/banner_mail_ico.png"><span>收件箱</span></a></li>
</ul>
<div class="clear"></div>
HTML;
} else {
    $html .= <<<HTML
<h3 id="mainbanner_welcome_title">欢迎来到 {$sitename_en} !</h3>
<hr>
<p>来到{$sitename} ，您可以：</p>
<ul id="mainbanner_simpleinfo">
<li><span id="mainbanner_simpleinfo1">发现与您志同道合的伙伴，和同好一起交流</span></li>
<li><span id="mainbanner_simpleinfo2">创建您自己的目标或收视、游戏和其它进度，坚持完成和管理进度</span></li>
<li><span id="mainbanner_simpleinfo3">建立兴趣小组、话题、百科等群组，和其它伙伴一起同步</span></li>
<li><span id="mainbanner_simpleinfo4">发布长/短篇日志，记录自己的生活，共同分享乐趣</span></li>
<li><span id="mainbanner_simpleinfo5">不断完善的知识库、帖子等信息等你探索和发现</span></li>
</ul>
HTML;
}
$html .= <<<HTML
</div>
</div>
<div class="mainbanner_right">

HTML;
if ($base_user->islogin()) {
    $html .= <<<HTML
<div id="mainbanner_extra_controller">
<ul>
<li><a href="forum">浏览社区帖子 »</a></li>
<li><a href="user{$banner_userlink}">查看个人主页 »</a></li>
<li><a href="user/send">发送新邮件 »</a></li>
<li><a href="user/settings">个人设置 »</a></li>
</ul>
</div>
<style>
@media (max-width:640px) {
 .mainbanner_right { display: none!important }
 .mainbanner_left { display: block!important }
 #mainbanner_welcome_title,.mainbanner_calendar_frame { display: none!important }
 .mainbanner_site_simpleinfo { padding: 0!important }
 #mainbanner_controller_ul li img { width: 55px; height: 55px }
 #mainbanner_controller_ul li { padding: 0 20px }
 .mainbanner_infocontent { padding-top: 10px }
}
</style>
HTML;
} else {
    @(require 'login_view.php');
}
$html .= <<<HTML

</div>
<div class="clear"></div>
</div>
</div>
</div>

HTML;
// 判断是否进行了版本更新，如果更新则提示清除缓存。
if ($version_is_updated) {
    $html .= <<<HTML
<script type="text/javascript">\$(function(){f_display_updateTips()});</script>
HTML;
}
