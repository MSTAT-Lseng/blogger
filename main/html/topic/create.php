<?php
$siteurl = site_url;
$html .= <<<HTML
<div class="topic_create_frame">
<h2>创建话题</h2>
<form action="./" method="post">
<div class="x_left">
<img src="{$siteurl}main/img/add_topic_avatar.png" onclick="ft_create_avatarIndex('ft_create_avatar_shower', 'ft_create_avatar');" id="ft_create_avatar_shower">
<input type="hidden" name="avatar" value="default" id="ft_create_avatar" maxlength="80">
</div>
<div class="x_right">
<input type="text" name="title" value="话题订阅名称" class="topic_create_title" maxlength="80">
<span style="display: block; padding-top: 5px; color: #757575">话题名称不支持英文双引号和单引号</span>
<textarea placeholder="填写话题简介（不多于80字）" maxlength="80" name="sign" class="topic_create_sign"></textarea>
<div class="x_topic_type_selector">
<span>话题分类：</span>
<select name="type">
<option value="0" selected>其它</option>
<option value="1">技术交流</option>
<option value="2">影视新番</option>
<option value="3">动漫绘画</option>
<option value="4">音乐舞蹈</option>
<option value="5">游戏娱乐</option>
<option value="6">数码科技</option>
<option value="7">人文生活</option>
<option value="8">创意手工</option>
</select>
</div>
<div class="x_submit">
<input type="submit" value="提交">
</div>
</div>
<div class="clear"></div>
</form>
</div>
HTML
;
