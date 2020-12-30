<?php
$date_w_a = array('Sunday', 'Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday');
$date_m_a = array('January', 'February', 'March', 'April', 'May', 'June', 'July', 'August', 'September', 'October', 'November', 'December');
$date_m = $date_m_a[(int) date('m') - 1];
$date_w = $date_w_a[date('w')];
$date_d = date('d');
$date_y = date('Y');
$sitename = site_name_cn;
$sitename_en = site_name_en;
$html .= <<<HTML
<div class="main_banner_background">
<div class="mdui-container page_container">
<span>TODAY</span>
<h1 style="margin-left: 5px; margin-top: 10px">{$date_w}, {$date_m} {$date_d}, {$date_y}</h1>
</div>
</div>
HTML;
// 判断是否进行了版本更新，如果更新则提示清除缓存。
if ($version_is_updated) {
    $html .= <<<HTML
<script type="text/javascript">\$(function(){f_display_updateTips()});</script>
HTML;
}
