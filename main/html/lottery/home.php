<?php
$siteurl = site_url;
$contactemail = contact_mail;
$contactqq = contact_qq;
$html .= <<<HTML
<div class="lottery_introduction_frame">
<div class="x_top_banner">
<h2>精彩的抽奖页面<br>由您定制</h2>
<p class="x_quote">如何把抽奖页面做的更加引人夺目？萌新 Blogger 为您找到答案</p>
<hr class="x_hr">
<div class="x_item_frame">
<div class="x_left_big">
<h3 class="x_subtitle">公平公正的第三方抽奖系统</h3>
<p class="x_quote">我们采用机器随机选取数据的方案，全程无人工干预，安全放心。
<br>
抽奖制定者也可以索取所有抽奖名单数据。
</p>
<p><a href="javascript:alert('我们使用服务器的定时任务功能，与自动化脚本相结合，在无人工干预的情况下随机抽取数据。保证真实可信。');">查看详细机制 ››</a></p>
</div>
<div class="x_right_small">
<img src="{$siteurl}main/img/lottery_icon.png" alt="抽奖图标" width="200" height="200">
</div>
<div class="x_clear"></div>
</div>
<hr class="x_hr">
<div class="x_item_frame">
<div class="x_left_small">
<img src="{$siteurl}main/img/lottery_beautiful.png" alt="魔棒图标" width="175" height="175">
</div>
<div class="x_right_big">
<h3 class="x_subtitle">高度兼容和定制化的页面</h3>
<p class="x_quote">我们的技术人员可以最大限度的保证您的成品页面和需求相符，
<br>
并且最大限度的兼容所有的浏览器。</p>
<p><a href="javascript:alert('我们可以支持基于WebKit、Chromium内核的所有浏览器和火狐浏览器，使用这些浏览器的用户可以达到所有浏览器内核的80%以上。并且我们可以最小支持到iPhone SE这样的4英寸小屏手机中，低于此尺寸的设备浏览起来也不会变形，而是会多出横向滑动栏，保证用户体验。')">查看支持设备和内核 ››</a></p>
</div>
<div class="x_clear"></div>
</div>
<hr>
<div class="x_item_frame">
<h3 class="x_subtitle">免费且稳定易用</h3>
<p class="x_quote">我们在制作和托管的过程中不会收取任何费用，而且可以稳定灵活的提供服务。
<br>
您可以随时进行暂停抽奖或删除页面等操作。</p>
</div>
<a href="javascript:alert('邮箱：{$contactemail}，QQ：{$contactqq}。

如果要发送邮件，请在标题中注明“抽奖相关”。');">
<div class="x_contact_button">
联系我们
</div>
</a>
</div>
</div>
HTML
;
