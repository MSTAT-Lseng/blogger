<?php
$userinfo = $base_user->user_info_array($user_uid);
$username = $base_user->format_userinfo('name', $userinfo['name']);
$usersex = $base_user->format_userinfo('sex', $userinfo['sex']);
$userlevel = $base_user->format_userinfo('level', $userinfo['level']);
$userqq = $base_user->format_userinfo('qq', $userinfo['qq']);
$userdate = $userinfo['ctime'];
if ($userinfo['locked'] == "0") {
    if ($userinfo['level'] == "0") {
        $userlocked = "永久禁言";
    } else {
        $userlocked = "临时禁言";
    }
} else {
    $userlocked = "未封禁";
}
if ($userinfo['level'] == "12") {
    $useradmin = "管理组";
} else {
    if ($userinfo['level'] == "13") {
        $useradmin = "站长";
    } else {
        $useradmin = "否";
    }
}
$html .= <<<HTML

<div class="user_main_info">
<h2>基本属性</h2>
<div class="x_block">昵称：<span class="x_large">{$username}</span></div>
<div class="x_block">UID：<span class="x_large">{$user_uid}</span></div>
<div class="x_block">性别：<span class="x_large">{$usersex}</span></div>
<div class="x_block">等级：<span class="x_large">Lv. {$userlevel}</span></div>
<div class="x_block">QQ：<span class="x_large">{$userqq}</span></div>
<div class="x_block">注册日期：<span class="x_large">{$userdate}</span></div>
<h2 class="x_large_margin">账户状态</h2>
<div class="x_block">禁言：<span class="x_large">{$userlocked}</span></div>
<div class="x_block">管理员：<span class="x_large">{$useradmin}</span></div>
</div>
<script type="text/javascript">document.title = "{$plain_user_name}的个人信息";</script>

HTML
;
