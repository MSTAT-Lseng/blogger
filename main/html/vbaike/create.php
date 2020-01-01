<?php
$html .= <<<HTML
<div class="vbaike_create_frame">
<div class="x_left">
<img src="../../main/img/add_vbaike_avatar.png" id="fv_avatar_obj" onclick="fv_create_insertAvatar('fv_avatar_obj');">
<div class="x_block_prop">
<ul>
<li id="fv_create_prop_cache_0"><input class="x_first" placeholder="名称" value="中文名" maxlength="15">：<input class="x_second" placeholder="属性值" maxlength="80"><a href="javascript:fv_create_delProp('0');" title="删除属性"><img src="../../main/img/forum_delete.png" class="x_del"></a></li>
<li id="fv_create_prop_cache_1"><input class="x_first" placeholder="名称" value="版权" maxlength="15">：<input class="x_second" placeholder="属性值" maxlength="80"><a href="javascript:fv_create_delProp('1');" title="删除属性"><img src="../../main/img/forum_delete.png" class="x_del"></a></li>
</ul>
<div class="x_add_prop">
<img src="../../main/img/add_prop.png" class="x_del"> <a href="javascript:fv_create_addProp('x_block_prop');">添加属性</a>
</div>
</div>
</div>
<div class="x_right">
<input type="text" id="fv_create_title" placeholder="请输入条目名称" value="请输入条目名称" maxlength="80">
<div class="x_scanner_type">
<p>条目分类：</p>
<span class="vbaike_scanner_type_unselect" onclick="fv_create_selectType('x_scanner_type', '1');" id="vbaike_scanner_option_1"><small class="x_nodisplay">1</small>音乐</span>
<span class="vbaike_scanner_type_unselect" onclick="fv_create_selectType('x_scanner_type', '2');" id="vbaike_scanner_option_2"><small class="x_nodisplay">2</small>影视</span>
<span class="vbaike_scanner_type_unselect" onclick="fv_create_selectType('x_scanner_type', '3');" id="vbaike_scanner_option_3"><small class="x_nodisplay">3</small>书籍</span>
<span class="vbaike_scanner_type_unselect" onclick="fv_create_selectType('x_scanner_type', '4');" id="vbaike_scanner_option_4"><small class="x_nodisplay">4</small>游戏</span>
<span class="vbaike_scanner_type_unselect" onclick="fv_create_selectType('x_scanner_type', '5');" id="vbaike_scanner_option_5"><small class="x_nodisplay">5</small>动漫</span>
<span class="vbaike_scanner_type_unselect" onclick="fv_create_selectType('x_scanner_type', '6');" id="vbaike_scanner_option_6"><small class="x_nodisplay">6</small>小说系列</span>
<span class="vbaike_scanner_type_unselect" onclick="fv_create_selectType('x_scanner_type', '7');" id="vbaike_scanner_option_7"><small class="x_nodisplay">7</small>画集</span>
<span class="vbaike_scanner_type_unselect" onclick="fv_create_selectType('x_scanner_type', '8');" id="vbaike_scanner_option_8"><small class="x_nodisplay">8</small>计算机语言</span>
<span class="vbaike_scanner_type_unselect" onclick="fv_create_selectType('x_scanner_type', '9');" id="vbaike_scanner_option_9"><small class="x_nodisplay">9</small>计算机程序</span>
<span class="vbaike_scanner_type_unselect" onclick="fv_create_selectType('x_scanner_type', '10');" id="vbaike_scanner_option_10"><small class="x_nodisplay">10</small>网络用语</span>
<span class="vbaike_scanner_type_unselect" onclick="fv_create_selectType('x_scanner_type', '11');" id="vbaike_scanner_option_11"><small class="x_nodisplay">11</small>团体名称</span>
<span class="vbaike_scanner_type_unselect" onclick="fv_create_selectType('x_scanner_type', '12');" id="vbaike_scanner_option_12"><small class="x_nodisplay">12</small>词汇</span>
<span class="vbaike_scanner_type_unselect" onclick="fv_create_selectType('x_scanner_type', '13');" id="vbaike_scanner_option_13"><small class="x_nodisplay">13</small>数学公式</span>
<span class="vbaike_scanner_type_unselect" onclick="fv_create_selectType('x_scanner_type', '14');" id="vbaike_scanner_option_14"><small class="x_nodisplay">14</small>名词</span>
<span class="vbaike_scanner_type_unselect" onclick="fv_create_selectType('x_scanner_type', '15');" id="vbaike_scanner_option_15"><small class="x_nodisplay">15</small>动词</span>
<span class="vbaike_scanner_type_unselect" onclick="fv_create_selectType('x_scanner_type', '16');" id="vbaike_scanner_option_16"><small class="x_nodisplay">16</small>形容词</span>
<span class="vbaike_scanner_type_unselect" onclick="fv_create_selectType('x_scanner_type', '0');" id="vbaike_scanner_option_0"><small class="x_nodisplay">0</small>其他</span>
</div>
<textarea maxlength="1000" placeholder="请输入详细信息（最多1000字）" id="fv_create_content"></textarea>
<h3 style="text-align: left">外部链接引用</h3>
<div class="vbaike_create_link" style="text-align: left">
<div class="vbaike_create_link_empty">
暂无外部链接引用。<br>
添加外部链接引用可让浏览者获取该微百科的更多相关信息。
</div>
</div>
<div class="x_add_link" style="text-align: left">
<img src="../../main/img/add_prop.png">
<a href="javascript:fv_create_insertLink('vbaike_create_link');">添加外部链接引用</a>
</div>
<form action="./" method="post" onsubmit="fv_create_buildSubmit('fv_create_title', 'fv_avatar_obj', 'x_scanner_type', 'fv_create_content', 'x_block_prop', 'vbaike_create_link');" style="text-align: right">
<input type="hidden" name="title" value="" id="fv_create_post_title">
<input type="hidden" name="avatar" value="" id="fv_create_post_avatar">
<input type="hidden" name="prop" value="" id="fv_create_post_prop">
<input type="hidden" name="type" value="" id="fv_create_post_type">
<input type="hidden" name="content" value="" id="fv_create_post_content">
<input type="hidden" name="link" value="" id="fv_create_post_link">
<input type="submit">
</form>
</div>
<div class="clear"></div>
</div>
HTML
;
