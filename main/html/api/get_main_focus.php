<?php
$siteurl = site_url;
$html .= <<<HTML
<div class="api_frame">
<h2>获取预览聚焦数据</h2>
<hr>
<h3>1. 对应位置</h3>
该数据对应的位置为<b style="color: #e53935;">预览预览的“百科条目”和“话题订阅”区域的10组数据</b>。
<h3>2. 使用方式</h3>
<pre class="api_simple_code">
{$siteurl}api/get_main_focus/<span style="color: #e53935;">?require=latest</span><span style="color: #388e3c;">&code=<i>random</i></span>
</pre>
<p><b>注：</b><span style="color: #e53935;">红色为必选项，</span><span style="color: #388e3c;">绿色为可选项</span>，<span><i>斜体为非固定数据</i></span>。</p>
<p><b>require=latest 的释义：</b><br>此参数表明了客户端向服务器索取数据。如果不加此选项，则会返回当前（使用说明）页面。</p>
<p><b>code=<i>random</i> 的释义：</b><br>此参数是防止程序读取本地缓存数据导致无法获取最新服务器数据而制定的。其中<i>random</i>的数据必须每次都不同才能生效。</p>
<h3>3. 返回数据</h3>
<pre class="api_simple_code">
<span style="color: #808080;">{</span>
  <span style="color: #808080;">"</span>vbaikeInfo<span style="color: #808080;">": [</span>
    <span style="color: #808080;">{</span>
      <span style="color: #808080;">"</span>title<span style="color: #808080;">": "</span><span style="color: #008000">微百科条目1</span><span style="color: #808080;">"</span>,
      <span style="color: #808080;">"</span>link<span style="color: #808080;">": "</span><span style="color: #008000">#</span><span style="color: #808080;">"</span>,
      <span style="color: #808080;">"</span>image<span style="color: #808080;">": "</span><span style="color: #008000">main/img/img-err.png</span><span style="color: #808080;">"</span>
    <span style="color: #808080;">},</span>
    <span style="color: #808080;">{</span>
      <span style="color: #808080;">"</span>title<span style="color: #808080;">": "</span><span style="color: #008000">微百科条目2</span><span style="color: #808080;">"</span>,
      <span style="color: #808080;">"</span>link<span style="color: #808080;">": "</span><span style="color: #008000">#</span><span style="color: #808080;">"</span>,
      <span style="color: #808080;">"</span>image<span style="color: #808080;">": "</span><span style="color: #008000">main/img/img-err.png</span><span style="color: #808080;">"</span>
    <span style="color: #808080;">},</span>
    <span style="color: #d32f2f;">...</span>
  <span style="color: #808080;">],</span>
  <span style="color: #808080;">"</span>topicInfo<span style="color: #808080;">": [</span>
    <span style="color: #808080;">{</span>
      <span style="color: #808080;">"</span>title<span style="color: #808080;">": "</span><span style="color: #008000">话题订阅1</span><span style="color: #808080;">"</span>,
      <span style="color: #808080;">"</span>link<span style="color: #808080;">": "</span><span style="color: #008000">#</span><span style="color: #808080;">"</span>,
      <span style="color: #808080;">"</span>image<span style="color: #808080;">": "</span><span style="color: #008000">main/img/img-err.png</span><span style="color: #808080;">"</span>
    <span style="color: #808080;">},</span>
    <span style="color: #808080;">{</span>
      <span style="color: #808080;">"</span>title<span style="color: #808080;">": "</span><span style="color: #008000">话题订阅2</span><span style="color: #808080;">"</span>,
      <span style="color: #808080;">"</span>link<span style="color: #808080;">": "</span><span style="color: #008000">#</span><span style="color: #808080;">"</span>,
      <span style="color: #808080;">"</span>image<span style="color: #808080;">": "</span><span style="color: #008000">main/img/img-err.png</span><span style="color: #808080;">"</span>
    <span style="color: #808080;">},</span>
    <span style="color: #d32f2f;">...</span>
  <span style="color: #808080;">]</span>
<span style="color: #808080;">}</span>
</pre>
<p>返回的数据包含一个总对象，下属有两个键值对。<b>"vbaikeInfo"</b>键值对包含微百科条目的聚焦数据，<b>"topicInfo"</b>键值对包含话题订阅条目的聚焦数据。两个键值对的数据都是数组，数组下的每个对象都表示一个数据集合，包含了<b>“title” 条目标题、“link” 条目对应的链接、“image” 条目绑定的图像</b>。</p>
<h3>4. 使用限制和要求</h3>
<p>无使用限制和要求，JSON数据中中文不编码。</p>
</div>
HTML
;
