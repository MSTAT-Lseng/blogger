<?php
// 检查用户登录能否通过
// 参数 email, password：用户邮箱和密码
// 参数 base_user：用户基础类
function check_userlogin_passed($email, $password, $base_user)
{
    if ($base_user->loginRequest($email, $password)) {
        return "passed";
    } else {
        return "error";
    }
}
