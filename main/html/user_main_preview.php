<?php
if ($base_user->islogin() && $base_user->get_loginuid() == $uid_pre) {
    $user_preview_controller = '
<div style="text-align: right">
<a class="button_grey_small" style="margin-right: 5px" href="./settings">编辑信息</a>
<a class="button_grey_small" href="./signout">退出登录</a>
</div>';
} else {
    if ($base_user->islogin() && $base_user->isfollowdUser($base_user->get_loginuid(), $uid_pre)) {
        $user_preview_controller = '
<div style="text-align: right">
<a class="button_grey_small" style="margin-right: 5px" href="./unfollow/?' . $uid_pre . '">取消关注</a>
<a class="button_grey_small" href="./send/?' . $uid_pre . '">发送邮件</a>
</div>';
    } else {
        if ($base_user->islogin()) {
            $user_preview_controller = '
<div style="text-align: right">
<a class="button_grey_small" style="margin-right: 5px" href="./follow/?' . $uid_pre . '">关注用户</a>
<a class="button_grey_small" href="./send/?' . $uid_pre . '">发送邮件</a>
</div>';
        } else {
            $user_preview_controller = '';
        }
    }
}
$html .= <<<HTML
<div class="user_main_preview">
<div class="user_main_preview_left">
<div class="user_main_preview_left_module">{$user_preview_controller}
<h3 class="forum_user_preview_thread" style="border-bottom: 0">话题订阅</h3>

HTML;
@(require 'topic/user_topic_preview.php');
$html .= <<<HTML

<h3 class="forum_user_preview_thread" style="margin-bottom: 0">博客贴子</h3>

HTML;
@(require 'forum/user_thread_preview.php');
$html .= <<<HTML

<h3 class="forum_user_preview_thread" style="margin-bottom: 0; border-bottom: 0">微百科</h3>

HTML;
@(require 'vbaike/user_vbaike_preview.php');
$html .= <<<HTML

</div>
</div>
<div class="user_main_preview_right">
<div class="menu_inner user_main_preview_right_link">
<span>用户固定链接：<br></span>
<a href="{$user_options_preview}">{$user_options_preview}</a>
</div>

HTML;
$html .= buildShareView(site_url . 'user/?' . $uid_pre);
$html .= <<<HTML

</div>
<div class="clear"></div>
</div>
<script type="text/javascript">document.title = "{$plain_user_name}的总览";</script>
HTML
;
