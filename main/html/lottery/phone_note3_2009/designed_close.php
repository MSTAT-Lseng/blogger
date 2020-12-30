<?php
require 'common_code.php';
$content = "<h2>抽奖详情\n<small style=\"color: red;font-size: 13px\">当前抽奖日期已截止，无法继续提交请求。</small></h2>\n<hr>";
$content .= getContent();
$content .= <<<HTML
<div class="lottery_limit_hint">
<h2>当前抽奖已经截止</h2>
<h3>请等待 2020-09-10 开奖后在站内查看开奖情况</h3>
</div>
<style media="screen">
.lottery_limit_hint { padding: 15px; border: 1px solid #aaa; border-radius: 5px }
.lottery_limit_hint h2 { margin: 0; color: #222; text-align: center }
.lottery_limit_hint h3 { margin-top: 5px; text-align: center }
</style>
HTML;
$html .= addCommonPlatformFramework($content);
$base->requireHtmlFrame($html, true, true);
