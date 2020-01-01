<?php
@(require '../config.php');
$page_title = "运行 iframe";
$root_path = "../";
@(require '../main/php/base.php');
@(require '../main/php/user.php');
if (isset($_GET['u'])) {
    $link = htmlentities($_GET['u'], ENT_QUOTES, 'utf-8');
} else {
    $link = '#';
}
$html .= <<<HTML
<style>
html { height: 100%; width: 100% }
body { height: 100%; width: 100%; margin: 0; padding: 0; background: #f8f8f8; overflow: hidden }
a { display: block; width: 100%; height: 100%; text-align: center; padding-top: 25% }
a:hover { text-decoration: none }
.blogger { height: 100%; min-width: auto }
.run_addon_iframe { color: #454545; font-size: 16px }
.run_addon_safe { color: #656565; margin-top: 5px; display: inline-block }
</style>
<a href="{$link}"><span class="run_addon_iframe">点击运行 iframe</span>
<br><span class="run_addon_safe">您需要确定发帖人是可信任的<br>有害链接可能做出危害安全的操作</span></a>
HTML;
$base->requireHtmlFrame($html, false, false);
