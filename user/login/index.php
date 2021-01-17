<?php
@(require '../../config.php');
$page_title = '用户登录 - ' . site_name_cn;
$root_path = '../../';
@(require '../../main/php/base.php');
@(require '../../main/php/user.php');
@(require '../../main/php/string_util.php');
@(require '../../main/html/failed_module.php');
// 是否已经登录
if ($base_user->islogin()) {
    header('location: ' . site_url);
} else {
    // 是否是登录请求
    if (isset($_POST['email'], $_POST['password'])) {
        $post_email = $_POST['email'];
        $post_password = $_POST['password'];
        if (isset($_POST['set_cookie_time'])) {
            $post_time = 43200;
        } else {
            $post_time = 31536000;
        }
        // 是否设置12小时后登录状态到期
        // 提交登录请求
        if ($base_user->loginRequest($post_email, $post_password, $post_time)) {
            header('location: ../?' . htmlentities($_COOKIE['uid'], ENT_QUOTES, 'utf-8'));
        } else {
            $html .= (new failedModule())->create('登录错误', '呜呜呜.. 邮箱或密码不正确~请检查一下吧！');
            $base->requireHtmlFrame($html, true, true);
        }
    } else {
        @(require '../../main/html/user_login_module.php');
        $base->requireHtmlFrame($html, true, true);
    }
}
