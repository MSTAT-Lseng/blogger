<?php
$html .= <<<HTML
<div class="search_frame">
<h2 class="x_title">站内搜索</h2>
<form method="get" action="./" class="x_search">
<input type="hidden" name="type" value="forum">
<input type="text" name="key" placeholder="请输入" value="{$pre_keyword_html}">
<input type="submit" value="搜索">
</form>
<div class="x_content">
<div class="x_left">
<div class="x_bar">
<span class="x_titlebar">分类</span>
<a href="?type=forum&key={$pre_keyword_html}"><div class="x_selector x_selected">博客</div></a>
<a href="?type=topic&key={$pre_keyword_html}"><div class="x_selector">话题订阅</div></a>
<a href="?type=vbaike&key={$pre_keyword_html}"><div class="x_selector">微百科</div></a>
<a href="?type=tgroup&key={$pre_keyword_html}"><div class="x_selector">讨论组</div></a>
<a href="?type=user&key={$pre_keyword_html}"><div class="x_selector">用户</div></a>
</div>
<div class="x_bar x_suggestion" style="margin-top: 25px">
<span class="x_titlebar">搜索建议</span>
<span style="color: #555; display: inline-block; padding: 10px; margin-bottom: -10px">
<span style="color: #e53935">请用最少字符进行查询，模糊搜索会降低准确度。</span><br>
<span style="color: #388e3c;">使用“%”符号分割不同的关键词进行搜索。</span></span>
</div>
</div>
<div class="x_center">

HTML;
if (isset($_GET['like'])) {
    $query_key = $base_sql->queryWhereData($base_sql->table_forum, "`title` LIKE '" . addslashes($pre_keyword) . "'");
} else {
    $query_key = $base_sql->queryWhereData($base_sql->table_forum, "`title` LIKE '%" . addslashes($pre_keyword) . "%'");
}
if ($query_key->num_rows > 0) {
    while ($a = $query_key->fetch_assoc()) {
        $pre_tid = $a['id'];
        $pre_title = htmlentities($a['title'], ENT_QUOTES, 'utf-8');
        $pre_title = str_replace($pre_keyword_html, "<span style=\"color: #e53935\">" . $pre_keyword_html . "</span>", $pre_title);
        $pre_uid = $a['uid'];
        $pre_content = htmlentities($str_util->cut_str($a['content'], 80, true), ENT_QUOTES, 'utf-8');
        $pre_date = $a['ctime'];
        $pre_user_obj = $base_user->user_info_array($pre_uid);
        $pre_user_avatar = $base_user->format_userinfo('avatar', $pre_user_obj['avatar']);
        $pre_user_name = $base_user->format_userinfo('name', $pre_user_obj['name']);
        $html .= <<<HTML
<div class="x_forum_item" style="margin-bottom: 10px">
<div class="x_left">
<img src="{$pre_user_avatar}">
</div>
<div class="x_right">
<a href="../forum/?tid={$pre_tid}">{$pre_title}</a> <span class="x_person">({$pre_user_name} 发布)</span>
<p>{$pre_content}</p>
<span class="x_date">{$pre_date}</span>
</div>
</div>
HTML;
    }
} else {
    $html .= <<<HTML
<p style="color: #555;">未找到搜索结果。</p>
HTML;
}
$html .= <<<HTML

</div>
<div class="x_right">
<div class="x_control">
HTML;
if (isset($_GET['like'])) {
    $html .= "<a href=\"?type=forum&key={$pre_keyword_html}\">显示模糊校对结果</a>";
} else {
    $html .= "<a href=\"?type=forum&key={$pre_keyword_html}&like=true\">显示精准校对结果</a>";
}
$html .= <<<HTML

</div>
<br>
<span style="color: #555"><b>提示：</b>提交空搜索将跳转到预览</span>
</div>
<div class="clear"></div>
</div>
</div>
HTML
;
