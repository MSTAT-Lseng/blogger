<?php
$html .= <<<HTML
<div class="topic_preview_banner">
<div class="mdui-container page_container">
<h1>欢迎来到话题订阅</h1>
<span>选择一个您感兴趣的话题订阅，然后浏览或收藏它</span>
</div>
</div>
<div class="mdui-container mdui-typo">
<h2>最近创建</h2>
</div>
<div class="mdui-container">
<div class="topic_preview_main_new_frame">

HTML;
$new_topic_obj = $base_sql->queryData($base_sql->table_topic, "ORDER BY `" . $base_sql->table_topic . "`.`id` DESC LIMIT 0,11");
if ($new_topic_obj->num_rows > 0) {
    while ($a = $new_topic_obj->fetch_assoc()) {
        $pre_new_id = $a['id'];
        $pre_new_avatar = $base_topic->formatAvatar($a['avatar']);
        $pre_new_title = htmlentities($a['name'], ENT_QUOTES, 'utf-8');
        $html .= <<<HTML
<div class="topic_preview_main_new">
<a href="?hid={$pre_new_id}">
<img src="{$pre_new_avatar}">
<h3>{$pre_new_title}</h3>
</a>
</div>
HTML;
    }
} else {
    $html .= "<p class=\"topic_preview_main_new_empty\">全站还没有创建过话题订阅</p>";
}
$html .= <<<HTML

</div>
<div class="mdui-typo">
<h2>编辑推荐</h2>
</div>

HTML;
$recommend_obj = $base_sql->queryWhereData($base_sql->table_mainfocus, "`type`='topic_recommend'")->fetch_object();
$recommend_obj_title = $recommend_obj->title;
$recommend_obj_avatar = $recommend_obj->img;
$recommend_obj_link = $recommend_obj->link;
$recommend_obj_date = $recommend_obj->ctime;
if ($recommend_obj_title == "未设定") {
    $html .= "<p class=\"topic_preview_main_new_empty\">暂未设定编辑推荐条目</p>";
} else {
    $html .= <<<HTML
<div class="topic_preview_main_recommend">
<a href="{$recommend_obj_link}">
<div class="x_avatar">
<img src="{$recommend_obj_avatar}">
</div>
<div class="x_title">
<h3>{$recommend_obj_title}</h3>
<span>{$recommend_obj_date}</span>
<div></div>
<span class="x_recommend_block">编辑推荐</span>
</div>
</a>
</div>
HTML;
}
$html .= <<<HTML

<div class="mdui-typo">
<h2>分类浏览</h2>
</div>

<div class="topic_preview_type">
<a href="?type=1"><img src="../main/img/topic/item_1.png" title="技术交流"></a>
<a href="?type=2"><img src="../main/img/topic/item_2.png" title="影视新番"></a>
<a href="?type=3"><img src="../main/img/topic/item_3.png" title="动漫绘画"></a>
<a href="?type=4"><img src="../main/img/topic/item_4.png" title="音乐舞蹈"></a>
<a href="?type=5"><img src="../main/img/topic/item_5.png" title="游戏娱乐"></a>
<a href="?type=6"><img src="../main/img/topic/item_6.png" title="数码科技"></a>
<a href="?type=7"><img src="../main/img/topic/item_7.png" title="人文生活"></a>
<a href="?type=8"><img src="../main/img/topic/item_8.png" title="创意手工"></a>
<a href="?type=0"><img src="../main/img/topic/item_9.png" title="其它类型"></a>
</div>

HTML;
if ($base_user->islogin()) {
    $html .= <<<HTML
<div class="mdui-typo" style="padding-top: 25px">
<a href="create">创建新话题订阅</a>
</div>

HTML;
}
$html .= '</div>
';
