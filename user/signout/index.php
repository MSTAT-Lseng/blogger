<?php
@(require '../../config.php');
$page_title = '用户登出 - ' . site_name_cn;
$root_path = '../../';
@(require '../../main/php/base.php');
@(require '../../main/php/user.php');
$base_user->signout();
@(require '../../main/html/user_signout.php');
$base->requireHtmlFrame($html, true, true);
