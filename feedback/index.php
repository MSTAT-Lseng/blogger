<?php
@(require '../config.php');
$page_title = "反馈";
$root_path = "../";
@(require '../main/php/base.php');
@(require '../main/php/user.php');
@(require '../main/php/forum.php');
require '../main/html/feedback.php';
$base->requireHtmlFrame($html, true, true);
