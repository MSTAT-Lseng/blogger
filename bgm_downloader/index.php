<?php
$page_title = '番剧下载';
@(require '../config.php');
$root_path = "../";
@(require '../main/php/base.php');
@(require '../main/php/user.php');
$html .= <<<HTML
<div class="mdui-container page-container mdui-typo">
<div class="center">
<img src="../main/img/bgm_downloader/ic_launcher.png" alt="bgm_downloader_logo" width="125" class="logoBoxShadow">
<h2 style="margin-top: 15px">番剧下载</h2>
<hr>
<p>“番剧下载”是一个获取动画资源的App，通过本App可搜索到正在放映&已完结动画作品的资源链接。</p>
<p><b>最新正式版：</b> 1.0.2+1<br><b>发布时间：</b> 2021年3月14日</p>
<a href="https://gitee.com/chulisheng/bgm_downloader/attach_files/635069/download/1.0.2%201-app-release.apk" class="mdui-btn mdui-btn-raised mdui-ripple mdui-color-theme-accent">Android 下载</a>
&nbsp;&nbsp;
<a href="https://gitee.com/chulisheng/bgm_downloader/attach_files/619131/download/1.0.1%201-Payload.ipa" class="mdui-btn mdui-btn-raised mdui-ripple mdui-color-theme-accent">iOS 下载</a>
<br><br>
<a href="http://b.example.com/forum/?tid=13">iOS 平台安装教程</a><br>
<b>提示：iOS 平台提供 1.0.1+1 版本，新版本暂停发布，<a href="http://b.example.com/forum/?tid=22">查看公告</a>。</b>
</div>
<h3>屏幕截图</h3>
<img src="https://s3.ax1x.com/2021/02/06/yYIovj.png" width="300">&nbsp;&nbsp;
<img src="https://s3.ax1x.com/2021/02/06/yYIHrn.png" width="300">&nbsp;&nbsp;
<img src="https://s3.ax1x.com/2021/02/06/yYI7Ks.png" width="300">&nbsp;&nbsp;
<img src="https://s3.ax1x.com/2021/02/06/yYI58g.png" width="300">&nbsp;&nbsp;
<img src="https://s3.ax1x.com/2021/02/06/yYII2Q.png" width="300" />
<style>
.center { text-align: center }
.logoBoxShadow { border-radius: 7.5px; box-shadow: 0 2px 10px #bbb }
.page-container { padding-top: 15px }
</style>
</div>
HTML;
$base->requireHtmlFrame_V2($html, true, true);
