<?php
$siteurl = site_url;
$user_options_preview = $siteurl . 'user/?' . $uid_pre;
$user_options_thread = $siteurl . 'user/thread/?' . $uid_pre;
$user_options_vbaike = $siteurl . 'user/vbaike/?' . $uid_pre;
$user_options_topic = $siteurl . 'user/topic/?' . $uid_pre;
$user_options_talkgroup = $siteurl . 'user/tgroup/?' . $uid_pre;
$user_options_friends = $siteurl . 'user/friends/?' . $uid_pre;
$user_options_collect = $siteurl . 'user/collect/?' . $uid_pre;
$user_options_info = $siteurl . 'user/info/?' . $uid_pre;
// 映射表
$user_options_main_focus = " class=\"user_options_bar_frame_focus\"";
if (isset($user_options_select_main)) {
    $user_options_select_main = $user_options_main_focus;
}
if (isset($user_options_select_thread)) {
    $user_options_select_thread = $user_options_main_focus;
}
if (isset($user_options_select_vbaike)) {
    $user_options_select_vbaike = $user_options_main_focus;
}
if (isset($user_options_select_topic)) {
    $user_options_select_topic = $user_options_main_focus;
}
if (isset($user_options_select_talkgroup)) {
    $user_options_select_talkgroup = $user_options_main_focus;
}
if (isset($user_options_select_friends)) {
    $user_options_select_friends = $user_options_main_focus;
}
if (isset($user_options_select_collect)) {
    $user_options_select_collect = $user_options_main_focus;
}
if (isset($user_options_select_info)) {
    $user_options_select_info = $user_options_main_focus;
}
$html .= <<<HTML

<div class="user_options_bar_frame">
<ul>
<li{$user_options_select_main}><a href="{$user_options_preview}">总览</a></li>
<li{$user_options_select_thread}><a href="{$user_options_thread}">文章</a></li>
<li{$user_options_select_vbaike}><a href="{$user_options_vbaike}">微百科</a></li>
<li{$user_options_select_topic}><a href="{$user_options_topic}">话题</a></li>
<li{$user_options_select_talkgroup}><a href="{$user_options_talkgroup}">讨论组</a></li>
<li{$user_options_select_friends}><a href="{$user_options_friends}">关注</a></li>
<li{$user_options_select_collect}><a href="{$user_options_collect}">收藏</a></li>
<li{$user_options_select_info}><a href="{$user_options_info}">个人信息</a></li>
</ul>
<div class="clear"></div>
</div>
HTML
;
