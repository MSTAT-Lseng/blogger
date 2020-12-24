<?php
@(require '../config.php');
$page_title = site_name_cn . " API文档";
$root_path = "../";
@(require '../main/php/base.php');
@(require '../main/php/user.php');
require '../main/html/api/home.php';
$base->requireHtmlFrame($html, true, true);
