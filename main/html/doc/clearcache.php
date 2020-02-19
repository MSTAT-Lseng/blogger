<?php
$sitename_cn = site_name_cn;
$siteurl = site_url;
$html .= <<<HTML
<div class="doc_info_frame">
<h2>{$article_title}</h2>
<hr>
<p>{$sitename_cn} 网站会进行定期维护升级，当软件推出新版本并上线时，在本地端可能会有比较大的逻辑改动。如果您的浏览器支持数据缓存并对本网站生效时，升级所作出的改动可能会和本地缓存的数据相冲突，并发生无法预料的错误。</p>
<p>所以，当网站升级完毕时，您需要清除缓存在浏览器的本地数据。</p>
<h3>什么时候您需要清除本地缓存数据</h3>
<img src="{$siteurl}main/img/document/clearcache_0.png" title="网站已经升级了最新版本，但缓存数据仍然存储在本地。点击查看如何清除缓存">
<p>当您的网站首页出现如图所示的提示时，您就需要清除缓存数据了。该提示仅会浮现10秒种。</p>
<h3>如果您使用的是移动设备</h3>
<p>移动设备上的浏览器大多不支持对单个网站的缓存清除，为了不影响其它网站的数据，您可以在没有大范围功能影响时暂不用进行缓存清除。<a href="{$siteurl}clearversion.php">点击此处清除版本提示</a>。</p>
<h3>如果您使用的是 Chrome 浏览器</h3>
<p>如果您使用的是 Chrome 浏览器，您可以点击地址栏左边的安全提示按钮，然后点击“网站设置”。</p>
<img src="{$siteurl}main/img/document/clearcache_1.png" title="网站设置">
<p>点击“清除数据”</p>
<img src="{$siteurl}main/img/document/clearcache_2.png" title="清除数据">
<p>清除数据完成后您的登录状态会丢失。您需要重新登录您的账号。</p>
<h3>如果您使用的是其它类型的桌面端浏览器</h3>
<p>请咨询浏览器开发者如何清除数据。</p>
</div>
HTML
;
