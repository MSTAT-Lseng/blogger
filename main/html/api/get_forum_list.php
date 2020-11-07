<?php
$siteurl = site_url;
$html .= <<<HTML
<div class="api_frame">
<h2>获取帖子信息流</h2>
<hr>
<h3>1. 对应位置</h3>
对应<b style="color: #e53935;">Blogger 社区板块的“帖子信息流”区域的数据</b>。
<h3>2. 查询最新帖子的tid号</h3>
<pre class="api_simple_code">
{$siteurl}api/get_forum_list/<span style="color: #e53935;">?type=latestTid</span><span style="color: #388e3c;">&code=<i>random</i></span>
</pre>
<p><b>注：</b><span style="color: #e53935;">红色为必选项，</span><span style="color: #388e3c;">绿色为可选项</span>，<span><i>斜体为非固定数据</i></span>。</p>
<p><b>type=latestTid 的释义：</b><br>此参数表明了客户端向服务器索取最新帖子的tid数据。</p>
<p><b>code=<i>random</i> 的释义：</b><br>此参数是防止程序读取本地缓存数据导致无法获取最新服务器数据而制定的。其中<i>random</i>的数据必须每次都不同才能生效。</p>
<b>返回的数据：</b>
<pre class="api_simple_code">
<span style="color: #808080;">{</span>
  <span style="color: #808080;">"</span>latestTid<span style="color: #808080;">": "</span><span style="color: #008000">2</span><span style="color: #808080;">"</span>
<span style="color: #808080;">}</span>
</pre>
<p><b>“latestTid”</b>包含了最新帖子的tid数。</p>
<h3>3. 查询两个 tid 区间的帖子标题、作者UID和发布日期、TID</h3>
<pre class="api_simple_code">
{$siteurl}api/get_forum_list/?type=streamIndex<span style="color: red;">&tidstart=启始TID</span><span style="color: green;">&tidend=结束TID</span><span style="color: blue;">&code=<i>random</i></span>
</pre>
<p><b>type=streamIndex 的释义：</b><br>此参数表明了客户端向服务器索取帖子流信息。</p>
<p><b>tidstart=启始TID 的释义：</b><br>此参数规定了开始查询的 tid。</p>
<p><b>tidend=结束TID 的释义：</b><br>此参数规定了最后查询到的 tid。</p>
<p><b>code=<i>random</i> 的释义：</b><br>此参数是防止程序读取本地缓存数据导致无法获取最新服务器数据而制定的。其中<i>random</i>的数据必须每次都不同才能生效。</p>
<p><b>注意：</b> 启始的 tid 必须小于结束的 tid，且两个tid不能为0，两个 tid 的间隔不能大于25，否则不能返回任何内容。<b>返回的列表数据是倒序排列。</b></p>
<b>返回的数据：</b>
<pre class="api_simple_code">
<span style="color: #808080;">{</span>
  <span style="color: #808080;">"</span>item<span style="color: #808080;">"</span><span style="color: #808080;">:</span> <span style="color: #808080;">{</span>
    <span style="color: #808080;">"</span>2<span style="color: #808080;">"</span><span style="color: #808080;">:</span> <span style="color: #808080;">{</span>
      <span style="color: #808080;">"</span>uid<span style="color: #808080;">"</span><span style="color: #808080;">:</span> <span style="color: #808080;">"</span><span style="color: #008000">1</span><span style="color: #808080;">"</span><span style="color: #808080;">,</span>
      <span style="color: #808080;">"</span>title<span style="color: #808080;">"</span><span style="color: #808080;">:</span> <span style="color: #808080;">"</span><span style="color: #008000">标题</span><span style="color: #808080;">"</span><span style="color: #808080;">,</span>
      <span style="color: #808080;">"</span>date<span style="color: #808080;">"</span><span style="color: #808080;">:</span> <span style="color: #008000">2020-07-24 17:31:03</span><span style="color: #808080;">"</span>
    <span style="color: #808080;">}</span><span style="color: #808080;">,</span>
    <span style="color: #808080;">"</span>4<span style="color: #808080;">"</span><span style="color: #808080;">:</span> <span style="color: #808080;">{</span>
      <span style="color: #808080;">"</span>uid<span style="color: #808080;">"</span><span style="color: #808080;">:</span> <span style="color: #808080;">"</span><span style="color: #008000">2</span><span style="color: #808080;">"</span><span style="color: #808080;">,</span>
      <span style="color: #808080;">"</span>title<span style="color: #808080;">"</span><span style="color: #808080;">:</span> <span style="color: #808080;">"</span><span style="color: #008000">标题</span><span style="color: #808080;">"</span><span style="color: #808080;">,</span>
      <span style="color: #808080;">"</span>date<span style="color: #808080;">"</span><span style="color: #808080;">:</span> <span style="color: #808080;">"</span><span style="color: #008000">2020-08-02 09:56:06</span><span style="color: #808080;">"</span>
    <span style="color: #808080;">}</span>
  <span style="color: #808080;">}</span>
<span style="color: #808080;">}</span>
</pre>
<p><b>“item”</b>中的<b>“2”、“4”</b>是帖子的TID，<b>“uid”、“title”、“date”</b>分别代表了发表帖子的UID、帖子标题和帖子发布时间。</p>
</div>
HTML
;
