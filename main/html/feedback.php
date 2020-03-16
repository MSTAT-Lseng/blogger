<?php
$contactmail_fixbug = contact_mail;
$contactmail_recommend = contact_mail_private;
$html .= <<<HTML
<div class="feedback_frame">
<h2>参与项目反馈</h2>
<hr>
<p>如果你发现本网站有操作逻辑错误、功能无法使用等情况，可以通过下列邮箱进行反馈：</p>
<li><b><a href="mailto:{$contactmail_fixbug}">{$contactmail_fixbug}</a></b></li>
<p>请使用简要的标题描述发生的错误，内容中需包含发生错误的网页、发生崩溃时的近期操作，是否经常发生此错误的信息。如果错误是经常发生的，可以提供截图展示发生错误的页面。</p>
<h3>新功能或建议提交</h3>
<p>如果你有新功能或新建议要进行反馈，可以通过下列邮箱进行提交：</p>
<li><b><a href="mailto:{$contactmail_recommend}" class="x_contact_recommend">{$contactmail_recommend}</a></b></li>
<p>该邮箱也接收来自其它方面的邮件，请在邮件标题前加入 “blogger功能建议” 以方便区分邮件类型。</p>
</div>
HTML
;
