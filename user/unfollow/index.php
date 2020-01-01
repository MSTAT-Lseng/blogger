<?php
@(require '../../config.php');
$page_title = '取消关注用户';
$root_path = '../../';
@(require '../../main/php/base.php');
@(require '../../main/php/user.php');
// 用户是否登录和传参
if ($base_user->islogin() && strlen($_SERVER['QUERY_STRING']) > 0) {
    $query_follow = $_SERVER['QUERY_STRING'];
    if ($base_user->uid_exixts($query_follow) && $base_user->isfollowdUser($base_user->get_loginuid(), $query_follow)) {
        $base_user->unFollowUser($base_user->get_loginuid(), $query_follow);
        header('location:' . site_url . 'user/?' . $query_follow);
    } else {
        header('location:' . site_url);
    }
} else {
    header('location:' . site_url);
}
