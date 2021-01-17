<?php
@(require '../../config.php');
$page_title = '用户注册 - ' . site_name_cn;
$root_path = '../../';
@(require '../../main/php/base.php');
@(require '../../main/php/user.php');
@(require '../../main/php/string_util.php');
@(require '../../main/html/failed_module.php');
// 是否已经登录
if ($base_user->islogin()) {
    header('location: ' . site_url);
} else {
    // 是否是快速注册请求
    if (isset($_GET['mode']) && $_GET['mode'] == 'quick' && isset($_GET['email']) && strpos($_GET['email'], '@') !== false && allow_quickregister_permission) {
        $post_mail = $_GET['email'];
        // 检查邮箱是否被注册
        if ($base_user->isExistsMail($post_mail)) {
            $html .= (new failedModule())->create('用户注册出错', '邮箱已经被占用，无法继续注册。');
            $base->requireHtmlFrame($html, true, true);
        } else {
            // 提交注册请求
            $post_password = mt_rand(10000, 99999);
            if ($base_user->registerUser('blog_' . mt_rand(10000, 99999), $post_password, $post_mail)) {
                @(require '../../main/html/user_quickregister_finished.php');
                $base->requireHtmlFrame($html, true, true);
            } else {
                $html .= (new failedModule())->create('用户注册出错', '呜呜呜.. 注册时发生了其它错误，请稍后再次尝试！');
                $base->requireHtmlFrame($html, true, true);
            }
        }
    } else {
        // 是否是提交请求
        if (isset($_POST['name'], $_POST['pwd'], $_POST['mail'])) {
            $post_name = $_POST['name'];
            $post_password = $_POST['pwd'];
            $post_mail = $_POST['mail'];
            // 检查长度和其它格式要求
            if ($str_util->checkLength($post_name, 1, 15) && $str_util->checkLength($post_password, 1, 80) && $str_util->checkLength($post_mail, 1, 80) && strpos($post_mail, '@') !== false) {
                // 检查邮箱是否被占用
                if ($base_user->isExistsMail($post_mail)) {
                    $html .= (new failedModule())->create('用户注册出错', '邮箱已经被占用，无法继续注册。');
                    $base->requireHtmlFrame($html, true, true);
                } else {
                    // 提交注册请求
                    if ($base_user->registerUser($post_name, $post_password, $post_mail)) {
                        @(require '../../main/html/user_register_finished.php');
                        $base->requireHtmlFrame($html, true, true);
                    } else {
                        $html .= (new failedModule())->create('用户注册出错', '呜呜呜.. 注册时发生了其它错误，请稍后再次尝试！');
                        $base->requireHtmlFrame($html, true, true);
                    }
                }
            } else {
                $html .= (new failedModule())->create('用户注册出错', '提交的信息不合法，无法完成校验。');
                $base->requireHtmlFrame($html, true, true);
            }
        } else {
            @(require '../../main/html/user_register_module.php');
            $base->requireHtmlFrame($html, true, true);
        }
    }
}
