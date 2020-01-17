<?php
@(require 'config.php');
@(require 'main/php/base.php');
@(require 'main/php/user.php');
@(require 'main/php/forum.php');
@(require 'main/php/versionmgr.php');
$version_is_updated = $versionmgr->checkIsUpdated();
// 域名验证是否通过
$domain_checked = true;
// 检查是否开启域名验证
if ($v_domain_checker) {
    // 检查域名是否正确
    if (site_domain == $_SERVER['SERVER_NAME']) {
        require 'main/html/main_banner.php';
        require 'main/html/main_focus.php';
    } else {
        // 域名验证不正确
        $html .= "当前程序副本无法在此机器上运行。";
        $domain_checked = false;
    }
} else {
    // 未开启域名验证
    require 'main/html/main_banner.php';
    require 'main/html/main_focus.php';
}
$base->requireHtmlFrame($html, $domain_checked, $domain_checked);
