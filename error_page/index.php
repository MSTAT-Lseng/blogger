<?php
$page_title = '错误';
require '../config.php';
$root_path = '../';
require '../main/php/base.php';
require '../main/php/user.php';
if (isset($_GET['error']) && $_GET['error'] == "404") {
    $html .= <<<HTML
<div class="mdui-container page-container mdui-typo" style="text-align: center">
<h1 style="font-size: 42px; margin-bottom: 5px">404</h1>
<p>该页面不存在或已经被删除</p>
</div>

HTML;
} else {
    $html .= <<<HTML
<div class="mdui-container page-container mdui-typo">
<h2>错误</h2>
<p>网站发生未知的错误，请稍后重试或报告管理员。</p>
</div>

HTML;
}
$html .= <<<HTML
<style>.page-container { padding-top: 20px; padding-bottom: 20px }</style>
HTML;
$base->requireHtmlFrame_V2($html, true, true);
