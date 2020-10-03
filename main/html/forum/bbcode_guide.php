<?php
$siteurl = site_url;
$html .= <<<HTML
<div class="forum_bbcode_guide">
<h2>{$page_title}</h2>
<span>通过使用BBCode代码为你的帖子和部分信息添加更多元素</span>
<div>
<table class="x_common_code">
<tr class="x_highlight x_header">
<td>代码</td>
<td>释义</td>
<td>演示</td>
</tr>
<tr>
<td></td>
<td>正常文字</td>
<td>正常文字</td>
</tr>
<tr class="x_highlight">
<td>[b]粗体[/b]文字</td>
<td>粗体文字</td>
<td><strong>粗体</strong>文字</td>
</tr>
<tr>
<td>[i]斜体[/i]文字</td>
<td>斜体文字</td>
<td><em>斜体</em>文字</td>
</tr>
<tr class="x_highlight">
<td>[u]下划线[/u]文字</td>
<td>下划线文字</td>
<td><u>下划线</u>文字</td>
</tr>
<tr>
<td>[del]删除线[/del]文字</td>
<td>删除线文字</td>
<td><del>删除线</del>文字</td>
</tr>
<tr class="x_highlight">
<td>[mask]马赛克[/mask]文字</td>
<td>用户选中文字才能查看其内容</td>
<td><span class="bbcode_mask">马赛克</span>文字</td>
</tr>
<tr>
<td>[color=red]彩[/color][color=green]色[/color][color=blue]文[/color][color=orange]字[/color]</td>
<td>用户应填写颜色英文或十六进制颜色值</td>
<td><span style="color: red">彩</span><span style="color: green">色</span><span style="color: blue">文</span><span style="color: orange">字</span></td>
</tr>
<tr class="x_highlight">
<td>[size=16]大[/size][size=12]小[/size][size=14]文字[/size]</td>
<td>填写文字大小，单位为px</td>
<td><span style="font-size: 16px">大</span><span style="font-size: 12px">小</span><span style="font-size: 14px">文字</span></td>
</tr>
<tr>
<td>[img]../../main/img/simple-frame.png[/img]</td>
<td>填写图片URL，使用相对链接可定位站内图像资源。</td>
<td><img src="../../main/img/simple-frame.png" class="bbcode_image"></td>
</tr>
<tr class="x_highlight">
<td>点击跳转 [url=http://www.baidu.com]百度一下[/url]</td>
<td>参数为链接直链，使用相对定位可链接站内页面。<br>标记内填写链接注释。</td>
<td>点击跳转 <a href="http://www.baidu.com">百度一下</a></td>
</tr>
<tr>
<td>[center]居中文本[/center]</td>
<td>在此标签下的内容将会被置于页面中间。</td>
<td><div class="bbcode_center">居中文本</div></td>
</tr>
<tr class="x_highlight">
<td>[right]居右文本[/right]</td>
<td>在此标签下的内容将会被置于页面右侧。</td>
<td><div class="bbcode_right">居右文本</div></td>
</tr>
<tr>
<td>[width=500]最大宽度[/center]</td>
<td>在此标签内的信息会被限制最大宽度。<br>如果设备的宽度大于设定的宽度，那么元素内的信息会被限制到设定的宽度。
<b><br>如果设备的宽度小于设定的宽度，那么元素内的信息会被适应到设备的宽度，而不是设定的宽度。
<br>单位：px</b></td>
<td></td>
</tr>
</table>
</div>
<h2 class="x_h2_margin">特殊代码标记</h2>
<span>更多元的富媒体标记，拓展页面所展示的信息。但也可能有一定的兼容性问题。</span>
<h3>插入视频</h3>
<div class="x_code_frame"><pre>[video]../../main/media/simple-movie.mp4[/video]</pre></div>
<span class="x_span">可在帖子中插入视频标签。<br>
请尽量插入格式为 MP4 的视频直链，这样能够兼容更多的浏览器。<br><br></span>
<video src="../../main/media/simple-movie.mp4" class="bbcode_video" controls="controls">视频资源无法播放。</video>
<h3>插入音乐</h3>
<div class="x_code_frame"><pre>[music]../../main/media/windows-start.wav[/music]</pre></div>
<span class="x_span">可在帖子中插入音频。<br>
请尽量插入格式为 MP3 的音频链接，这样能够兼容更多的浏览器。<br><br></span>
<audio src="../../main/media/windows-start.wav" controls="controls">无法播放音频。</audio>
<h3>插入网易云音乐</h3>
<div class="x_code_frame"><pre>[yuncun]26114641[/yuncun]</pre></div>
<span class="x_span">插入网易云音乐控件。<br>
标签内填写网易云歌曲的ID。某些歌曲由于版权原因无法插入。<br><br></span>
<iframe frameborder="no" border="0" marginwidth="0" marginheight="0" width=330 height=86 src="https://music.163.com/outchain/player?type=2&id=26114641&auto=1&height=66"></iframe>
<h3>插入iframe</h3>
<div class="x_code_frame"><pre>[iframe]http://www.baidu.com[/iframe]</pre></div>
<span class="x_span">iframe可以让你在帖子中嵌入另一个网页。<br>
由于安全问题，需要经过用户确认后才可以运行iframe指向的页面。<br>
提示：链接不支持任何特殊字符，推荐使用 <a href="http://sina.lt/" target="_blank">sina.lt</a> 压缩网址后再插入。<br><br></span>
<iframe src="{$siteurl}addon/iframe_runner.php?u=http%3a%2f%2fwww.baidu.com" class="bbcode_iframe">无法运行该iframe</iframe>
</div>
HTML
;
