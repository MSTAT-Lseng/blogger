<?php
// 提示：本API仅限收视管理使用，主要用于检查用户登录信息是否正确，以及版本信息判断等。
@(require '../../config.php');
$root_path = "../../";
@(require '../../main/php/base.php');
@(require '../../main/php/user.php');
header('Content-Type:text/plain; charset=utf-8');
// 设置返回头
if (isset($_POST['email'], $_POST['password'], $_POST['version'])) {
    $check_email = $_POST['email'];
    $check_password = $_POST['password'];
    $check_version = $_POST['version'];
    if ($check_version != rating_management_version) {
        echo "update";
    } else {
        require '../../main/php/api/get_user_logincheck.php';
        echo check_userlogin_passed($check_email, $check_password, $base_user);
    }
} else {
    echo "Required request parameters are missing";
    // 缺少必要的请求参数
}
