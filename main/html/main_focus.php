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
<h3>新用户</h3>

HTML;
@(require 'main_new_user.php');
$html .= <<<HTML

<h3 class="mainfocus_title_margin">最近发表</h3>

HTML;
@(require 'forum/main_new_thread.php');
$html .= <<<HTML
</div>
</div>
<div class="clear"></div>
HTML
;
