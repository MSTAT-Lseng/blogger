<?php
$html .= <<<HTML
<div class="mdui-container page_container_light">
<div style="text-align: center">
<img src="../main/img/logo-color.png" class="x_logo" title="萌新 Blogger LOGO" width="250">
</div>
<div class="mdui-typo" style="padding-bottom: 15px">
<h2>关于我</h2>
<p>我是过气萌新（一般情况下各个平台都叫这个网名，小号叫过气小萌新），坐标YOUR_PROVINCE，学生。<a href="../forum/?tid=1">更多信息 ››</a></p>
<h2>关于 Project</h2>
<p>本博客使用的程序是由我在2019年6月发起的一个社区项目。于2020年1月完成第一版开发。</p>
<h2>特别感谢</h2>
<p>我们使用了以下开源项目帮助我们完成开发：</p>
</div>
<div class="mdui-chip"><span class="mdui-chip-title" mdui-tooltip="{content: '邮箱发件服务'}"><a href="https://github.com/PHPMailer/PHPMailer">PHPMailer</a></span></div>
<div class="mdui-chip"><span class="mdui-chip-title" mdui-tooltip="{content: 'BBCode解析服务'}"><a href="http://jbbcode.com/">jBBCode</a></span></div>
<div class="mdui-chip"><span class="mdui-chip-title" mdui-tooltip="{content: '基于MD设计的前端框架'}"><a href="https://www.mdui.org/">MDUI</a></span></div>
<div class="mdui-typo">
<h2>程序更新记录</h2>
<ul style="color: #202020">
<li><b>1.0.8</b> 2021年3月22日<br>
1. 优化部分页面<br>
2. 编辑增加新功能<br>
3. 修复了部分 Bug<br><br></li>
<li><b>1.0.7</b> 2021年2月14日<br>
1. 修复了部分 Bug<br>
2. 优化了浏览体验<br><br></li>
<li><b>1.0.6</b> 2021年1月18日<br>
1. 修复了 BBCode 渲染时的某些错误<br>
2. 文章信息流中预览部分不再显示BBCode代码<br>
3. 全新预览界面<br>
4. 全新博客总览板块界面<br>
5. 全新微百科总览板块界面<br>
6. 其他优化<br><br></li>
<li><b>1.0.5</b> 2020年12月22日<br>
1. “主站”板块更名为“预览”板块。<br>
2. “社区”板块更名为“博客”板块。<br>
3. 网站逻辑进行调整，将“博客”板块调整为网站默认首页。<br>
4. 删去了不必要的网站代码，优化网站代码逻辑。<br>
5. 调整了文章详情页文章内容部分的行间距，使其更美观。<br>
6. 预览板块最新动态显示的信息流进行调整。<br>
7. 更改博客板块的概念解释。<br>
8. 博客文章新增加“头图”功能，作为文章最显眼的图片标识。<br>
9. 博客板块增加快速跳转栏（仅移动端可用）。<br>
10. 博客板块可自定义标题和概念解释。<br>
11. 博客板块文章信息流大幅度优化和更新UI。<br>
12. 博客内容页排版调整。<br>
13. 更新关于界面。<br>
14. 其它功能更新和bug修复。<br><br></li>
<li><b>1.0.4</b> 2020年11月22日<br>
1. 帖子信息流排列错乱问题修复（1.0.3.1版本<br>
2. 话题订阅遇到整十位数TID时解析错误（1.0.3.2版本）<br>
3. 增加了新功能<br><br></li>
<li><b>1.0.3</b> 2020年10月18日<br>
1. 当前帖子标签页的名称将显示为当前帖子的标题。<br>
2. 新增抽奖分区，可定制的公平公正的第三方抽奖系统。<br>
3. 某些情形下的帖子可以直接使用访客账号进行回复。<br>
4. 新增快速创建账户选项，只需填写邮箱就能获得账户。<br>
5. BBCode 更新 center 和 right 标签，能够让标签内的信息居中、居右显示。<br>
6. BBCode 更新 width 标签，可指定标签内信息的最大宽度。<br><br></li>
<li><b>1.0.2</b> 2020年9月23日<br>
1. 增加了新功能。 <br>
2. 修复了部分UI错位异常。<br><br></li>
<li><b>1.0.1</b> 2020年8月17日<br>
1. 完善了网站部分图片的文字标签释义，让无障碍软件能够读出更多的网站图片内容。 <br>
2. 增加网站统计功能（友盟），方便统计网站浏览数据。 <br>
3. 修复了在内测时发现的部分问题。 <br>
4. 修复了网站说明书微百科部分的文本错误。 <br>
5. 反馈页面更加详细。 <br>
6. 优化了移动端帖子条目浏览页的显示效果。<br><br></li>
<li><b>1.0.0</b> 2020年7月31日<br>
全新 “萌新 Blogger” 上线。 <br>
1. “社区” 功能可让您发表您的投稿，表达自己的观点。 <br>
2. “话题订阅” 功能可让您的投稿关联在一起，方便进行归档。 <br>
3. “微百科” 可让您自由创建条目和分享。 </li>
</ul>
</div>
</div>
<style>
.mdui-typo h2 { margin-bottom: 5px }
.mdui-chip a { color: #333 }
</style>
HTML
;
