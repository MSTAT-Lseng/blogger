<?php
@(require '../../config.php');
$page_title = "BBCode 代码指南";
$root_path = "../../";
@(require '../../main/php/base.php');
@(require '../../main/php/user.php');
@(require '../../main/html/forum/bbcode_guide.php');
$base->requireHtmlFrame($html, true, true);
