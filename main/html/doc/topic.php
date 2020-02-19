<?php
$sitename_cn = site_name_cn;
$siteurl = site_url;
$topicurl = topic_url;
$html .= <<<HTML
<div class="doc_info_frame">
<h2>话题订阅</h2>
<hr>
<h3 id="basic_concept">基本概念</h3>
<p>话题订阅是基于社区之上的一个功能，提供了帖子聚合能力。用户可以创建自己的话题订阅，然后将零散在社区的一类相似的帖子整合到一起。同时话题订阅也是节省浏览者进行信息过滤时间的最佳方式。</p>
<h3 id="create_topic">创建话题订阅</h3>
<p>创建话题订阅之前，请用搜索功能查看想要创建的话题名称是否已经被占用。如果话题订阅名称已经被占用，您则需考虑一个新的话题订阅名称或等待当前使用该名称的话题订阅被删除，然后才能继续创建话题订阅。</p>
<p>您可以点击 <a href="{$topicurl}create" target="_blank">点击此链接</a> 创建话题订阅或直接在 <a href="{$topicurl}" target="_blank">话题订阅分区首页</a> 创建话题订阅：</p>
<img src="../main/img/document/topic_create.png" title="创建话题订阅区域图片示例"><br>
<img src="../main/img/document/topic_create_2.png" title="创建话题订阅页面图片示例">
<p>填写好基本信息后点击创建，一个话题就创建好了。<br>
<b>请注意：</b>创建之后话题订阅名称和分类将无法更改，请着重考虑。</p>
<h3 id="change_item">添加或修改绑定条目</h3>
<p><b>首先您需要知道：话题订阅不能够随意添加帖子绑定</b>，只有当帖子的内容含有“#话题订阅名称#”时才能够添加绑定。其次，单个话题订阅最多能够添加100个绑定。单个用户最多能够创建50个话题订阅。</p>
<p>进入帖子详情页面，点击“编辑”链接，跳转到帖子编辑界面。</p>
<img src="../main/img/document/topic_change.png" title="话题订阅修改按钮图片示例">
<p>在这里您能够添加/删除/清空/提交您的绑定。</p>
<img src="../main/img/document/topic_change_2.png" title="话题订阅绑定修改图片示例">
<h3 id="topic_browse">浏览话题订阅</h3>
<p>您可以通过 <a href="{$topicurl}" target="_blank">话题订阅分区首页</a> 和链接进入话题详情页，目前我们把话题分成了九大类，帮助用户精确查找话题。“最近创建”则增加了话题订阅的曝光机会。</p>
<img src="../main/img/document/topic_browse.png" title="话题订阅首页图片示例">
</div>
HTML
;
