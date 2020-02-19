<?php
$sitename_cn = site_name_cn;
$siteurl = site_url;
$forumurl = forum_url;
$html .= <<<HTML
<div class="doc_info_frame">
<h2>社区论坛</h2>
<hr>
<h3 id="basic_information">基本介绍</h3>
<p>{$sitename_cn} 的论坛模块是一个集成发帖、回复、收藏、编辑等功能的交流型社区，也是本站最核心、最重要的一个模块。通过本模块你可以发表您自己的广播信息，发表您自己的问题或看法。同时，本站的其它模块大部分都基于论坛模块设计，这也让论坛模块有了新的拓展功能。<br>
同时，对于开发者来说，它能够成为您储存在网络上的文本信息的工具。</p>
<h3 id="post_thread">发布帖子</h3>
<p>发布帖子很简单，<a href="{$forumurl}create">点击这里</a> 进入编辑界面或在帖子条目浏览页中点击 “发布新帖子”。</p>
<img src="{$siteurl}main/img/document/forum_postthread_0.png" title="帖子条目浏览页中“发布新帖子”的图片示例">
<p>进入编辑界面后，你可以看到标题和内容输入栏，填写文本后发布就可以生成一个新的帖子。<br>
同时，{$sitename_cn} 的论坛发帖系统还可以支持富文本的插入。点击上方的图标可以便捷的插入常用的富文本媒体，但是如果想要查看全部代码则需要进入 <a href="{$forumurl}bbcode">BBCode 指南</a>。</p>
<img src="{$siteurl}main/img/document/forum_postthread_1.png" title="帖子创建页的图片示例">
<h3 id="view_thread">查看帖子</h3>
<p>您可以通过信息流展示的列表进入查看帖子，也可以通过其他人给您的链接直接进入浏览界面。</p>
<img src="{$siteurl}main/img/document/forum_viewthread_0.png" title="帖子条目浏览页的图片示例">
<p>进入详情页后，最顶端的文本就是帖子的标题，其次是作者和发布时间等其它信息，然后就是正文</p>
<img src="{$siteurl}main/img/document/forum_viewthread_1.png" title="帖子浏览页的图片示例">
<h3 id="thread_rank">帖子等级</h3>
<p>每个帖子都是有等级的，普通情况下，所有帖子都是一个级别。但是如果管理员手动修改后就会提升或降低级别，且会直接在帖子详情页中表现出来。</p>
<img src="{$siteurl}main/img/document/forum_rank_0.png" title="帖子等级“社区推荐”的图片示例">
<img src="{$siteurl}main/img/document/forum_rank_1.png" title="帖子等级“官方帖子”的图片示例">
<h3 id="reply_thread">回复帖子</h3>
<p>将详情页拉到最下方，你就能看见一级回复框。输入信息提交回复即可完成操作。<br>
当然，在有回复的情况下点击该回复的 “回复” 链接就会触发二级评论输入框，输入信息提交回复即可完成二级回复。</p>
<img src="{$siteurl}main/img/document/forum_replythread_0.png" title="一级回复帖子的图片示例"><br>
<img src="{$siteurl}main/img/document/forum_replythread_1.png" title="二级回复帖子的图片示例"><br>
<img src="{$siteurl}main/img/document/forum_replythread_2.png" title="回复帖子成功的图片示例">
<p>其中，一级回复支持除音乐、视频、iframe外的 BBCode 代码，二级回复不允许所有 BBCode 代码。</p>
<h3 id="extra_controller">拓展操作</h3>
<p>在帖子详情页的回复区上方、正文区下方有拓展操作区。它们长这样：</p>
<img src="{$siteurl}main/img/document/forum_extra_controller.png" title="拓展操作区的图片示例">
<h3 id="share_thread">分享帖子</h3>
<p>点击上方分享区支持的平台，你就可以快捷分享帖子到其它平台。如果上面没有你想要的平台，你也可以直接复制帖子的链接发送到其它平台。</p>
<h3 id="add_collect">添加收藏</h3>
<p>你可以将帖子添加到收藏中，这样，在你的个人主页-&gt;“收藏”导航就可以找到你收藏的帖子，方便的浏览你喜欢的帖子。如果您之后不喜欢或误触，也可以轻松的取消收藏。</p>
<img src="{$siteurl}main/img/document/forum_collect.png" title="用户收藏页的图片示例">
<h3 id="change_thread">二次编辑</h3>
<p>点击“编辑”链接就可以对帖子进行二次编辑。<br>
不过要编辑的帖子是你发布的才可以进行操作（管理员也可以操作编辑）。并且，帖子的标题不能被修改。</p>
<img src="{$siteurl}main/img/document/forum_change.png" title="修改帖子的图片示例">
<h3 id="complaint_thread">举报帖子</h3>
<p>点击 “举报帖子” 链接就可以提交举报信息到后台，管理员会进行审核后执行合适的动作。</p>
<h3 id="delete_thread">删除帖子</h3>
<p>点击 “删除” 链接就会从数据库中删除该帖子及其回复，操作无法撤销。而绑定的其它模块有可能不会消失条目，但是会更改标题和作者，且点击之后无法查看其内容。<br>
只有帖子的发布者是您或管理员才有权执行此动作。</p>
<h3 id="lock_thread">锁定帖子</h3>
<p>锁定帖子只有管理员可以执行此动作。锁定帖子不会使帖子的信息和回复丢失，只是禁止浏览，且有可能还会被解禁。</p>
</div>
HTML
;
