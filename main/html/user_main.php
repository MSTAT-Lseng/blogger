<?php
$user_info_arr = $base_user->user_info_array($uid_pre);
$user_uid = $base_user->format_userinfo('uid', $user_info_arr['uid']);
$user_name = $base_user->format_userinfo('name', $user_info_arr['name']);
$user_avatar = $base_user->format_userinfo('avatar', $user_info_arr['avatar']);
$user_sign = $base_user->format_userinfo('sign', $user_info_arr['sign']);
$user_level = $base_user->format_userinfo('level', $user_info_arr['level']);
$user_date = $base_user->format_userinfo('date', $user_info_arr['ctime']);
$user_date = $str_util->cut_str($user_date, 10);
$plain_user_name = addslashes(str_replace(PHP_EOL, "", htmlspecialchars_decode($user_name, ENT_QUOTES)));
if ($user_info_arr['sex'] == '1') {
    $sex_str = '
<span class="user_sex_man">男</span>';
} else {
    if ($user_info_arr['sex'] == '2') {
        $sex_str = '
<span class="user_sex_woman">女</span>';
    } else {
        $sex_str = '';
    }
}
$html .= <<<HTML
<div class="user_header_module">
<div class="user_header_frame">
<div class="user_header_left">
<img src="{$user_avatar}" title="用户头像">
</div>
<div class="user_header_right">
<div class="user_header_right_content">
<h2>{$user_name}<span>UID：{$user_uid}</span></h2>
<span id="user_module_sign">{$user_sign}</span>
<span class="user_level_span">LV. {$user_level}</span>{$sex_str}
<span class="user_date_span">{$user_date}</span>
</div>
</div>
<div class="clear"></div>
</div>
</div>
HTML;
@(require 'user_options_bar.php');
if (isset($doc_type)) {
    switch ($doc_type) {
        case 'friends':
            @(require 'user_main_follow.php');
            break;
        case 'thread':
            @(require 'forum/user_main_thread.php');
            break;
        case 'collect_all':
            @(require 'user_main_collect.php');
            break;
        case 'collect_thread':
            @(require 'forum/user_main_collect.php');
            break;
        case 'collect_topic':
            @(require 'topic/user_main_collect.php');
            break;
        case 'collect_vbaike':
            @(require 'vbaike/user_main_collect.php');
            break;
        case 'info':
            @(require 'user_main_info.php');
            break;
        case 'topic':
            @(require 'topic/user_main_topic.php');
            break;
        case 'vbaike':
            @(require 'vbaike/user_main_vbaike.php');
            break;
        default:
            @(require 'user_main_preview.php');
            break;
    }
} else {
    @(require 'user_main_preview.php');
}
