<?php
$html .= <<<HTML
<div class="mdui-container page_container">
<h1>百科条目</h1>
HTML;
$mainfocus_vbaike_sql = $sql->query("SELECT * FROM `{$base_sql->table_mainfocus}` WHERE type='vbaike'");
if ($mainfocus_vbaike_sql->num_rows > 0) {
    $html .= '<div>';
    while ($a = $mainfocus_vbaike_sql->fetch_assoc()) {
        $html .= '<div class="mdui-card main_focus_item">
<a href="' . htmlentities($a['link'], ENT_QUOTES, 'utf-8') . '">
<div class="mdui-card-media"><img src="' . htmlentities($a['img'], ENT_QUOTES, 'utf-8') . '"/>
<div class="mdui-card-media-covered"><div class="mdui-card-primary">
<div>' . htmlentities($a['title'], ENT_QUOTES, 'utf-8') . '</div></div></div></div>
</a>
</div>';
    }
    $html .= '</div>';
}
$html .= <<<HTML
<h1 class="mainfocus_title_margin">话题订阅</h2>

HTML;
$mainfocus_topic_sql = $sql->query("SELECT * FROM `{$base_sql->table_mainfocus}` WHERE type='topic'");
if ($mainfocus_topic_sql->num_rows > 0) {
    $html .= '<div>';
    while ($a = $mainfocus_topic_sql->fetch_assoc()) {
        $html .= '<div class="mdui-card main_focus_item">
<a href="' . htmlentities($a['link'], ENT_QUOTES, 'utf-8') . '">
<div class="mdui-card-media"><img src="' . htmlentities($a['img'], ENT_QUOTES, 'utf-8') . '"/>
<div class="mdui-card-media-covered"><div class="mdui-card-primary">
<div>' . htmlentities($a['title'], ENT_QUOTES, 'utf-8') . '</div></div></div></div>
</a>
</div>';
    }
    $html .= '</div>';
}
$html .= <<<HTML

<h1>最新动态</h1>

HTML;
@(require 'forum/main_new_thread.php');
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
</div>
HTML
;
