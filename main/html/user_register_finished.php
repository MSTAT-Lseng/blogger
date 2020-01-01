<?php
$sitename_cn = site_name_cn;
$html .= <<<HTML
<div class="user_register_finished_frame">
<h2>恭喜！</h2>
<span>
您的{$sitename_cn} 账户已经被成功创建。现在它可以正常使用了。<br><br>
您可以通过您注册时填写的邮箱和密码来登录{$sitename_cn} ，<br>
有了{$sitename_cn} 账户您就可以做更多的事情。但是我们还是建议您在最初登录{$sitename_cn} 账户时能够完善您的个人基本信息，以便更好的使用您的账户。<br>
当然，即使您不完善任何信息也不会让您在使用账户访问网站时和其它用户的体验有所不同。<br><br>
现在点击下方按钮并登录{$sitename_cn} 账户，开始您的{$sitename_cn} 之旅吧！
</span>
<div class="user_register_finished_loginhr"></div>
<button onclick="window.location.href = '../login';">转到登录页</button>
</div>

HTML
;
