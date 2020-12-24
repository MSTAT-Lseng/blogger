<?php
@(require '../config.php');
$article_title = "清除本地存储的网站缓存";
$page_title = $article_title . " - " . site_name_cn;
$root_path = "../";
@(require '../main/php/base.php');
@(require '../main/php/user.php');
@(require '../main/php/forum.php');
@(require '../main/php/string_util.php');
@(require '../main/html/failed_module.php');
@(require '../main/plugin/jBBCode/jBBCode/Parser.php');
@(require '../main/php/bbcode.php');
@(require '../main/html/doc/clearcache.php');
$base->requireHtmlFrame($html, true, true);
