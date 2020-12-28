<?php
$sitename = site_name_cn;
$html .= <<<HTML
<div class="api_frame">
<h2>{$page_title}</h2>
<hr>
<p>{$sitename} 为第三方开发者开放了本站的部分数据访问和提交权限供开发者使用。如无特殊说明，本站默认采用 <b>JSON</b> 格式编码和返回数据。</p>
<p>本站提供的接口（点击查看详细文档）：</p>
<ul>
<li><a href="get_main_focus"><span class="x_type">预览：</span>获取预览聚焦数据</a></li>
<li><a href="get_forum_list"><span class="x_type">博客：</span>获取文章信息流</a></li>
</ul>
</div>
HTML
;
