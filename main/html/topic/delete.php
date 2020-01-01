<?php
$html .= <<<HTML
<div class="topic_delete_request">
<h2>确认删除</h2>
<span>您确定要删除该话题订阅吗？</span>
<ul>
<li>删除后，相关的帖子关联将被解除。</li>
<li>删除后，所有相关展示将被隐藏。</li>
<li>已经将该话题订阅收藏的用户将不会被取消收藏，但用户无法看到话题订阅信息和进入话题订阅。</li>
<li>删除后，话题订阅名称独占约束将被解除，其他人有可能使用该话题订阅名称再次注册话题订阅。</li>
</ul>
<a href="?hid={$pre_hid}&check=true" class="button_grey_small">确认删除</a>
</div>
HTML
;
