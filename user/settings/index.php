<?php
@(require '../../config.php');
$page_title = '用户设置 - ' . site_name_cn;
$root_path = '../../';
@(require '../../main/php/base.php');
@(require '../../main/php/user.php');
@(require '../../main/php/string_util.php');
@(require '../../main/html/failed_module.php');
@(require '../../main/php/file.php');
// 是否已经登录
if ($base_user->islogin()) {
    // 是否是头像提交请求
    if (isset($_FILES['avatar'])) {
        $avatar_upload_obj = (new uploadImage($_FILES['avatar'], $root_path))->create();
        if ($avatar_upload_obj === false) {
            $html .= (new failedModule())->create('提示', '呜呜呜... 图片不规范或文件大小过大，无法完成上传...');
            $base->requireHtmlFrame($html, true, true);
        } else {
            $base_user->updateAvatar($base_user->get_loginuid(), $avatar_upload_obj);
            header('location:' . site_url . 'user/?' . $base_user->get_loginuid());
        }
    } else {
        if (isset($_POST['name'], $_POST['sign'], $_POST['sex'], $_POST['qq'])) {
            // 是否是基础信息修改请求
            $query_name = $_POST['name'];
            $query_sign = $_POST['sign'];
            $query_sex = $_POST['sex'];
            $query_qq = $_POST['qq'];
            if ($str_util->checkLength($query_name, 1, 15) && $str_util->checkLength($query_sign, 1, 20) && $str_util->checkLength($query_sex, 1, 1) && $str_util->checkLength($query_qq, 1, 80)) {
                if ($query_sex != '1' && $query_sex != '2') {
                    $query_sex = '0';
                }
                $base_user->updateBaseInfo($base_user->get_loginuid(), $query_name, $query_sign, $query_sex, $query_qq);
                header('location:' . site_url . 'user/?' . $base_user->get_loginuid());
            } else {
                $html .= (new failedModule())->create('信息修改出错', '提交的信息不合法，无法完成校验。');
                $base->requireHtmlFrame($html, true, true);
            }
        } else {
            if (isset($_POST['password_old'], $_POST['password_new'])) {
                // 是否是新密码更改请求
                $query_pwd_old = $_POST['password_old'];
                $query_pwd_new = $_POST['password_new'];
                if ($query_pwd_old == $base_user->user_info_array($base_user->get_loginuid())['password']) {
                    if ($str_util->checkLength($query_pwd_new, 1, 80)) {
                        $base_user->updatePassword($base_user->get_loginuid(), $query_pwd_new);
                        header('location:' . site_url . 'user/signout');
                    } else {
                        $html .= (new failedModule())->create('信息修改出错', '提交的信息不合法，无法完成校验。');
                        $base->requireHtmlFrame($html, true, true);
                    }
                } else {
                    $html .= (new failedModule())->create('信息修改出错', '旧密码不正确，请先重新检查一下吧~');
                    $base->requireHtmlFrame($html, true, true);
                }
            } else {
                @(require '../../main/html/user_settings_panel.php');
                $base->requireHtmlFrame($html, true, true);
            }
        }
    }
} else {
    header('location:' . site_url . 'user/login');
}
