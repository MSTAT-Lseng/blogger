<?php
$html .= <<<HTML
<div class="search_frame">
<h2 class="x_title">站内搜索</h2>
<form method="get" action="./" class="x_search">
<input type="hidden" name="type" value="user">
<input type="text" name="key" placeholder="请输入" value="{$pre_keyword_html}">
<input type="submit" value="搜索">
</form>
<div class="x_content">
<div class="x_left">
<div class="x_bar">
<span class="x_titlebar">分类</span>
<a href="?type=forum&key={$pre_keyword_html}"><div class="x_selector">社区</div></a>
<a href="?type=topic&key={$pre_keyword_html}"><div class="x_selector">话题订阅</div></a>
<a href="?type=vbaike&key={$pre_keyword_html}"><div class="x_selector">微百科</div></a>
<a href="?type=tgroup&key={$pre_keyword_html}"><div class="x_selector">讨论组</div></a>
<a href="?type=user&key={$pre_keyword_html}"><div class="x_selector x_selected">用户</div></a>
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
    $query_key = $base_sql->queryWhereData($base_sql->table_user, "`name` LIKE '" . addslashes($pre_keyword) . "'");
} else {
    $query_key = $base_sql->queryWhereData($base_sql->table_user, "`name` LIKE '%" . addslashes($pre_keyword) . "%'");
}
if ($query_key->num_rows > 0) {
    while ($a = $query_key->fetch_assoc()) {
        $pre_uid = $a['uid'];
        $pre_user_obj = $base_user->user_info_array($pre_uid);
        $pre_user_avatar = $base_user->format_userinfo('avatar', $pre_user_obj['avatar']);
        $pre_user_name = $base_user->format_userinfo('name', $pre_user_obj['name']);
        $pre_user_name = str_replace($pre_keyword_html, "<blogger-search_highlight style=\"color: #e53935\">" . $pre_keyword_html . "</blogger-search_highlight>", $pre_user_name);
        $pre_user_date = $base_user->format_userinfo('ctime', $pre_user_obj['ctime']);
        $pre_user_level = $base_user->format_userinfo('level', $pre_user_obj['level']);
        $html .= <<<HTML
<div class="x_user_item">
<div class="x_uavatar">
<img src="{$pre_user_avatar}">
</div>
<div class="x_udetail">
<a href="../user/?{$pre_uid}">{$pre_user_name}</a>
<span><code>{$pre_user_date}</code> / <blogger-level class="x_level">Lv. {$pre_user_level}</blogger-level></span>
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
    $html .= "<a href=\"?type=user&key={$pre_keyword_html}\">显示模糊校对结果</a>";
} else {
    $html .= "<a href=\"?type=user&key={$pre_keyword_html}&like=true\">显示精准校对结果</a>";
}
$html .= <<<HTML

</div>
<br>
<span style="color: #555"><b>提示：</b>提交空搜索将跳转到主站</span>
</div>
<div class="clear"></div>
</div>
</div>
HTML
;
