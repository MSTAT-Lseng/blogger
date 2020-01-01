<?php
$sitename_cn = site_name_cn;
$siteurl = site_url;
$topicurl = topic_url;
$vbaikeurl = vbaike_url;
$html .= <<<HTML
<div class="doc_info_frame">
<h2>微百科</h2>
<hr>
<h3 id="basic_concept">基本概念</h3>
<p>微百科可以单独作为一个信息展示平台，它提供了知识信息展示能力。用户可以创建自己的微百科条目，但微百科条目并不属于创建者，而是属于全体成员。所以在非认证的条目下，达到特定要求的一部分成员都可以编辑条目。</p>
<h3 id="create_topic">创建微百科条目</h3>
<p>通常情况下，您需要使用检索功能查看条目名称是否被占用，但是如果抢占的条目并没有获得认证，则您可以使用相同的名称来注册条目。</p>
<p>您可以点击 <a href="{$vbaikeurl}create" target="_blank">此链接</a> 创建微百科条目或直接在 <a href="{$vbaikeurl}" target="_blank">微百科分区首页</a> 创建话题订阅：</p>
<img src="../main/img/document/vbaike_create.png"><br>
<img src="../main/img/document/vbaike_create_2.png">
<p>填写好基本信息后点击创建，一个条目就创建好了。<br>
<b>请注意：</b>创建之后微百科条目名称和分类将无法更改，请着重考虑。</p>
<h3 id="topic_browse">浏览话题订阅</h3>
<p>您可以通过 <a href="{$vbaikeurl}" target="_blank">微百科分区首页</a> 进行检索和链接进入话题详情页，目前我们把话题分成了17类。</p>
<img src="../main/img/document/vbaike_browse.png">
</div>
HTML
;
