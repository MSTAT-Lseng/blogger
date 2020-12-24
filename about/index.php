<?php
@(require '../config.php');
$page_title = "关于";
$root_path = "../";
@(require '../main/php/base.php');
@(require '../main/php/user.php');
@(require '../main/php/topic.php');
@(require '../main/php/forum.php');
@(require '../main/php/string_util.php');
@(require '../main/html/failed_module.php');
@(require '../main/plugin/jBBCode/jBBCode/Parser.php');
@(require '../main/php/bbcode.php');
@(require '../main/html/about/main.php');
$base->requireHtmlFrame_V2($html, true, true);
