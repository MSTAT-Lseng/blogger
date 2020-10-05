<?php
// 获得通用抽奖内容部分
function getContent()
{
    $content = <<<HTML
<span id="lottery_name">抽奖名称：红米Note3(全网通3+32)*1</span>
<h3 class="lottery_part_title">抽奖内容</h3>
<div class="content_scroll">
<div class="lottery_main_content_framework">
<h3>主奖品</h3>
<hr>
<img src="https://attach.bbs.miui.com/common/a8/common_308_phone.png?Td1" alt="红米Note 3">
<h3 class="x_title">红米Note 3</h3>
<span>硬件 金色 2+16（一个）</span>
</div>
<div class="lottery_other_content_framework">
<h3>附赠</h3>
<hr>
<img src="http://i1.mifile.cn/a1/pms_1554721776.06777385!200x200.jpg" alt="18W充电器" width="150" height="150">
<h3>18W充电器</h3>
<span style="color: #555;">硬件 一个</span>
</div>
<div class="lottery_other_content_framework">
<h3>附赠</h3>
<hr>
<img src="http://static.bbs.miui.com/zt/miui10/img2/update-b1-10.png" alt="MIUI10" width="150" height="112">
<h3>MIUI10</h3>
<span style="color: #555;">软件 两个 <br>9.3.7稳定版（安卓7.0）<br>10.2开发版（安卓6.0）</span>
</div>
<div class="lottery_other_content_framework">
<h3>附赠</h3>
<hr>
<img src="https://i.loli.net/2020/09/04/nHOvx5YsXFaJp7t.jpg" alt="MIUI11" width="112" height="112">
<h3>MIUI11</h3>
<span style="color: #555;">软件 一个 <br>V11.0.2.0（Android 7.0）<br>&nbsp;</span>
</div>
<div class="lottery_other_content_framework">
<h3>可选附随</h3>
<hr>
<img src="https://cdn.cnbj1.fds.api.mi-img.com/middle.community.vip.bkt/vip1569234010761#vipAccount-img" alt="小米圈铁耳机Pro" width="150" height="150">
<h3>小米圈铁耳机Pro</h3>
<span style="color: #555;">硬件 一个 ¥60</span>
</div>
</div>
<h3 class="lottery_part_title">抽奖说明</h3>
<ul style="color: #353535;">
<li>抽奖日期截止到 2020年9月10日。</li>
<li><span style="color: red;">本次抽奖赠送的软件在附随赠送的SD卡中，软件副本不允许拷贝或售卖给他人。</span></li>
<li><span style="color: green;">如果您选择了可选附随产品，则需要支付标注的价格后才能领取。</span></li>
<li><span style="color: blue;">不承担全部邮费，不支持港澳台地区。</span></li>
<li><span style="color: #ff5722;">如果中奖用户3日之内未获得沟通，则会重新开启抽奖程序。</span></li>
</ul>
<style media="screen">
#lottery_name { color: #353535; font-size: 13px }
.lottery_part_title { padding-left: 10px; border-left: 2px solid #2196f3; color: #202020; font-size: 15px }
.lottery_main_content_framework,.lottery_other_content_framework { display: inline-block; margin-right: 20px; padding: 15px; border: 1px solid #ccc; border-radius: 5px; margin-bottom: 15px }
.lottery_main_content_framework h3,.lottery_other_content_framework h3 { margin: 0 }
.lottery_main_content_framework .x_title { margin-top: 15px; color: #1b5e20 }
.lottery_main_content_framework span { color: #388e3c }
.content_scroll { overflow-x: auto; overflow-y: hidden; width: 100%; white-space: nowrap }
</style>
HTML;
    return $content;
}
// 添加全平台通用框架
// 参数 value：抽奖内容
function addCommonPlatformFramework($value = '')
{
    $platform_code = <<<HTML
<div class="lottery_info_card">
{$value}
</div>
<style media="screen">
.lottery_info_card { margin: auto; padding: 20px 15px; max-width: 75pc }
</style>
HTML;
    return $platform_code;
}
