<?php
@(require '../../config.php');
$page_title = "创建新微百科条目";
$root_path = "../../";
@(require '../../main/php/base.php');
@(require '../../main/php/user.php');
@(require '../../main/php/vbaike.php');
@(require '../../main/php/string_util.php');
@(require '../../main/html/failed_module.php');
// 用户是否登录
if ($base_user->islogin()) {
    $pre_uid = $base_user->get_loginuid();
    // 用户是否被禁言
    if ($base_user->is_locked($pre_uid)) {
        $html .= (new failedModule())->create('提示', '您的账户等级不允许您创建微百科条目...');
        $base->requireHtmlFrame($html, true, true);
    } else {
        // 是否是提交请求
        if (isset($_POST['title'], $_POST['avatar'], $_POST['prop'], $_POST['type'], $_POST['content'], $_POST['link'])) {
            $pre_title = $_POST['title'];
            $pre_avatar = $_POST['avatar'];
            $pre_prop = $_POST['prop'];
            $pre_type = $_POST['type'];
            $pre_content = $_POST['content'];
            $pre_link = $_POST['link'];
            // 判断空信息
            if ($str_util->checkLength($pre_title, 1, 80) && $str_util->checkLength($pre_type, 1, 20) && $str_util->checkLength($pre_content, 1, 1000)) {
                if ($pre_avatar == "" || $pre_avatar == "../../main/img/add_vbaike_avatar.png") {
                    $pre_avatar = "default";
                }
                if ($pre_prop == "") {
                    $pre_prop = "empty";
                }
                if ($pre_link == "") {
                    $pre_link = "empty";
                }
                // 判断是否和已认证条目重名
                $pre_cert_item_name = false;
                $pre_cert_item_name_obj = $base_sql->queryWhereData($base_sql->table_vbaike, "`name`='" . addslashes($pre_title) . "'");
                if ($pre_cert_item_name_obj->num_rows > 0) {
                    while ($a = $pre_cert_item_name_obj->fetch_assoc()) {
                        if (!$pre_cert_item_name && $base_vbaike->getCertState($a['cert'])) {
                            $pre_cert_item_name = true;
                        }
                    }
                    if (!$pre_cert_item_name) {
                        if ($base_vbaike->post_vbaike($pre_uid, $pre_title, $pre_avatar, $pre_type, $pre_prop, $pre_content, $pre_link)) {
                            header('location:' . vbaike_url . '?bid=' . $base_vbaike->getNewVbaikeId());
                        } else {
                            $html .= (new failedModule())->create('提示', '传输过程中出现网络问题，请稍后重试');
                            $base->requireHtmlFrame($html, true, true);
                        }
                    } else {
                        $html .= (new failedModule())->create('提示', '您创建的条目名称和已认证条目名称相同，无法完成创建');
                        $base->requireHtmlFrame($html, true, true);
                    }
                } else {
                    if ($base_vbaike->post_vbaike($pre_uid, $pre_title, $pre_avatar, $pre_type, $pre_prop, $pre_content, $pre_link)) {
                        header('location:' . vbaike_url . '?bid=' . $base_vbaike->getNewVbaikeId());
                    } else {
                        $html .= (new failedModule())->create('提示', '传输过程中出现网络问题，请稍后重试');
                        $base->requireHtmlFrame($html, true, true);
                    }
                }
            } else {
                $html .= (new failedModule())->create('提示', '字符串长度过长或未填写，请重新补全信息...');
                $base->requireHtmlFrame($html, true, true);
            }
        } else {
            @(require '../../main/html/vbaike/create.php');
            $base->requireHtmlFrame($html, true, true);
        }
    }
} else {
    header('location:' . site_url . 'user/login');
}
