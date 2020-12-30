<?php
$x_local_thread_username = $base_user->format_userinfo('name', $pre_thread_user['name']);
$x_local_thread_useravatar = $base_user->format_userinfo('avatar', $pre_thread_user['avatar']);
// 文章等级
if ($pre_rank == "1") {
    $x_local_thread_rankspan = '<span class="x_rank_excellent">博客推荐</span>';
} else {
    if ($pre_rank == "2") {
        $x_local_thread_rankspan = '<span class="x_rank_official">官方文章</span>';
    } else {
        $x_local_thread_rankspan = '';
    }
}
if ($pre_art_image != '') {
    $pre_art_image_htmldata = '<img src="' . $pre_art_image . '" alt="文章头图" class="forum_view_art_title">';
}
$pre_content_html = ForumBBCodeParser($pre_content);
$page_title_tab = addslashes(html_entity_decode($pre_title, ENT_QUOTES));
$html .= <<<HTML
<script type="text/javascript">
document.title = "{$page_title_tab}";
</script>
<div class="mdui-container page_container_light">
<div class="mdui-typo">
{$pre_art_image_htmldata}
<h2 class="forum_view_title">{$pre_title}</h2>
<hr>
</div>
<style>@media (max-width: 640px) { .page_container_light { padding-top: 0 } }</style>
<div class="forum_content_frame">
<div class="forum_content_userbox">
<div class="forum_content_left">
<img src="{$x_local_thread_useravatar}" title="用户头像">
</div>
<div class="forum_content_right">
<h3 class="x_username"><a href="../user/?{$pre_uid}">{$x_local_thread_username}</a></h3>
<span class="x_info">{$pre_ctime} 发表 {$x_local_thread_rankspan}</span>
</div>
</div>
</div>
<div class="forum_thread_viewer mdui-typo">
{$pre_content_html}
</div>
<div class="forum_share_frame">

HTML;
$html .= buildShareView(site_url . 'data/?module=thread&id=' . $pre_tid);
$html .= <<<HTML

<p style="margin-top: 5px">
<img src="../main/img/forum_collect.png" title="加收藏"> <a href="collect?tid={$pre_tid}">加收藏</a>
<img src="../main/img/forum_reedit.png" title="编辑"> <a href="change?tid={$pre_tid}">编辑</a>
<img src="../main/img/forum_delete.png" title="删除文章"> <a href="delete?tid={$pre_tid}">删除文章</a>
<img src="../main/img/forum_complaint.png" title="举报"> <a href="complaint?tid={$pre_tid}">举报</a>
</p>
</div>
<div class="forum_reply_frame">
</div>
<b style="font-size: 18px; display: inline-block; padding-bottom:10px">回复</b><br>

HTML;
$reply_obj = $base_sql->queryWhereData($base_sql->table_forum_reply, "`tid`='" . addslashes($pre_tid) . "'");
if ($reply_obj->num_rows > 0) {
    $local_first_reply_str = " style=\"border-top: 0; margin-top: 0; padding-top: 0\"";
    $local_first_reply = $local_first_reply_str;
    while ($a = $reply_obj->fetch_assoc()) {
        $local_id = $a['id'];
        $local_rid = $a['rid'];
        $local_uid = $a['uid'];
        $local_userobj = $base_user->user_info_array($a['uid']);
        $local_avatar = $base_user->format_userinfo('avatar', $local_userobj['avatar']);
        $local_name = $base_user->format_userinfo('name', $local_userobj['name']);
        $local_date = $a['ctime'];
        $local_lock = $a['locked'];
        if ($local_lock == "1") {
            $local_content = "该回复已被锁定，无法查看。";
        } else {
            if ($local_rid != "0") {
                $local_content = htmlentities($a['content'], ENT_QUOTES, 'utf-8');
                // 换行替换
                $local_content = str_replace(PHP_EOL, '<br>', $local_content);
                // 空格转换
                $local_content = str_replace(" ", '&nbsp;', $local_content);
            } else {
                $local_content = ForumReplyBBCodeParser(htmlentities($a['content'], ENT_QUOTES, 'utf-8'));
            }
        }
        if ($local_rid == "0") {
            $html .= <<<HTML

<div style="margin-bottom: 25px">
<div class="forum_viewer_comment_body mdui-card forum_reply_tag" id="f_reply_{$local_id}_content">
<ul class="mdui-list" id="f_reply_{$local_id}">
<li class="mdui-list-item mdui-ripple">
<div class="mdui-list-item-avatar"><a href="../user/?{$local_uid}"><img src="{$local_avatar}"></a></div>
<div class="mdui-list-item-content">
<div class="mdui-list-item-title"><a href="../user/?{$local_uid}">{$local_name}</a> <small>/ <a href="javascript:fs_2reply_editor('{$local_id}', '{$pre_tid}');" style="color: #555">回复</a></small></div>
<div class="mdui-list-item-text mdui-list-item-one-line"><span class="mdui-text-color-theme-text">发表于 {$local_date}</span></div>
</div>
</li>
<li class="mdui-divider-inset mdui-m-y-0"></li>
</ul>
<div class="mdui-card-content mdui-typo forum_reply_content">
{$local_content}
</div>
</div>
</div>
HTML;
            if ($local_first_reply == $local_first_reply_str) {
                $local_first_reply = "";
            }
        } else {
            $html .= <<<HTML

<script type="text/javascript">
\$(function() {
fs_2reply_shower(
"f_reply_{$local_rid}_content", "{$local_id}", "{$local_avatar}",
"{$local_uid}", "{$local_name}", "{$local_rid}", "{$pre_tid}", "{$local_date}",
"{$local_content}"
);
});</script>

HTML;
        }
    }
} else {
    $html .= "<span class=\"forum_reply_empty\">该文章还没有回复，从下方建立第一条回复。</span>";
}
$html .= <<<HTML

<script type="text/javascript">\$(function(){fs_reply_highlight(\$("body")[0]);});</script>
<div>
<form action="./reply/" method="post" class="forum_reply_view">
<input type="hidden" name="tid" value="{$pre_tid}">

HTML;
$html .= (new editorExtraFrame('reply_top_content', array('music' => 'true', 'video' => 'true')))->create();
$html .= <<<HTML
<textarea name="reply" id="reply_top_content"></textarea>
<input type="submit" value="回复"> <a href="./bbcode" class="x_bbcode">BBCode 指南</a>
</form>
</div>
</div>

HTML
;
