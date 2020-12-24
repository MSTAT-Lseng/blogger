<?php
@(require 'config.php');
@(require 'main/php/base.php');
@(require 'main/php/user.php');
@(require 'main/php/forum.php');
@(require 'main/php/versionmgr.php');
require 'main/html/prompt_module.php';
$siteurl = site_url;
$versionmgr->setLatestVersion();
$html .= (new PromptModule())->create('设置成功', '已经取消提醒版本信息。<a href="' . $siteurl . '">返回博客板块</a>');
$base->requireHtmlFrame($html, true, true);
