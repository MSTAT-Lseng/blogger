<?php
$html .= <<<HTML
<div class="control_frame">
<h2>用户账户管理</h2>
<form action="./" method="get" class="control_uid_selector">
<input type="hidden" name="type" value="user">
<label>用户UID：</label>
<input type="text" name="uid">
<input type="submit" value="下一步">
</form>
</div>
HTML
;
