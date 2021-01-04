<?php
$html .= <<<HTML
<div class="topic_delete_request">
<h2>确认删除</h2>
<span>您确定要删除该微百科条目吗？</span>
<ul>
<li>已经将该微百科条目收藏的用户将不会被取消收藏，但用户无法看到条目信息和进入条目。</li>
<li>如果是已认证条目，删除后名称独占约束将被解除，其他人有可能使用该名称再次注册条目。</li>
</ul>
<a href="?bid={$pre_bid}&check=true" class="button_grey_small">确认删除</a>
</div>
HTML
;
