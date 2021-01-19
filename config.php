<?php

// 是否展示运行时错误
$v_error_reporting = false;
// 是否进行域名校验
$v_domain_checker = false;

// name 定义
define('site_name_cn', '萌新的博客小屋');
define('site_name_en', 'MX Blogger');

// 变量定义
define('allowed_max_delete_tid', 100); // 容许的最大文章删除数量，如果删除的文章总和超过此数值，请适量增加，过大会造成性能问题。如果不修改可能造成 Bug。

// url 定义
define('site_domain', '127.0.0.1');
define('site_url', 'http://127.0.0.1/blogger/'); // 请按照需要修改此配置
define('vbaike_url', site_url . 'vbaike/');
define('forum_url', site_url . 'forum/');
define('topic_url', site_url . 'topic/');
define('talkgroup_url', site_url . 'tgroup/');
define('wangzhong_url', 'http://example.com/'); // 请按照需要修改此配置
define('about_url', site_url . 'about/');
define('feedback_url', site_url . 'feedback/');
define('lottery_url', site_url . 'lottery/');

// 功能定义
define('visitors_uid', 2); // 访客账户 UID。
define('allow_visitors_permission', true); // 是否允许访客账号发布信息
define('allow_quickregister_permission', true); // 是否允许快速注册选项
define('use_legacy_default', false); // 是否使用旧的默认首页（即预览页为首页）
define('allow_admin_publish_only', true); // 仅允许管理员发布文章和创建话题订阅
define('enabled_umeng_web', false); // 开启友盟网站统计

// version 定义
define('app_version_code', '107');
define('app_version_name', 'v1.0.7');
define('app_version_type', 'stable');

// copyright 定义
define('copyright', '© 2019-2021 MSTAT / 过气萌新 / Blogger-PROJECT, some rights reserved.');

// 联系方式定义
define('contact_qq', 'YOUR_QQ_NUMBER');
define('contact_mail', 'user@example.com');
define('contact_mail_private', 'user@example.com');

// mysql 定义
define('sql_server', 'localhost:3306'); // 请按照需要修改此配置
define('sql_user', 'root'); // 请按照需要修改此配置
define('sql_pwd', 'REPLACE_WITH_YOUR_DB_PASSWORD'); // 请按照需要修改此配置
define('sql_name', 'blogger'); // 请按照需要修改此配置

$GLOBALS['sql'] = mysqli_connect(sql_server, sql_user, sql_pwd, sql_name);

// email定义
define('mail_smtp', 'smtp.163.com');
define('mail_user', 'admin@example.com');
define('mail_pwd', 'REPLACE_WITH_YOUR_SMTP_AUTH_CODE');
define('mail_protocol', 'ssl');
define('mail_port', 465);

if (!$v_error_reporting) {
  error_reporting(0);
}
