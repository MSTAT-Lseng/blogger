<?php
$html .= <<<HTML
<div class="control_frame">
<h2>用户管理（UID: {$pre_task_uid}）</h2>
<hr>
<h3>基础操作</h3>
<form class="control_user_controller" method="post" action="./?type=user&uid={$pre_task_uid}">
<input type="hidden" name="lock_action" value="true">
<input type="submit" value="临时禁言" class="button_grey_small">
</form>
<form class="control_user_controller" method="post" action="./?type=user&uid={$pre_task_uid}">
<input type="hidden" name="muted_action" value="true">
<input type="submit" value="永久禁言" class="button_grey_small">
</form>
<form class="control_user_controller" method="post" action="./?type=user&uid={$pre_task_uid}">
<input type="hidden" name="unlock_action" value="true">
<input type="submit" value="解除禁言" class="button_grey_small">
</form>
<h3 class="x_margintop">其它操作</h3>
<form action="./?type=user&uid={$pre_task_uid}" method="post" class="control_user_input_controller">
<input type="hidden" name="change_name">
<input type="text" name="name" placeholder="新昵称...">
<input type="submit" value="更改名称" class="button_grey_small">
</form>
<form action="./?type=user&uid={$pre_task_uid}" method="post" class="control_user_input_controller">
<input type="hidden" name="change_sign">
<input type="text" name="name" placeholder="新签名...">
<input type="submit" value="更改签名" class="button_grey_small">
</form>
<form class="control_user_controller" method="post" action="./?type=user&uid={$pre_task_uid}">
<input type="hidden" name="default_avatar" value="true">
<input type="submit" value="恢复默认头像" class="button_grey_small">
</form>
</div>
HTML
;
