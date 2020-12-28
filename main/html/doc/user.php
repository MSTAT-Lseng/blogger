<?php
$sitename_cn = site_name_cn;
$siteurl = site_url;
$html .= <<<HTML
<div class="doc_info_frame">
<h2>用户账户</h2>
<hr>
<h3 id="basic_concept">基本概念</h3>
<p>{$sitename_cn} 的用户系统是一个记录各个信息所属编辑、提交、管理人的全局系统，而{$sitename_cn} 用户账户则是你在这个网站的通行证。<br>
即使你没有{$sitename_cn} 账户你也可以完成绝大部分信息的浏览操作，但是{$sitename_cn} 账户可以让你在网站中添加数据/发送广播。<br>
这也是{$sitename_cn} 账户系统最重要的意义。</p>
<h3 id="register_account">注册账户</h3>
<p>您可以 <a href="{$siteurl}user/register" target="_blank">点击此处</a> 跳转到账户注册页面。</p>
<img src="{$siteurl}main/img/document/user_register.png" title="账户注册页面示例">
<p>填写以上信息后，点击下面的按钮，一个账号就会被生成。<br>
<b>注意：注册时的密码不会被显示，会被掩码覆盖。</b><br>
注册成功后不会被立即登录，您需要从登录页面中输入信息才可以使用你的账号。</p>
<h3 id="login_account">登录账户</h3>
<p>您可以 <a href="{$siteurl}user/login" target="_blank">点击此处</a> 跳转到账户登录页面。</p>
<img src="{$siteurl}main/img/document/user_login.png" title="账户登录页面示例">
<p><b>登录功能需要浏览器支持 Cookie 功能，否则无法使登录状态生效。</b><br>
输入注册时所使用的邮箱和密码，完成登录。我们会将登录密钥储存在浏览器的 Cookie 中。<br>
有关于登录时长的选项，勾选后可以使浏览器在日期截止后自动删除 Cookie 密钥，使得登录状态取消。</p>
<h3 id="signout_account">登出账户</h3>
<p>首先您需要点击头部导航栏右边的头像标志，跳转到个人主页。</p>
<img src="{$siteurl}main/img/document/user_signout_0.png" title="头像标志">
<p>点击“退出登录”按钮即可完成登出。</p>
<img src="{$siteurl}main/img/document/user_signout_1.png" title="退出登录按钮示例">
<h3 id="user_prop">账户属性</h3>
<p>{$sitename_cn} 的用户账户有以下基本属性：</p>
<ul>
<li>用户昵称</li>
<li>用户头像</li>
<li>个人签名</li>
<li>用户性别</li>
<li>用户QQ</li>
<li>用户邮箱</li>
<li>用户密码</li>
<li>用户等级</li>
<li>用户锁定状态</li>
<li>用户UID</li>
<li>用户注册日期</li>
</ul>
<p>正常情况下，除用户邮箱和密码外的所有信息都有可能被展示给其它人，有些属性（比如用户UID、用户注册日期）是系统生成和分配的，不允许修改；还有些属性（用户邮箱）是用户注册后就不允许被修改的；其它属性均可以多次修改。但是有些属性（例如昵称、密码等）不允许留白。</p>
<h3 id="user_settings">用户信息编辑</h3>
<p>您可以通过个人主页中 “退出登录” 左边的按钮进行编辑个人信息，您也可以用鼠标滑到标题栏头像标识上，然后再滑到 “个人设置” 条目。</p>
<img src="{$siteurl}main/img/document/user_settings_0.png" title="个人设置示例">
<p>在这里你能够编辑你有权编辑的账号属性。</p>
<img src="{$siteurl}main/img/document/user_settings_1.png" title="个人设置页面示例">
<h3 id="user_level">用户等级</h3>
<p>{$sitename_cn} 的用户系统将用户账户分为了14个等级，几个等级之间的权益有所区别，往往等级越高权力越大。</p>
<img src="{$siteurl}main/img/document/user_level.png" title="分为禁言组、普通账户组、管理账户组和站长组。通过发送有效文章升级账户等级。">
<h3 id="user_friends">用户好友</h3>
<p>{$sitename_cn} 提供了方便的好友关注功能，只需要进行简单的操作，你就能关注你感兴趣的站内好友。<br>
通过任何一种方式进入目标关注的个人主页后，只需要点击 “关注用户” 按钮就可以关注该用户。</p>
<img src="{$siteurl}main/img/document/user_friends_0.png" title="关注用户按钮示例">
<p>关注后，您可以在自己的个人主页的 “关注” 导航中看到你所关注的人：</p>
<img src="{$siteurl}main/img/document/user_friends_1.png" title="关注页面示例">
<p>如果你想取消关注该好友也很简单，原本的 “关注用户” 按钮已经变为了 “取消关注” 按钮，再次按下就会从关注列表里消失。</p>
<img src="{$siteurl}main/img/document/user_friends_2.png" title="取消关注按钮示例">
<h3 id="user_mail">站内邮箱功能</h3>
<p>站内邮箱功能又叫做站内私信功能，用户可以发送私密的短消息到对方账户的收件箱中。发送邮件也很简单，在目标用户的 “发送邮件” 按钮点击就可以进入详细发信界面。</p>
<img src="{$siteurl}main/img/document/user_email_0.png" title="发送邮件按钮示例"><br>
<img src="{$siteurl}main/img/document/user_email_1.png" title="发送邮件页面示例">
<p>如你所见，其实在发信页面会告诉你一些字数限制，但是作为私信邮箱来说内容已经能够满足绝大多数场景。填写信件标题和内容，再点击发送，一封邮件就可以被发送出去了。你可以在导航头像悬浮的拓展栏中找到 “收件箱” 一栏，查看你发出和接收的邮件。</p>
<img src="{$siteurl}main/img/document/user_email_2.png" title="收件箱按钮示例"><br><br>
<img src="{$siteurl}main/img/document/user_email_3.png" title="收件箱页面示例">
</div>

HTML
;
