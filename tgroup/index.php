<?php
@(require '../config.php');
$page_title = site_name_cn . " 讨论组";
$root_path = "../";
@(require '../main/php/base.php');
@(require '../main/php/user.php');
@(require '../main/php/string_util.php');
@(require '../main/html/failed_module.php');
@(require '../main/plugin/jBBCode/jBBCode/Parser.php');
@(require '../main/php/bbcode.php');
@(require '../main/html/tgroup/developer.php');
$base->requireHtmlFrame($html, true, true);
