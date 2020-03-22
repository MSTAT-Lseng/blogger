<?php
$html .= <<<HTML
<div class="mainfocus">
<div class="mainfocus_left">
<h2>百科条目</h2>
<div class="mainfocus_bigitem_box">
<div class="float"></div>

HTML;
$mainfocus_vbaike_sql = $sql->query("SELECT * FROM `{$base_sql->table_mainfocus}` WHERE type='vbaike'");
if ($mainfocus_vbaike_sql->num_rows > 0) {
    while ($a = $mainfocus_vbaike_sql->fetch_assoc()) {
        $html .= '<div class="mainfocus_bigitem">
<a href="' . htmlentities($a['link'], ENT_QUOTES, 'utf-8') . '">
<img src="' . htmlentities($a['img'], ENT_QUOTES, 'utf-8') . '">
' . htmlentities($a['title'], ENT_QUOTES, 'utf-8') . '
</a>
</div>
';
    }
}
$html .= <<<HTML
<div class="clear"></div>
</div>
<h2 class="mainfocus_title_margin">话题订阅</h2>
<div class="mainfocus_bigitem_box"></div>
<div class="float"></div>

HTML;
$mainfocus_topic_sql = $sql->query("SELECT * FROM `{$base_sql->table_mainfocus}` WHERE type='topic'");
if ($mainfocus_topic_sql->num_rows > 0) {
    while ($a = $mainfocus_topic_sql->fetch_assoc()) {
        $html .= '<div class="mainfocus_bigitem">
<a href="' . htmlentities($a['link'], ENT_QUOTES, 'utf-8') . '">
<img src="' . htmlentities($a['img'], ENT_QUOTES, 'utf-8') . '">
' . htmlentities($a['title'], ENT_QUOTES, 'utf-8') . '
</a>
</div>
';
    }
}
$html .= <<<HTML
<div class="clear"></div>
<div>
<a href="./doc/"><img src="main/img/document/banner.png" class="main_doc_index" title="网站说明书"></a>
</div>
</div>
<div class="mainfocus_right">

HTML;
$html .= <<<HTML

<h3 class="mainfocus_title_margin">最近动态</h3>

HTML;
@(require 'forum/main_new_thread.php');
@(require 'main_new_user.php');
if ($base_user->islogin()) {
    $user_uid = $base_user->get_loginuid();
} else {
    $user_uid = "0";
}
if ($user_uid != "0") {
    $collect_url = "user/collect/?" . $user_uid;
    $user_home_url = "user/?" . $user_uid;
    $user_tgroup_url = "user/tgroup/?" . $user_uid;
} else {
    $collect_url = "user/login";
    $user_home_url = $collect_url;
    $user_tgroup_url = $collect_url;
}
$html .= <<<HTML
<table class="mainfocus_user_shortcut">
<tr>
<td>
<a href="{$user_home_url}">
<img src="main/img/my_home.png"><br>
<span>个人主页</span>
</a>
</td>
<td>
<a href="{$collect_url}">
<img src="main/img/collect_star.png"><br>
<span>我的收藏</span>
</a>
</td>
<td>
<a href="{$user_tgroup_url}">
<img src="main/img/main_tgroup.png"><br>
<span>我的讨论组</span>
</a>
</td>
</tr>
</table>
</div>
</div>
<div class="clear"></div>
HTML
;
